<?php

use App\Models\SocialMedia;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(SocialMedia::tableName, function (Blueprint $table) {
            $table->id();
            $table->integer('urutan')->nullable()->default(0);
            $table->text('nama')->nullable()->default(null);
            $table->text('slug')->nullable()->default(null);
            $table->text('link')->nullable()->default(null);
            $table->text('foto')->nullable()->default(null);
            $table->text('icon')->nullable()->default(null);
            $table->string('tampilkan')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(SocialMedia::tableName);
    }
};
