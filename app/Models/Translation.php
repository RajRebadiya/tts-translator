<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_text',
        'source_language',
        'target_language',
        'translated_text',
        'audio_file_path',
        'voice_name',
        'voice_gender',
        'voice_speed',
        'voice_pitch',
        'ip_address',
    ];

    protected $casts = [
        'voice_speed' => 'float',
        'voice_pitch' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getLanguageNameAttribute(): string
    {
        $languages = [
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
            'hi' => 'Hindi',
            'ja' => 'Japanese',
            'zh' => 'Chinese',
            'ar' => 'Arabic',
        ];

        return $languages[$this->target_language] ?? $this->target_language;
    }

    public function getAudioUrlAttribute(): ?string
    {
        return $this->audio_file_path 
            ? asset('storage/' . $this->audio_file_path)
            : null;
    }
}