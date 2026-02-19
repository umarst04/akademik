<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('lesson_id');
            $table->unsignedBigInteger('institution_id');
            $table->unsignedBigInteger('class_id')->nullable();
            $table->float('daily_grade')->nullable();
            $table->float('midterm_grade')->nullable();
            $table->float('final_grade')->nullable();
            $table->float('final_score')->nullable();
            $table->integer('semester')->nullable();
            $table->integer('year')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
            $table->foreign('institution_id')->references('id')->on('institutions')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classrooms')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
