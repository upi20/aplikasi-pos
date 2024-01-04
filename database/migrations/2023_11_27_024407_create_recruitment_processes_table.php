<?php

use App\Models\Product\RecruitmentProcess;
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
        Schema::create(RecruitmentProcess::tableName, function (Blueprint $table) {
            $table->id();
            $table->integer('urutan')->nullable()->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->text('slug')->nullable()->default(null);
            $table->text('deskripsi')->nullable()->default(null);
            $table->string('tampilkan')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(RecruitmentProcess::tableName);
    }
};
