<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_verifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            $table->foreignId('admin_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('outcome', ['verified', 'rejected']);

            $table->string('transaction_reference')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('verified_at');

            $table->timestamps();

            $table->index(['order_id', 'verified_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_verifications');
    }
};