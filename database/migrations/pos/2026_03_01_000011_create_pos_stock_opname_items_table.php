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
        Schema::create('pos_stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained('pos_stock_opnames')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained(Product::tableName)->restrictOnDelete();
            $table->integer('system_qty_snapshot')->default(0);
            $table->integer('physical_qty')->default(0);
            $table->integer('diff_qty')->default(0)->comment('physical_qty - system_qty_snapshot');
            $table->timestamps();

            $table->unique(['stock_opname_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_stock_opname_items');
    }
};
