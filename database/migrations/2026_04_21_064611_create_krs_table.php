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
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_code');
            $table->unsignedBigInteger('major_code');
            $table->timestamps();

            $table->foreign('student_code')->references('student_code')->on('students')->onDelete('cascade');
            $table->foreign('major_code')->references('major_code')->on('majority')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
