<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FreeTranslatorService
{
    /**
     * Multi-source translation with fallbacks for accuracy
     */
    public function translate(string $text, string $targetLanguage, string $sourceLanguage = 'en'): string
    {
        // Try LibreTranslate first (most accurate free option)
        $translated = $this->translateWithLibre($text, $targetLanguage, $sourceLanguage);
        
        if ($translated) {
            return $translated;
        }
        
        // Fallback to MyMemory with better parsing
        $translated = $this->translateWithMyMemory($text, $targetLanguage, $sourceLanguage);
        
        if ($translated) {
            return $translated;
        }
        
        // Last fallback to Lingva
        return $this->translateWithLingva($text, $targetLanguage, $sourceLanguage);
    }
    
    /**
     * LibreTranslate - Best free option (Open Source)
     */
    private function translateWithLibre(string $text, string $target, string $source): ?string
    {
        try {
            $targetCode = $this->mapToLibreCode($target);
            
            $response = Http::timeout(10)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://libretranslate.com/translate', [
                    'q' => $text,
                    'source' => $source,
                    'target' => $targetCode,
                    'format' => 'text'
                ]);
            
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['translatedText'])) {
                    return trim($data['translatedText']);
                }
            }
        } catch (\Exception $e) {
            \Log::warning('LibreTranslate failed: ' . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * MyMemory Translation API with better parsing
     */
    private function translateWithMyMemory(string $text, string $target, string $source): ?string
    {
        try {
            $response = Http::timeout(10)->get('https://api.mymemory.translated.net/get', [
                'q' => $text,
                'langpair' => $source . '|' . $target,
                'mt' => 1,
                'de' => 'demo@example.com'
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['responseData']['translatedText'])) {
                    $translated = $data['responseData']['translatedText'];
                    $translated = $this->cleanTranslation($translated, $text);
                    return $translated;
                }
            }
        } catch (\Exception $e) {
            \Log::warning('MyMemory failed: ' . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Lingva Translate - Alternative free API
     */
    private function translateWithLingva(string $text, string $target, string $source): string
    {
        try {
            $targetCode = $this->mapToLingvaCode($target);
            $url = "https://lingva.ml/api/v1/{$source}/{$targetCode}/" . urlencode($text);
            
            $response = Http::timeout(10)->get($url);
            
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['translation'])) {
                    return trim($data['translation']);
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Lingva failed: ' . $e->getMessage());
        }
        
        return $this->getFallbackTranslation($text, $target);
    }
    
    /**
     * Clean translation output
     */
    private function cleanTranslation(string $translated, string $original): string
    {
        $patterns = [
            '/^(Hello|Hi|Hey|Good morning|Good afternoon|Good evening|Dear)\s+/i',
            '/\s+(everyone|all|sir|madam|friends)$/i',
            '/^सभी को\s+/',
            '/^Todos?\s+/i',
            '/^Tout le monde\s+/i',
        ];
        
        foreach ($patterns as $pattern) {
            $cleaned = preg_replace($pattern, '', $translated);
            if ($cleaned !== $translated) {
                $translated = trim($cleaned);
            }
        }
        
        if (strlen($translated) > strlen($original) * 2) {
            $words = explode(' ', $translated);
            $originalWordCount = count(explode(' ', $original));
            
            if (count($words) > $originalWordCount * 2) {
                $translated = implode(' ', array_slice($words, 0, $originalWordCount + 2));
            }
        }
        
        return $translated;
    }
    
    /**
     * Fallback with basic dictionary
     */
    private function getFallbackTranslation(string $text, string $target): string
    {
        $dictionary = [
            'hi' => [
                'hello' => 'नमस्ते',
                'good morning' => 'सुप्रभात',
                'good afternoon' => 'शुभ दोपहर',
                'good evening' => 'शुभ संध्या',
                'good night' => 'शुभ रात्रि',
                'thank you' => 'धन्यवाद',
                'welcome' => 'स्वागत है',
                'how are you' => 'आप कैसे हैं',
                'i am fine' => 'मैं ठीक हूं',
                'yes' => 'हाँ',
                'no' => 'नहीं',
            ],
            'es' => [
                'hello' => 'Hola',
                'good morning' => 'Buenos días',
                'good afternoon' => 'Buenas tardes',
                'good evening' => 'Buenas noches',
                'thank you' => 'Gracias',
                'welcome' => 'Bienvenido',
                'how are you' => '¿Cómo estás?',
                'yes' => 'Sí',
                'no' => 'No',
            ],
            'fr' => [
                'hello' => 'Bonjour',
                'good morning' => 'Bonjour',
                'good afternoon' => 'Bon après-midi',
                'good evening' => 'Bonsoir',
                'thank you' => 'Merci',
                'welcome' => 'Bienvenue',
                'how are you' => 'Comment allez-vous?',
                'yes' => 'Oui',
                'no' => 'Non',
            ],
        ];
        
        $lowerText = strtolower(trim($text));
        
        if (isset($dictionary[$target][$lowerText])) {
            return $dictionary[$target][$lowerText];
        }
        
        return "[{$target}] {$text}";
    }
    
    private function mapToLibreCode(string $code): string
    {
        $mapping = ['zh-CN' => 'zh', 'pt' => 'pt'];
        return $mapping[$code] ?? $code;
    }
    
    private function mapToLingvaCode(string $code): string
    {
        $mapping = ['zh-CN' => 'zh'];
        return $mapping[$code] ?? $code;
    }
    
    /**
     * Generate speech with voice customization
     * Uses multiple TTS providers for better voice control
     */
    public function generateSpeech(string $text, string $languageCode, array $options = []): string
    {
        $gender = $options['gender'] ?? 'neutral';
        $speed = $options['speed'] ?? 1.0;
        $pitch = $options['pitch'] ?? 0.0;
        
        // Try VoiceRSS first (if API key available)
        if (env('VOICERSS_API_KEY')) {
            $audio = $this->generateWithVoiceRSS($text, $languageCode, $gender, $speed);
            if ($audio) return $audio;
        }
        
        // Try Google TTS (free, no auth required)
        $audio = $this->generateWithGoogleTTS($text, $languageCode, $speed, $pitch);
        if ($audio) return $audio;
        
        // Fallback to demo audio
        return $this->generateDemoAudio($text);
    }
    
    /**
     * VoiceRSS TTS (requires free API key)
     */
    private function generateWithVoiceRSS(string $text, string $lang, string $gender, float $speed): ?string
    {
        try {
            $voiceLang = $this->getVoiceRSSVoice($lang, $gender);
            $rate = $this->mapSpeedToRate($speed);
            
            $response = Http::timeout(20)->get('http://api.voicerss.org/', [
                'key' => env('VOICERSS_API_KEY'),
                'hl' => $voiceLang,
                'src' => $text,
                'c' => 'MP3',
                'f' => '44khz_16bit_stereo',
                'r' => $rate,
            ]);
            
            if ($response->successful() && strlen($response->body()) > 1000) {
                $filename = 'tts/' . uniqid() . '.mp3';
                Storage::disk('public')->put($filename, $response->body());
                return $filename;
            }
        } catch (\Exception $e) {
            \Log::error('VoiceRSS error: ' . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Google Cloud TTS (unofficial, free endpoint)
     */
    private function generateWithGoogleTTS(string $text, string $lang, float $speed, float $pitch): ?string
    {
        try {
            $voiceCode = $this->mapToGoogleVoiceCode($lang);
            
            // Google Translate TTS endpoint (unofficial but works)
            $url = 'https://translate.google.com/translate_tts';
            
            $response = Http::timeout(15)->get($url, [
                'ie' => 'UTF-8',
                'q' => $text,
                'tl' => $voiceCode,
                'client' => 'tw-ob',
                'ttsspeed' => $speed,
            ]);
            
            if ($response->successful() && strlen($response->body()) > 1000) {
                $filename = 'tts/' . uniqid() . '.mp3';
                Storage::disk('public')->put($filename, $response->body());
                return $filename;
            }
        } catch (\Exception $e) {
            \Log::error('Google TTS error: ' . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Get VoiceRSS voice code with gender support
     */
    private function getVoiceRSSVoice(string $lang, string $gender): string
    {
        $voices = [
            'es' => ['male' => 'es-es', 'female' => 'es-mx', 'neutral' => 'es-es'],
            'fr' => ['male' => 'fr-fr', 'female' => 'fr-ca', 'neutral' => 'fr-fr'],
            'de' => ['male' => 'de-de', 'female' => 'de-de', 'neutral' => 'de-de'],
            'hi' => ['male' => 'hi-in', 'female' => 'hi-in', 'neutral' => 'hi-in'],
            'ja' => ['male' => 'ja-jp', 'female' => 'ja-jp', 'neutral' => 'ja-jp'],
            'zh-CN' => ['male' => 'zh-cn', 'female' => 'zh-tw', 'neutral' => 'zh-cn'],
            'ar' => ['male' => 'ar-sa', 'female' => 'ar-eg', 'neutral' => 'ar-sa'],
            'pt' => ['male' => 'pt-pt', 'female' => 'pt-br', 'neutral' => 'pt-br'],
            'ru' => ['male' => 'ru-ru', 'female' => 'ru-ru', 'neutral' => 'ru-ru'],
            'ko' => ['male' => 'ko-kr', 'female' => 'ko-kr', 'neutral' => 'ko-kr'],
        ];
        
        return $voices[$lang][$gender] ?? $voices[$lang]['neutral'] ?? 'en-us';
    }
    
    /**
     * Map Google TTS voice codes
     */
    private function mapToGoogleVoiceCode(string $code): string
    {
        $mapping = [
            'zh-CN' => 'zh-CN',
            'pt' => 'pt',
        ];
        return $mapping[$code] ?? $code;
    }
    
    /**
     * Map speed (0.25-4.0) to VoiceRSS rate (-10 to 10)
     */
    private function mapSpeedToRate(float $speed): int
    {
        if ($speed < 1.0) {
            return (int) round(($speed - 1.0) * 13.33);
        } else {
            return (int) round(($speed - 1.0) * 3.33);
        }
    }
    
    /**
     * Generate demo audio file
     */
    private function generateDemoAudio(string $text): string
    {
        $filename = 'tts/demo_' . uniqid() . '.mp3';
        
        $mp3Data = base64_decode('//uQxAAAAAAAAAAAAAAAAAAAAAAASW5mbwAAAA8AAAACAAABhgC7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7u7//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////uQxAAADwAABpAAAACAAADSAAAAETEFNRTMuMTAwVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVV');
        
        Storage::disk('public')->put($filename, $mp3Data);
        
        return $filename;
    }
}