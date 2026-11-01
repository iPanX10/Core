<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentVerification;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verifyPayment')
                ->label('Verifikasi Pembayaran')
                ->color('success')
                ->visible(fn (): bool =>
                    $this->getRecord()->payment_status !== 'paid'
                    && ! in_array(
                        $this->getRecord()->status,
                        ['cancelled', 'completed'],
                        true
                    )
                )
                ->modalHeading('Verifikasi Pembayaran')
                ->modalDescription(
                    'Periksa bukti transfer dan mutasi rekening terlebih dahulu. '
                    . 'Status lunas hanya diberikan jika pembayaran sesuai.'
                )
                ->modalSubmitActionLabel('Simpan Hasil Verifikasi')
                ->schema([
                    Select::make('outcome')
                        ->label('Hasil Pemeriksaan')
                        ->options([
                            'verified' => 'Terverifikasi',
                            'rejected' => 'Ditolak',
                        ])
                        ->required()
                        ->native(false),

                    TextInput::make('amount')
                        ->label('Nominal Pembayaran')
                        ->numeric()
                        ->prefix('Rp')
                        ->required()
                        ->readOnly()
                        ->dehydrated()
                        ->formatStateUsing(
                            fn (): string => number_format(
                                (float) $this->getRecord()->total,
                                2,
                                '.',
                                ''
                            )
                        )
                        ->helperText(
                            'Nominal diambil otomatis dari total pesanan.'
                        ),

                    TextInput::make('transaction_reference')
                        ->label('Referensi Transaksi')
                        ->maxLength(255)
                        ->nullable(),

                    Textarea::make('notes')
                        ->label('Catatan Pemeriksaan')
                        ->required()
                        ->maxLength(5000),
                ])
                ->action(function (array $data): void {
                    $adminId = Auth::id();

                    if (! $adminId) {
                        Notification::make()
                            ->title('Verifikasi gagal')
                            ->body('Admin harus login terlebih dahulu.')
                            ->danger()
                            ->send();

                        return;
                    }

                    DB::transaction(function () use (
                        $data,
                        $adminId
                    ): void {
                        $order = Order::whereKey(
                            $this->getRecord()->getKey()
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Periksa ulang status terbaru dari database.
                        if (
                            $order->payment_status === 'paid'
                            || in_array(
                                $order->status,
                                ['cancelled', 'completed'],
                                true
                            )
                        ) {
                            throw ValidationException::withMessages([
                                'outcome' =>
                                    'Pesanan ini tidak dapat diverifikasi lagi.',
                            ]);
                        }

                        // Validasi hasil pemeriksaan di server.
                        if (! in_array(
                            $data['outcome'] ?? null,
                            ['verified', 'rejected'],
                            true
                        )) {
                            throw ValidationException::withMessages([
                                'outcome' =>
                                    'Hasil pemeriksaan tidak valid.',
                            ]);
                        }

                        // Ambil nominal resmi dari database.
                        $amount = number_format(
                            (float) $order->total,
                            2,
                            '.',
                            ''
                        );

                        // Catat riwayat pemeriksaan pembayaran.
                        PaymentVerification::create([
                            'order_id' => $order->id,
                            'admin_id' => $adminId,
                            'outcome' => $data['outcome'],
                            'transaction_reference' =>
                                $data['transaction_reference'] ?? null,
                            'amount' => $amount,
                            'notes' => $data['notes'],
                            'verified_at' => now(),
                        ]);

                        // Hanya hasil verified yang melunasi pesanan.
                        if ($data['outcome'] === 'verified') {
                            $order->payment_status = 'paid';
                            $order->save();
                        }
                    });

                    // Bedakan notifikasi berdasarkan hasil pemeriksaan.
                    if ($data['outcome'] === 'verified') {
                        Notification::make()
                            ->title('Pembayaran berhasil diverifikasi')
                            ->body('Status pembayaran sekarang lunas.')
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('Pembayaran ditolak')
                            ->body(
                                'Hasil pemeriksaan telah disimpan. '
                                . 'Status pembayaran tidak diubah.'
                            )
                            ->danger()
                            ->send();
                    }

                    $this->refreshFormData([
                        'payment_status',
                    ]);
                }),
        ];
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        return DB::transaction(function () use (
            $record,
            $data
        ): Model {
            $order = Order::whereKey($record->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $order->status;
            $newStatus = $data['status'] ?? $oldStatus;
            $oldPaymentStatus = $order->payment_status;

            // Status pembayaran hanya boleh berubah lewat verifikasi.
            if (
                array_key_exists('payment_status', $data)
                && $data['payment_status'] !== $oldPaymentStatus
            ) {
                throw ValidationException::withMessages([
                    'payment_status' =>
                        'Status pembayaran hanya dapat diubah melalui '
                        . 'proses verifikasi.',
                ]);
            }

            // Aturan transisi mengikuti metode pemenuhan pesanan.
            $allowedTransitions = $order->fulfillment_method === 'pickup'
                ? [
                    'pending' => ['processing', 'cancelled'],
                    'processing' => ['completed', 'cancelled'],
                    'shipped' => [],
                    'completed' => [],
                    'cancelled' => [],
                ]
                : [
                    'pending' => ['processing', 'cancelled'],
                    'processing' => ['shipped', 'cancelled'],
                    'shipped' => ['completed'],
                    'completed' => [],
                    'cancelled' => [],
                ];

            $validStatuses = [
                'pending',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ];

            if (! in_array($newStatus, $validStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan tidak valid.',
                ]);
            }

            // Tolak transisi status yang tidak diizinkan.
            if (
                $newStatus !== $oldStatus
                && ! in_array(
                    $newStatus,
                    $allowedTransitions[$oldStatus] ?? [],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'status' =>
                        'Transisi status pesanan tidak diizinkan.',
                ]);
            }

            // Pesanan harus lunas sebelum diselesaikan.
            if (
                $newStatus === 'completed'
                && $oldPaymentStatus !== 'paid'
            ) {
                throw ValidationException::withMessages([
                    'status' =>
                        'Verifikasi pembayaran terlebih dahulu sebelum '
                        . 'menyelesaikan pesanan.',
                ]);
            }

            // Pesanan lunas harus melalui proses refund.
            if (
                $newStatus === 'cancelled'
                && $oldPaymentStatus === 'paid'
            ) {
                throw ValidationException::withMessages([
                    'status' =>
                        'Pesanan yang sudah dibayar memerlukan '
                        . 'proses refund.',
                ]);
            }

            // Kembalikan stok hanya saat pembatalan pertama.
            if (
                $newStatus === 'cancelled'
                && $oldStatus !== 'cancelled'
                && $order->stock_returned_at === null
            ) {
                $items = OrderItem::where('order_id', $order->id)
                    ->whereNotNull('product_id')
                    ->orderBy('product_id')
                    ->lockForUpdate()
                    ->get();

                foreach ($items as $item) {
                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment(
                            'stock',
                            $item->quantity
                        );
                    }
                }

                $order->stock_returned_at = now();
            }

            $order->status = $newStatus;
            $order->save();

            return $order;
        });
    }
}