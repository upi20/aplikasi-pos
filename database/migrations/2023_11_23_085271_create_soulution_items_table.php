<?php

use App\Models\Product\Solution;
use App\Models\Product\SolutionItem;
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
        Schema::create(SolutionItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('solution_id', false, true)->nullable()->default(null);
            $table->integer('urutan')->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('solution_id')->references('id')->on(Solution::tableName)->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(SolutionItem::tableName);
    }
};
