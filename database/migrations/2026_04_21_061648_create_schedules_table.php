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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('major_code');
            $table->unsignedBigInteger('teacher_code');
            $table->string('class');
            $table->string('day');
            $table->time('hour');
            $table->timestamps();

            $table->foreign('major_code')->references('major_code')->on('majority')->onDelete('cascade');
            $table->foreign('teacher_code')->references('teacher_code')->on('teachers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
