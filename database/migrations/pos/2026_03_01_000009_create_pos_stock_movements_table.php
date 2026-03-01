<?php

use App\Models\Pos\StockMovement;
use App\Models\Pos\Product;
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
        Schema::create(StockMovement::tableName, function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained(Product::tableName)->restrictOnDelete();
            $table->string('ref_type', 30)->comment('INVOICE, STOCK_OPNAME, ADJUSTMENT');
            $table->unsignedBigInteger('ref_id')->nullable()->default(null);
            $table->string('movement_type', 30)->comment('SALE, SALE_VOID, ADJUSTMENT, STOCK_OPNAME, INITIAL');
            $table->integer('qty_change')->comment('Negatif = keluar, Positif = masuk');
            $table->dateTime('occurred_at');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();

            $table->index(['product_id', 'occurred_at']);
            $table->index('movement_type');
            $table->index(['ref_type', 'ref_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(StockMovement::tableName);
    }
};
