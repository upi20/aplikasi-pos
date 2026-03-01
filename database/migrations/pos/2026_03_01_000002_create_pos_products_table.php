<?php

use App\Models\Pos\Product;
use App\Models\Pos\Category;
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
        Schema::create(Product::tableName, function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->foreignId('category_id')->nullable()->constrained(Category::tableName)->nullOnDelete();
            $table->string('unit')->default('pcs')->comment('satuan: pcs, box, kg, dll');
            $table->decimal('sell_price', 15, 2)->default(0);
            $table->decimal('cost_price', 15, 2)->nullable()->default(null);
            $table->integer('stock_on_hand')->default(0)->comment('denormalized; di-update via stock_movements');
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable()->default(null);
            $table->string('foto')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(Product::tableName);
    }
};
