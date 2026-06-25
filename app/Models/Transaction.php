<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transactions';

    // ----------------------------------------------------------------
    // Kolom yang boleh diisi secara massal (mass assignment)
    // ----------------------------------------------------------------
    protected $fillable = [
        'user_id',
        'order_id',
        'snap_token',
        'item_name',
        'quantity',
        'amount',
        'status',
        'payment_type',
        'payment_bank',
        'va_number',
        'paid_at',
        'expired_at',
        'midtrans_response',
    ];

    // ----------------------------------------------------------------
    // Cast tipe data otomatis
    // ----------------------------------------------------------------
    protected $casts = [
        'amount'             => 'integer',
        'quantity'           => 'integer',
        'paid_at'            => 'datetime',
        'expired_at'         => 'datetime',
        'midtrans_response'  => 'array',   // otomatis encode/decode JSON
    ];

    // ----------------------------------------------------------------
    // Konstanta status (hindari typo di seluruh codebase)
    // ----------------------------------------------------------------
    const STATUS_PENDING    = 'pending';
    const STATUS_SETTLEMENT = 'settlement';
    const STATUS_CAPTURE    = 'capture';
    const STATUS_CANCEL     = 'cancel';
    const STATUS_EXPIRE     = 'expire';
    const STATUS_DENY       = 'deny';
    const STATUS_REFUND     = 'refund';

    // ----------------------------------------------------------------
    // Relasi ke User
    // ----------------------------------------------------------------
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin::class, 'user_id', 'id_admin');
    }

    // ----------------------------------------------------------------
    // Accessor — format rupiah (Rp 150.000)
    // ----------------------------------------------------------------
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    // ----------------------------------------------------------------
    // Helper: cek apakah transaksi sudah lunas
    // ----------------------------------------------------------------
    public function isPaid(): bool
    {
        return in_array($this->status, [
            self::STATUS_SETTLEMENT,
            self::STATUS_CAPTURE,
        ]);
    }

    // ----------------------------------------------------------------
    // Helper: cek apakah transaksi masih menunggu pembayaran
    // ----------------------------------------------------------------
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    // ----------------------------------------------------------------
    // Helper: cek apakah transaksi gagal/kadaluarsa
    // ----------------------------------------------------------------
    public function isFailed(): bool
    {
        return in_array($this->status, [
            self::STATUS_CANCEL,
            self::STATUS_EXPIRE,
            self::STATUS_DENY,
        ]);
    }

    // ----------------------------------------------------------------
    // Helper: generate order_id unik
    // ----------------------------------------------------------------
    public static function generateOrderId(): string
    {
        return 'ORD-' . strtoupper(uniqid()) . '-' . now()->format('Ymd');
    }

    // ----------------------------------------------------------------
    // Scope: filter berdasarkan status
    // ----------------------------------------------------------------
    public function scopePaid($query)
    {
        return $query->whereIn('status', [
            self::STATUS_SETTLEMENT,
            self::STATUS_CAPTURE,
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeFailed($query)
    {
        return $query->whereIn('status', [
            self::STATUS_CANCEL,
            self::STATUS_EXPIRE,
            self::STATUS_DENY,
        ]);
    }
}