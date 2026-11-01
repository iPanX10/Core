<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PaymentVerificationTriggerMySqlTest extends TestCase
{
    public function test_mysql_blocks_update_and_delete_of_payment_audit(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'mysql') {
            $this->markTestSkipped(
                'Tes trigger ini hanya dijalankan menggunakan MySQL.'
            );
        }

        $connection->beginTransaction();

        try {
            $now = now();
            $suffix = bin2hex(random_bytes(8));

            // Buat user admin sementara.
            $adminId = DB::table('users')->insertGetId([
                'name' => 'Temporary Test Admin',
                'email' => "trigger-test-{$suffix}@example.test",
                'password' => bcrypt('temporary-password'),
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Buat order sementara dengan kolom wajib yang valid.
            $orderId = DB::table('orders')->insertGetId([
                'order_number' => 'TRIGGER-' . strtoupper($suffix),
                'customer_name' => 'Temporary Test Customer',
                'whatsapp' => '080000000000',
                'fulfillment_method' => 'pickup',
                'address' => null,
                'payment_method' => 'qris',
                'payment_provider' => null,
                'payment_account_number' => null,
                'payment_account_name' => null,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'total' => 10000,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Buat audit sementara.
            $auditId = DB::table('payment_verifications')->insertGetId([
                'order_id' => $orderId,
                'admin_id' => $adminId,
                'outcome' => 'rejected',
                'transaction_reference' => 'MYSQL-TEST-' . strtoupper($suffix),
                'amount' => 10000,
                'notes' => 'Temporary integration test',
                'verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $this->assertDatabaseHas('payment_verifications', [
                'id' => $auditId,
                'notes' => 'Temporary integration test',
            ]);

            // UPDATE harus ditolak oleh trigger MySQL.
            try {
                DB::table('payment_verifications')
                    ->where('id', $auditId)
                    ->update(['notes' => 'Should fail']);

                $this->fail('Trigger UPDATE tidak menolak perubahan audit.');
            } catch (QueryException $exception) {
                $this->assertStringContainsString(
                    'Payment verification audit cannot be updated',
                    $exception->getMessage()
                );
            }

            // DELETE harus ditolak oleh trigger MySQL.
            try {
                DB::table('payment_verifications')
                    ->where('id', $auditId)
                    ->delete();

                $this->fail('Trigger DELETE tidak menolak penghapusan audit.');
            } catch (QueryException $exception) {
                $this->assertStringContainsString(
                    'Payment verification audit cannot be deleted',
                    $exception->getMessage()
                );
            }
        } finally {
            // Membatalkan semua data sementara yang dibuat tes.
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack();
            }
        }
    }
}