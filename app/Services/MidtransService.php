<?php

namespace App\Services;

use App\Models\Transaction;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Exception;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // ----------------------------------------------------------------
    // Generate Snap Token — dipanggil saat user klik "Bayar"
    // ----------------------------------------------------------------
    public function createSnapToken(Transaction $transaction): string
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $transaction->order_id,
                'gross_amount' => $transaction->amount,
            ],
            'item_details' => [
                [
                    'id'       => $transaction->id,
                    'price'    => $transaction->amount,
                    'quantity' => $transaction->quantity,
                    'name'     => $transaction->item_name,
                ],
            ],
            'customer_details' => [
    'first_name' => $transaction->user->nama_admin,  // ← ganti
    'email'      => $transaction->user->email_admin, // ← ganti
    'phone'      => $transaction->user->phone ?? '',
],

            'expiry' => [
                'unit'     => 'hours',
                'duration' => 24,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            // Simpan snap_token & expired_at ke database
            $transaction->update([
                'snap_token' => $snapToken,
                'expired_at' => now()->addHours(24),
            ]);

            return $snapToken;

        } catch (Exception $e) {
            throw new Exception('Gagal membuat Snap Token: ' . $e->getMessage());
        }
    }

    // ----------------------------------------------------------------
    // Handle Notifikasi Webhook dari server Midtrans
    // ----------------------------------------------------------------
    public function handleNotification(): array
    {
        try {
            $notification = new Notification();

            $orderId           = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $paymentType       = $notification->payment_type;
            $fraudStatus       = $notification->fraud_status;

            // Tentukan status final berdasarkan kombinasi status Midtrans
            $status = $this->resolveStatus($transactionStatus, $paymentType, $fraudStatus);

            // Cari transaksi di database
            $transaction = Transaction::where('order_id', $orderId)->firstOrFail();

            // Siapkan data update
            $updateData = [
                'status'             => $status,
                'payment_type'       => $paymentType,
                'midtrans_response'  => (array) $notification,
            ];

            // Isi payment_bank jika ada
            if (!empty($notification->bank)) {
                $updateData['payment_bank'] = $notification->bank;
            }

            // Isi va_number jika ada (transfer bank)
            if (!empty($notification->va_numbers[0]->va_number)) {
                $updateData['va_number'] = $notification->va_numbers[0]->va_number;
            }

            // Isi paid_at jika sudah lunas
            if (in_array($status, [Transaction::STATUS_SETTLEMENT, Transaction::STATUS_CAPTURE])) {
                $updateData['paid_at'] = now();
            }

            $transaction->update($updateData);

            return [
                'success'     => true,
                'order_id'    => $orderId,
                'status'      => $status,
                'transaction' => $transaction,
            ];

        } catch (Exception $e) {
            throw new Exception('Gagal memproses notifikasi: ' . $e->getMessage());
        }
    }

    // ----------------------------------------------------------------
    // Cek status transaksi langsung ke API Midtrans
    // ----------------------------------------------------------------
    public function checkStatus(string $orderId): object
    {
        try {
            return \Midtrans\Transaction::status($orderId);
        } catch (Exception $e) {
            throw new Exception('Gagal cek status: ' . $e->getMessage());
        }
    }

    // ----------------------------------------------------------------
    // Resolusi status berdasarkan logika resmi Midtrans
    // ----------------------------------------------------------------
    private function resolveStatus(
        string $transactionStatus,
        string $paymentType,
        ?string $fraudStatus
    ): string {
        if ($transactionStatus === 'capture') {
            // Kartu kredit: cek fraud status
            return $fraudStatus === 'accept'
                ? Transaction::STATUS_CAPTURE
                : Transaction::STATUS_DENY;
        }

        return match ($transactionStatus) {
            'settlement' => Transaction::STATUS_SETTLEMENT,
            'pending'    => Transaction::STATUS_PENDING,
            'deny'       => Transaction::STATUS_DENY,
            'expire'     => Transaction::STATUS_EXPIRE,
            'cancel'     => Transaction::STATUS_CANCEL,
            'refund'     => Transaction::STATUS_REFUND,
            default      => Transaction::STATUS_PENDING,
        };
    }
}