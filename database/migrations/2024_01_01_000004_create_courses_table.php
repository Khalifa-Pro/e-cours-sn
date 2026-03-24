<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['pdf', 'video', 'live'])->default('pdf');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('niveau_id')->constrained('niveaux')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            // Champs spécifiques selon le type
            $table->string('pdf_path')->nullable();       // TYPE_PDF
            $table->string('video_url')->nullable();      // TYPE_VIDEO
            $table->string('meet_link')->nullable();      // TYPE_LIVE
            $table->timestamp('scheduled_at')->nullable();// TYPE_LIVE
            $table->string('duration', 10)->nullable();   // TYPE_LIVE, ex: "1h30"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
