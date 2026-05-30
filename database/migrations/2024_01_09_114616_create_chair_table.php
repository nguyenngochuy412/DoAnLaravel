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
        Schema::create('chair', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable();
            $table->float('price')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();

            $table->unsignedBigInteger('time_id');
            $table->foreign('time_id')->references('id')->on('time_film');

            $table->unsignedBigInteger('chair_category_id');
            $table->foreign('chair_category_id')->references('id')->on('chair_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chair');
    }
};
