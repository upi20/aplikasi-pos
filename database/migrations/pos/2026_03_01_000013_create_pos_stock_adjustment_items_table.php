<?php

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
        Schema::create('pos_stock_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_adjustment_id')->constrained('pos_stock_adjustments')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained(Product::tableName)->restrictOnDelete();
            $table->integer('qty_change')->comment('Positif = masuk, Negatif = keluar');
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();

            $table->unique(['stock_adjustment_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_stock_adjustment_items');
    }
};
