<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('face_encodings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->json('descriptor');    // 128-dimensional float array from face-api.js
            $table->string('label')->nullable(); // e.g. "front", "left", "right"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('face_encodings');
    }
};
