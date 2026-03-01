<?php

use App\Models\Pos\Invoice;
use App\Models\Pos\Customer;
use App\Models\Pos\PosClient;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(Invoice::tableName, function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->dateTime('issued_at');
            $table->string('status', 20)->default('PAID')->comment('PAID, UNPAID, CANCELLED');
            $table->foreignId('customer_id')->nullable()->constrained(Customer::tableName)->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained(PosClient::tableName)->nullOnDelete();
            $table->foreignId('cashier_user_id')->constrained('users');
            $table->string('payment_method', 20)->default('CASH')->comment('CASH, TRANSFER, QR, CARD, TEMPO');
            $table->date('due_date')->nullable()->default(null)->comment('Wajib jika payment_method = TEMPO');
            $table->decimal('subtotal_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0)->comment('Untuk partial payment (Next)');
            $table->text('notes')->nullable()->default(null);

            // Void / Cancel
            $table->dateTime('cancelled_at')->nullable()->default(null);
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancel_reason')->nullable()->default(null);

            $table->timestamps();

            $table->index(['issued_at', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(Invoice::tableName);
    }
};
