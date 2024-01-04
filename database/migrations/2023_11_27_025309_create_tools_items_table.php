<?php

use App\Models\Product\Tools;
use App\Models\Product\ToolsItem;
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
        Schema::create(ToolsItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tools_id', false, true)->nullable()->default(null);
            $table->integer('urutan')->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('tools_id')->references('id')->on(Tools::tableName)->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(ToolsItem::tableName);
    }
};
