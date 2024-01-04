<?php

use App\Models\Home\Support;
use App\Models\Home\SupportItem;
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
        Schema::create(SupportItem::tableName, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('support_id', false, true)->nullable()->default(null);
            $table->integer('urutan')->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('support_id')->references('id')->on(Support::tableName)->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(SupportItem::tableName);
    }
};
