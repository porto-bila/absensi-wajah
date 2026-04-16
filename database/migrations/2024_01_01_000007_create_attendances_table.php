<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('check_in_time')->nullable();
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->float('confidence')->nullable(); // face match confidence
            $table->boolean('whatsapp_sent')->default(false);
            $table->timestamps();

            $table->unique(['student_id', 'date']); // prevent duplicate attendance per day
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
