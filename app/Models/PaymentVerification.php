<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentVerification extends Model
{
    protected $fillable = [
        'order_id',
        'admin_id',
        'outcome',
        'transaction_reference',
        'amount',
        'notes',
        'verified_at',
    ];

    /**
     * Mencegah perubahan dan penghapusan
     * riwayat verifikasi pembayaran.
     */
    protected static function booted(): void
    {
        static::updating(function (PaymentVerification $verification): void {
            throw new \LogicException(
                'Riwayat verifikasi pembayaran tidak dapat diubah.'
            );
        });

        static::deleting(function (PaymentVerification $verification): void {
            throw new \LogicException(
                'Riwayat verifikasi pembayaran tidak dapat dihapus.'
            );
        });
    }

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}