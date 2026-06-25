<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class TransactionController extends Controller
{
    protected MidtransService $midtrans;

public function __construct(MidtransService $midtrans)
{
    // Hapus $this->middleware('auth:admin'); dari sini
    $this->midtrans = $midtrans;
}

// Tambahkan helper cek login manual
private function currentUser()
{
    $user = Auth::guard('admin')->user();
    if (!$user) {
        abort(redirect()->route('login'));
    }
    return $user;
}

public function processCheckout(Request $request)
{
    $user = $this->currentUser();

    $request->validate([
        'item_name' => 'required|string|max:255',
        'amount'    => 'required|integer|min:1000',
        'quantity'  => 'required|integer|min:1',
    ]);

    try {
        $transaction = Transaction::create([
            'user_id'   => $user->id_admin, // ← ganti
            'order_id'  => Transaction::generateOrderId(),
            'item_name' => $request->item_name,
            'amount'    => $request->amount,
            'quantity'  => $request->quantity,
            'status'    => Transaction::STATUS_PENDING,
        ]);

        $snapToken = $this->midtrans->createSnapToken($transaction);

        return view('transactions.checkout', [
            'transaction' => $transaction,
            'snapToken'   => $snapToken,
            'clientKey'   => config('midtrans.client_key'),
            'snapUrl'     => config('midtrans.snap_url'),
        ]);

    } catch (Exception $e) {
        return back()
            ->withErrors(['error' => 'Gagal memproses pembayaran: ' . $e->getMessage()])
            ->withInput();
    }
}

public function index()
{
    $user = $this->currentUser();
    $transactions = Transaction::where('user_id', $user->id_admin) // ← ganti
        ->latest()
        ->paginate(10);
    return view('transactions.index', compact('transactions'));
}

// ----------------------------------------------------------------
// GET /transactions/checkout
// ----------------------------------------------------------------
public function checkout()
{
    $this->currentUser();
    
    return view('transactions.checkout');
}

public function finish(Request $request)
{
    $user    = $this->currentUser();
    $orderId = $request->query('order_id');

    $transaction = Transaction::where('order_id', $orderId)
        ->where('user_id', $user->id_admin) // ← ganti
        ->firstOrFail();

    try {
        $status = $this->midtrans->checkStatus($orderId);
        $resolvedStatus = match ($status->transaction_status) {
            'settlement', 'capture' => Transaction::STATUS_SETTLEMENT,
            'pending'               => Transaction::STATUS_PENDING,
            'deny'                  => Transaction::STATUS_DENY,
            'expire'                => Transaction::STATUS_EXPIRE,
            'cancel'                => Transaction::STATUS_CANCEL,
            default                 => $transaction->status,
        };
        if ($transaction->status !== $resolvedStatus) {
            $transaction->update(['status' => $resolvedStatus]);
        }
    } catch (Exception $e) {}

    return view('transactions.finish', compact('transaction'));
}

public function show(Transaction $transaction)
{
    $user = $this->currentUser();
    abort_if($transaction->user_id !== $user->id_admin, 403); // ← ganti
    return view('transactions.show', compact('transaction'));
}
    // ----------------------------------------------------------------
    // POST /api/midtrans/notification (webhook)
    // ----------------------------------------------------------------
    public function notification(Request $request)
    {
        try {
            $result = $this->midtrans->handleNotification();

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil diproses',
                'data'    => [
                    'order_id' => $result['order_id'],
                    'status'   => $result['status'],
                ],
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}