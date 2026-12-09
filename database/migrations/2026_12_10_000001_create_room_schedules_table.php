<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->string('academic_year', 9);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedTinyInteger('day_of_week')->comment('ISO weekday: 1 Monday through 7 Sunday');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('subject', 150)->nullable();
            $table->timestamps();

            $table->index(['room_id', 'day_of_week', 'start_date', 'end_date']);
            $table->index(['class_id', 'day_of_week', 'start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_schedules');
    }
};