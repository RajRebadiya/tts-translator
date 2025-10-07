<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->text('original_text');
            $table->string('source_language', 10)->default('en');
            $table->string('target_language', 10);
            $table->text('translated_text');
            $table->string('audio_file_path')->nullable();
            $table->string('voice_name')->nullable();
            $table->enum('voice_gender', ['male', 'female', 'neutral'])->default('neutral');
            $table->decimal('voice_speed', 3, 2)->default(1.0);
            $table->decimal('voice_pitch', 3, 2)->default(0.0);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};