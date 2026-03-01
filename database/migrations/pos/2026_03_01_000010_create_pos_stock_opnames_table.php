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
        Schema::create('pos_stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('opname_no', 30)->unique()->nullable()->default(null);
            $table->string('status', 20)->default('DRAFT')->comment('DRAFT, SUBMITTED, APPROVED, CANCELLED');
            $table->date('counted_at');
            $table->dateTime('submitted_at')->nullable()->default(null);
            $table->dateTime('approved_at')->nullable()->default(null);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->default(null)->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();

            $table->index('status');
            $table->index('counted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_stock_opnames');
    }
};
