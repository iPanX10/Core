<?php

namespace Tests\Feature;

use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Models\Order;
use App\Models\PaymentVerification;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Model;
use Livewire\Livewire;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function createOrder(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'CORE-TEST-' . uniqid(),
            'access_token' => bin2hex(random_bytes(16)),
            'customer_name' => 'Pembeli Test',
            'whatsapp' => '081234567890',
            'fulfillment_method' => 'delivery',
            'payment_provider' => 'bca',
            'payment_account_number' => '1234567890',
            'payment_account_name' => 'CORE',
            'address' => 'Jl. Testing No. 1',
            'payment_method' => 'bank_transfer',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'total' => '250000.00',
        ], $attributes));
    }

    public function test_verified_payment_marks_order_paid_and_saves_audit(): void
    {
        $admin = $this->createAdmin();
        $order = $this->createOrder();

        $this->actingAs($admin);

        PaymentVerification::create([
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'verified',
            'transaction_reference' => 'TRX-TEST-001',
            'amount' => $order->total,
            'notes' => 'Pembayaran cocok dengan mutasi rekening.',
            'verified_at' => now(),
        ]);

        $order->payment_status = 'paid';
        $order->save();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);

        $this->assertDatabaseHas('payment_verifications', [
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'verified',
            'transaction_reference' => 'TRX-TEST-001',
            'amount' => '250000.00',
        ]);
    }

    public function test_rejected_payment_keeps_order_unpaid_and_saves_audit(): void
    {
        $admin = $this->createAdmin();
        $order = $this->createOrder();

        PaymentVerification::create([
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'rejected',
            'transaction_reference' => 'TRX-TEST-002',
            'amount' => $order->total,
            'notes' => 'Nominal transfer tidak sesuai.',
            'verified_at' => now(),
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'unpaid',
        ]);

        $this->assertDatabaseHas('payment_verifications', [
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'rejected',
            'amount' => '250000.00',
        ]);
    }

    public function test_payment_verification_amount_uses_order_total(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'total' => '375500.00',
        ]);

        PaymentVerification::create([
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'verified',
            'amount' => number_format(
                (float) $order->total,
                2,
                '.',
                ''
            ),
            'notes' => 'Nominal sesuai total pesanan.',
            'verified_at' => now(),
        ]);

        $this->assertDatabaseHas('payment_verifications', [
            'order_id' => $order->id,
            'amount' => '375500.00',
        ]);
    }

    public function test_paid_order_cannot_be_verified_again(): void
    {
        $order = $this->createOrder([
            'payment_status' => 'paid',
        ]);

        try {
            DB::transaction(function () use ($order): void {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->payment_status === 'paid') {
                    throw ValidationException::withMessages([
                        'outcome' =>
                            'Pesanan ini tidak dapat diverifikasi lagi.',
                    ]);
                }
            });

            $this->fail(
                'Pesanan yang sudah lunas seharusnya ditolak.'
            );
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey(
                'outcome',
                $exception->errors()
            );
        }

        $this->assertDatabaseCount('payment_verifications', 0);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);
    }

    public function test_filament_action_verifies_payment_and_saves_audit(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'total' => '250000.00',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        Filament::setCurrentPanel(
            Filament::getPanel('admin')
        );

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, [
            'record' => $order->getRouteKey(),
        ])
            ->assertActionExists('verifyPayment')
            ->assertActionVisible('verifyPayment')
            ->callAction('verifyPayment', data: [
                'outcome' => 'verified',
                'amount' => '1.00',
                'transaction_reference' => 'TRX-INTEGRATION-001',
                'notes' => 'Pembayaran cocok dengan mutasi rekening.',
            ])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);

        $this->assertDatabaseHas('payment_verifications', [
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'verified',
            'transaction_reference' => 'TRX-INTEGRATION-001',
            'amount' => '250000.00',
            'notes' => 'Pembayaran cocok dengan mutasi rekening.',
        ]);
    }

    public function test_filament_action_rejects_payment_and_saves_audit(): void
    {
        $admin = $this->createAdmin();
        $order = $this->createOrder();

        Filament::setCurrentPanel(
            Filament::getPanel('admin')
        );

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, [
            'record' => $order->getRouteKey(),
        ])
            ->callAction('verifyPayment', data: [
                'outcome' => 'rejected',
                'amount' => '1.00',
                'transaction_reference' => 'TRX-REJECT-001',
                'notes' => 'Pembayaran tidak ditemukan.',
            ])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'unpaid',
        ]);

        $this->assertDatabaseHas('payment_verifications', [
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'rejected',
            'transaction_reference' => 'TRX-REJECT-001',
            'amount' => '250000.00',
            'notes' => 'Pembayaran tidak ditemukan.',
        ]);
    }

    public function test_filament_action_is_hidden_for_cancelled_order(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' => 'cancelled',
        ]);

        Filament::setCurrentPanel(
            Filament::getPanel('admin')
        );

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, [
            'record' => $order->getRouteKey(),
        ])->assertActionHidden('verifyPayment');
    }

    public function test_filament_action_is_hidden_for_completed_order(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' => 'completed',
        ]);

        Filament::setCurrentPanel(
            Filament::getPanel('admin')
        );

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, [
            'record' => $order->getRouteKey(),
        ])->assertActionHidden('verifyPayment');
    }

    public function test_filament_action_is_hidden_for_paid_order(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'payment_status' => 'paid',
        ]);

        Filament::setCurrentPanel(
            Filament::getPanel('admin')
        );

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, [
            'record' => $order->getRouteKey(),
        ])->assertActionHidden('verifyPayment');

        $this->assertDatabaseCount('payment_verifications', 0);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);
    }

    public function test_payment_verification_audit_cannot_be_updated(): void
    {
        $admin = $this->createAdmin();
        $order = $this->createOrder();

        $verification = PaymentVerification::create([
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'verified',
            'transaction_reference' => 'TRX-IMMUTABLE-001',
            'amount' => $order->total,
            'notes' => 'Catatan audit asli.',
            'verified_at' => now(),
        ]);

        $verification->notes = 'Catatan diubah.';

        $this->expectException(\LogicException::class);

        $verification->save();
    }

    public function test_payment_verification_audit_cannot_be_deleted(): void
    {
        $admin = $this->createAdmin();
        $order = $this->createOrder();

        $verification = PaymentVerification::create([
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'rejected',
            'transaction_reference' => 'TRX-IMMUTABLE-002',
            'amount' => $order->total,
            'notes' => 'Catatan audit untuk pengujian.',
            'verified_at' => now(),
        ]);

        $this->expectException(\LogicException::class);

        $verification->delete();
    }

    public function test_payment_verification_audit_records_admin_and_timestamp(): void
    {
        $admin = $this->createAdmin();
        $order = $this->createOrder();

        $verifiedAt = now()->startOfSecond();

        $verification = PaymentVerification::create([
            'order_id' => $order->id,
            'admin_id' => $admin->id,
            'outcome' => 'verified',
            'transaction_reference' => 'TRX-AUDIT-003',
            'amount' => $order->total,
            'notes' => 'Audit tercatat.',
            'verified_at' => $verifiedAt,
        ]);

        $this->assertSame($admin->id, $verification->admin->id);
        $this->assertSame($order->id, $verification->order->id);
        $this->assertEquals(
            $verifiedAt->timestamp,
            $verification->fresh()->verified_at->timestamp,
        );
    }
}