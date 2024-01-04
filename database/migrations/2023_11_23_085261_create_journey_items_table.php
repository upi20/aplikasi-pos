<?php

use App\Models\Home\Journey;
use App\Models\Home\JourneyItem;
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
        Schema::create(JourneyItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('journey_id', false, true)->nullable()->default(null);
            $table->integer('urutan')->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('journey_id')->references('id')->on(Journey::tableName)->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(JourneyItem::tableName);
    }
};
