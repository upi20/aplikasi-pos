<?php

use App\Models\Pos\Product;
use App\Models\Pos\Receiving;
use App\Models\Pos\ReceivingItem;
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
        Schema::create(ReceivingItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->foreignId('receiving_id')->constrained(Receiving::tableName)->cascadeOnDelete();
            $table->foreignId('product_id')->constrained(Product::tableName)->restrictOnDelete();
            $table->integer('qty')->default(0)->comment('Jumlah barang diterima');
            $table->decimal('cost_price', 14, 2)->default(0)->comment('Harga beli satuan saat penerimaan');
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(ReceivingItem::tableName);
    }
};
