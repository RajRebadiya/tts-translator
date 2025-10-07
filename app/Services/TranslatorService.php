<?php

namespace App\Services;

use Google\Cloud\Translate\V2\TranslateClient;
use Google\Cloud\TextToSpeech\V1\AudioConfig;
use Google\Cloud\TextToSpeech\V1\AudioEncoding;
use Google\Cloud\TextToSpeech\V1\SsmlVoiceGender;
use Google\Cloud\TextToSpeech\V1\SynthesisInput;
use Google\Cloud\TextToSpeech\V1\VoiceSelectionParams;
// Correct import - note the Client namespace
use Google\Cloud\TextToSpeech\V1\Client\TextToSpeechClient;

use Illuminate\Support\Facades\Storage;

class TranslatorService
{
    private TranslateClient $translateClient;
    private TextToSpeechClient $ttsClient;

    public function __construct()
    {
        $this->translateClient = new TranslateClient([
            'key' => config('services.google.translate_key')
        ]);

        $this->ttsClient = new TextToSpeechClient([
            'credentials' => config('services.google.tts_credentials')
        ]);
    }

    public function translate(string $text, string $targetLanguage, string $sourceLanguage = 'en'): string
    {
        $result = $this->translateClient->translate($text, [
            'source' => $sourceLanguage,
            'target' => $targetLanguage,
        ]);

        return $result['text'];
    }

    public function generateSpeech(
        string $text,
        string $languageCode,
        array $options = []
    ): string {
        $input = new SynthesisInput();
        $input->setText($text);

        $voice = new VoiceSelectionParams();
        $voice->setLanguageCode($languageCode);

        // Set voice gender
        $gender = match ($options['gender'] ?? 'neutral') {
            'male' => SsmlVoiceGender::MALE,
            'female' => SsmlVoiceGender::FEMALE,
            default => SsmlVoiceGender::NEUTRAL,
        };
        $voice->setSsmlGender($gender);

        if (isset($options['voice_name'])) {
            $voice->setName($options['voice_name']);
        }

        $audioConfig = new AudioConfig();
        $audioConfig->setAudioEncoding(AudioEncoding::MP3);

        if (isset($options['speed'])) {
            $audioConfig->setSpeakingRate($options['speed']);
        }

        if (isset($options['pitch'])) {
            $audioConfig->setPitch($options['pitch']);
        }

        $response = $this->ttsClient->synthesizeSpeech($input, $voice, $audioConfig);
        $audioContent = $response->getAudioContent();

        // Save to storage
        $filename = 'tts/' . uniqid() . '.mp3';
        Storage::disk('public')->put($filename, $audioContent);

        return $filename;
    }

    public function getAvailableVoices(string $languageCode): array
    {
        $voices = $this->ttsClient->listVoices(['languageCode' => $languageCode]);

        $result = [];
        foreach ($voices->getVoices() as $voice) {
            $result[] = [
                'name' => $voice->getName(),
                'gender' => $voice->getSsmlGender(),
                'language' => $voice->getLanguageCodes()[0] ?? $languageCode,
            ];
        }

        return $result;
    }

    public function __destruct()
    {
        $this->ttsClient->close();
    }
}