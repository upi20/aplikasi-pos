<?php

use App\Models\Product\HeadcountManagement;
use App\Models\Product\HeadcountManagementItem;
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
        Schema::create(HeadcountManagementItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('hc_id', false, true)->nullable()->default(null);
            $table->integer('urutan')->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('hc_id')->references('id')->on(HeadcountManagement::tableName)->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(HeadcountManagementItem::tableName);
    }
};
