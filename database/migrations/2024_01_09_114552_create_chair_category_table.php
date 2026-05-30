<?php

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
        Schema::create('chair_category', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable();
            $table->string('row', 1)->nullable();
            $table->integer('col')->nullable();
            $table->float('price')->nullable();
            $table->timestamps();

            $table->unsignedBigInteger('time_id');
            $table->foreign('time_id')->references('id')->on('time_film');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chair_category');
    }
};
