<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Trigger ini khusus untuk MySQL.
        // Database SQLite yang digunakan oleh test tidak terpengaruh.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared("
            CREATE TRIGGER prevent_payment_verifications_update
            BEFORE UPDATE ON payment_verifications
            FOR EACH ROW
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Payment verification audit cannot be updated'
        ");

        DB::unprepared("
            CREATE TRIGGER prevent_payment_verifications_delete
            BEFORE DELETE ON payment_verifications
            FOR EACH ROW
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Payment verification audit cannot be deleted'
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared(
            'DROP TRIGGER IF EXISTS prevent_payment_verifications_update'
        );

        DB::unprepared(
            'DROP TRIGGER IF EXISTS prevent_payment_verifications_delete'
        );
    }
};