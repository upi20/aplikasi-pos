<?php

use App\Models\Pos\Receiving;
use App\Models\Pos\Supplier;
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
        Schema::create(Receiving::tableName, function (Blueprint $table) {
            $table->id();
            $table->string('receiving_no')->nullable()->default(null)->comment('RCV-YYYYMMDD-XXXXXX');
            $table->foreignId('supplier_id')->nullable()->default(null)->constrained(Supplier::tableName)->nullOnDelete();
            $table->string('status', 20)->default('DRAFT')->comment('DRAFT, SUBMITTED, CANCELLED');
            $table->timestamp('received_at')->nullable()->default(null)->comment('Tanggal barang diterima');
            $table->unsignedBigInteger('created_by_user_id')->nullable()->default(null);
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();

            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(Receiving::tableName);
    }
};
