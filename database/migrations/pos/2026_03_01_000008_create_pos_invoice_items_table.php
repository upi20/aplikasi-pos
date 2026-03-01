<?php

use App\Models\Pos\InvoiceItem;
use App\Models\Pos\Invoice;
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
        Schema::create(InvoiceItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained(Invoice::tableName)->cascadeOnDelete();
            $table->foreignId('product_id')->constrained(Product::tableName)->restrictOnDelete();
            $table->string('product_sku_snapshot');
            $table->string('product_name_snapshot');
            $table->decimal('unit_price_snapshot', 15, 2);
            $table->decimal('qty', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('line_total', 15, 2);
            $table->timestamps();

            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(InvoiceItem::tableName);
    }
};
