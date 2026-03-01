<?php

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
        Schema::create('pos_stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_no', 30)->unique()->nullable()->default(null);
            $table->string('status', 20)->default('DRAFT')->comment('DRAFT, SUBMITTED, CANCELLED');
            $table->string('reason', 255)->comment('Alasan penyesuaian');
            $table->dateTime('submitted_at')->nullable()->default(null);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_stock_adjustments');
    }
};
