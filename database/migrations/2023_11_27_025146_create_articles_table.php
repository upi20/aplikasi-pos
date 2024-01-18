<?php

use App\Models\Product\Articles;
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
        Schema::create(Articles::tableName, function (Blueprint $table) {
            $table->id();
            $table->text('title')->nullable()->default(null);
            $table->text('slug')->nullable()->default(null);
            $table->text('description')->nullable()->default(null);
            $table->text('date')->nullable()->default(null);
            $table->text('link')->nullable()->default(null);
            $table->string('show')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(Articles::tableName);
    }
};
