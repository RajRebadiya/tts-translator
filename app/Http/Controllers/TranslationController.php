<?php
/*
namespace App\Http\Controllers;

use App\Models\Translation;
use App\Services\TranslatorService;
use App\Services\FreeTranslatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TranslationController extends Controller
{
    private FreeTranslatorService $translatorService;

    public function __construct(FreeTranslatorService $translatorService)
    {
        $this->translatorService = $translatorService;
    }

    public function index()
    {
        $languages = [
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
            'hi' => 'Hindi',
            'ja' => 'Japanese',
            'zh-CN' => 'Chinese (Simplified)',
            'ar' => 'Arabic',
            'pt' => 'Portuguese',
            'ru' => 'Russian',
            'ko' => 'Korean',
        ];

        $recentTranslations = Translation::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('translation.index', compact('languages', 'recentTranslations'));
    }

    public function translate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'target_language' => 'required|string|max:10',
            'voice_gender' => 'nullable|in:male,female,neutral',
            'voice_speed' => 'nullable|numeric|min:0.25|max:4.0',
            'voice_pitch' => 'nullable|numeric|min:-20.0|max:20.0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $text = $request->input('text');
            $targetLanguage = $request->input('target_language');
            
            // Translate text
            $translatedText = $this->translatorService->translate(
                $text, 
                $targetLanguage
            );

            // Generate speech
            $options = [
                'gender' => $request->input('voice_gender', 'neutral'),
                'speed' => $request->input('voice_speed', 1.0),
                'pitch' => $request->input('voice_pitch', 0.0),
            ];

            $audioPath = $this->translatorService->generateSpeech(
                $translatedText,
                $targetLanguage,
                $options
            );

            // Save to database
            $translation = Translation::create([
                'original_text' => $text,
                'source_language' => 'en',
                'target_language' => $targetLanguage,
                'translated_text' => $translatedText,
                'audio_file_path' => $audioPath,
                'voice_gender' => $options['gender'],
                'voice_speed' => $options['speed'],
                'voice_pitch' => $options['pitch'],
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $translation->id,
                    'translated_text' => $translatedText,
                    'audio_url' => asset('storage/' . $audioPath),
                    'language' => $translation->language_name,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Translation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during translation. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function history()
    {
        $translations = Translation::orderBy('created_at', 'desc')
            ->paginate(20);

        return view('translation.history', compact('translations'));
    }

    public function download($id)
    {
        $translation = Translation::findOrFail($id);

        if (!$translation->audio_file_path || !Storage::disk('public')->exists($translation->audio_file_path)) {
            abort(404, 'Audio file not found');
        }

        $filename = "translation_{$translation->id}.mp3";
        
        return Storage::disk('public')->download($translation->audio_file_path, $filename);
    }

    public function delete($id)
    {
        $translation = Translation::findOrFail($id);

        // Delete audio file
        if ($translation->audio_file_path && Storage::disk('public')->exists($translation->audio_file_path)) {
            Storage::disk('public')->delete($translation->audio_file_path);
        }

        $translation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Translation deleted successfully'
        ]);
    }
}
    */

namespace App\Http\Controllers;

use App\Models\Translation;
use App\Services\FreeTranslatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TranslationController extends Controller
{
    private FreeTranslatorService $translatorService;

    public function __construct(FreeTranslatorService $translatorService)
    {
        $this->translatorService = $translatorService;
    }

    public function index()
    {
        $languages = [
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
            'ja' => 'Japanese',
            'zh-CN' => 'Chinese (Simplified)',
            'ar' => 'Arabic',
            'pt' => 'Portuguese',
            'ru' => 'Russian',
            'ko' => 'Korean',
        ];

        $recentTranslations = Translation::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('translation.index', compact('languages', 'recentTranslations'));
    }

    public function translate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'target_language' => 'required|string|max:10',
            'voice_gender' => 'nullable|in:male,female,neutral',
            'voice_speed' => 'nullable|numeric|min:0.25|max:4.0',
            'voice_pitch' => 'nullable|numeric|min:-20.0|max:20.0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $text = $request->input('text');
            $targetLanguage = $request->input('target_language');
            
            // Translate text
            $translatedText = $this->translatorService->translate(
                $text, 
                $targetLanguage
            );

            // Generate speech
            $options = [
                'gender' => $request->input('voice_gender', 'neutral'),
                'speed' => $request->input('voice_speed', 1.0),
                'pitch' => $request->input('voice_pitch', 0.0),
            ];

            $audioPath = $this->translatorService->generateSpeech(
                $translatedText,
                $targetLanguage,
                $options
            );

            // Save to database
            $translation = Translation::create([
                'original_text' => $text,
                'source_language' => 'en',
                'target_language' => $targetLanguage,
                'translated_text' => $translatedText,
                'audio_file_path' => $audioPath,
                'voice_gender' => $options['gender'],
                'voice_speed' => $options['speed'],
                'voice_pitch' => $options['pitch'],
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $translation->id,
                    'translated_text' => $translatedText,
                    'audio_url' => asset('storage/' . $audioPath),
                    'language' => $translation->language_name,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Translation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during translation. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function history()
    {
        $translations = Translation::orderBy('created_at', 'desc')
            ->paginate(20);

        return view('translation.history', compact('translations'));
    }

    public function download($id)
    {
        $translation = Translation::findOrFail($id);

        if (!$translation->audio_file_path || !Storage::disk('public')->exists($translation->audio_file_path)) {
            abort(404, 'Audio file not found');
        }

        $filename = "translation_{$translation->id}.mp3";
        
        return Storage::disk('public')->download($translation->audio_file_path, $filename);
    }

    public function delete($id)
    {
        $translation = Translation::findOrFail($id);

        // Delete audio file
        if ($translation->audio_file_path && Storage::disk('public')->exists($translation->audio_file_path)) {
            Storage::disk('public')->delete($translation->audio_file_path);
        }

        $translation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Translation deleted successfully'
        ]);
    }
}