@extends('layouts.app')

@section('title', 'TTS Translator - Translate & Speak')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="text-center mb-8 sm:mb-12">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-800 mb-3 sm:mb-4">
                Translate & Speak <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">Instantly</span>
            </h1>
            <p class="text-base sm:text-lg lg:text-xl text-gray-600 px-4">Convert your text to speech in multiple languages with AI-powered voice synthesis</p>
        </div>

        <!-- Main Translation Card -->
        <div class="glass-effect rounded-xl sm:rounded-2xl shadow-2xl p-4 sm:p-6 lg:p-8 mb-6 sm:mb-8">
            <form id="translationForm">
                @csrf

                <!-- Text Input -->
                <div class="mb-4 sm:mb-6">
                    <label class="block text-gray-700 text-base sm:text-lg font-semibold mb-2 sm:mb-3">
                        <i class="fas fa-keyboard mr-2"></i> Enter Your Text
                    </label>
                    <textarea id="inputText" name="text" rows="4" 
                        class="w-full px-3 sm:px-4 py-2 sm:py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:outline-none transition text-sm sm:text-base"
                        placeholder="Type or paste your text here... (Max 5000 characters)" maxlength="5000" required></textarea>
                    <div class="text-right text-xs sm:text-sm text-gray-500 mt-1">
                        <span id="charCount">0</span> / 5000 characters
                    </div>
                </div>

                <!-- Language Selection -->
                <div class="mb-4 sm:mb-6">
                    <label class="block text-gray-700 text-base sm:text-lg font-semibold mb-2 sm:mb-3">
                        <i class="fas fa-globe mr-2"></i> Target Language
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2 sm:gap-3">
                        @foreach ($languages as $code => $name)
                            <label class="cursor-pointer">
                                <input type="radio" name="target_language" value="{{ $code }}" class="peer hidden"
                                    {{ $loop->first ? 'checked' : '' }}>
                                <div
                                    class="border-2 border-gray-300 rounded-lg p-2 sm:p-3 text-center peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:border-purple-400 transition">
                                    <div class="font-semibold text-gray-800 text-sm sm:text-base">{{ $name }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Voice Settings -->
                <div class="mb-4 sm:mb-6">
                    <button type="button" id="toggleSettings" class="text-purple-600 hover:text-purple-800 font-semibold text-sm sm:text-base">
                        <i class="fas fa-sliders-h mr-2"></i> Advanced Voice Settings
                    </button>

                    <div id="voiceSettings" class="hidden mt-3 sm:mt-4 p-3 sm:p-4 bg-gray-50 rounded-lg">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">
                            <!-- Voice Gender -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 text-sm sm:text-base">Voice Gender</label>
                                <select name="voice_gender"
                                    class="w-full px-2 sm:px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:outline-none text-sm sm:text-base">
                                    <option value="neutral">Neutral</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>

                            <!-- Voice Speed -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 text-sm sm:text-base">
                                    Speed: <span id="speedValue">1.0x</span>
                                </label>
                                <input type="range" name="voice_speed" min="0.25" max="4" step="0.25"
                                    value="1" class="w-full" id="speedSlider">
                            </div>

                            <!-- Voice Pitch -->
                            <div class="sm:col-span-2 md:col-span-1">
                                <label class="block text-gray-700 font-semibold mb-2 text-sm sm:text-base">
                                    Pitch: <span id="pitchValue">0</span>
                                </label>
                                <input type="range" name="voice_pitch" min="-20" max="20" step="1"
                                    value="0" class="w-full" id="pitchSlider">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="translateBtn"
                    class="w-full btn-primary text-white font-bold py-3 sm:py-4 px-4 sm:px-6 rounded-lg transition transform hover:scale-105 shadow-lg text-sm sm:text-base">
                    <i class="fas fa-magic mr-2"></i> Translate & Generate Speech
                </button>
            </form>

            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="hidden text-center mt-4 sm:mt-6">
                <div class="inline-block animate-spin rounded-full h-10 w-10 sm:h-12 sm:w-12 border-b-4 border-purple-600"></div>
                <p class="text-gray-600 mt-3 text-sm sm:text-base">Processing your translation...</p>
            </div>

            <!-- Result Section -->
            <div id="resultSection" class="hidden mt-6 sm:mt-8 p-4 sm:p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg">
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3 sm:mb-4">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i> Translation Complete!
                </h3>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2 text-sm sm:text-base">Translated Text:</label>
                    <div id="translatedText" class="bg-white p-3 sm:p-4 rounded-lg text-gray-800 text-base sm:text-lg break-words"></div>
                </div>

                <!-- Audio Player -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2 text-sm sm:text-base">
                        <i class="fas fa-volume-up mr-2"></i> Listen to Audio:
                    </label>
                    <audio id="audioPlayer" controls class="w-full"></audio>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button id="downloadBtn"
                        class="w-full sm:flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 sm:px-6 rounded-lg transition text-sm sm:text-base">
                        <i class="fas fa-download mr-2"></i> Download Audio
                    </button>
                    <button id="newTranslation"
                        class="w-full sm:flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-4 sm:px-6 rounded-lg transition text-sm sm:text-base">
                        <i class="fas fa-plus mr-2"></i> New Translation
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Translations -->
        @if ($recentTranslations->count() > 0)
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-4 sm:mb-6">
                    <i class="fas fa-history mr-2"></i> Recent Translations
                </h2>
                <div class="space-y-3 sm:space-y-4">
                    @foreach ($recentTranslations as $translation)
                        <div class="bg-white p-3 sm:p-4 rounded-lg shadow hover:shadow-md transition">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <span
                                            class="bg-purple-100 text-purple-800 px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                                            {{ $translation->language_name }}
                                        </span>
                                        <span class="text-gray-500 text-xs sm:text-sm">
                                            {{ $translation->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 text-xs sm:text-sm mb-1 break-words">
                                        <strong>Original:</strong> {{ Str::limit($translation->original_text, 80) }}
                                    </p>
                                    <p class="text-gray-800 text-xs sm:text-sm break-words">
                                        <strong>Translation:</strong> {{ Str::limit($translation->translated_text, 80) }}
                                    </p>
                                </div>
                                <div class="flex space-x-2">
                                    @if ($translation->audio_url)
                                        <a href="{{ route('download', $translation->id) }}"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition text-sm"
                                            title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4 sm:mt-6">
                    <a href="{{ route('history') }}" class="text-purple-600 hover:text-purple-800 font-semibold text-sm sm:text-base">
                        View All History <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('translationForm');
            const inputText = document.getElementById('inputText');
            const charCount = document.getElementById('charCount');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const resultSection = document.getElementById('resultSection');
            const translateBtn = document.getElementById('translateBtn');
            const toggleSettings = document.getElementById('toggleSettings');
            const voiceSettings = document.getElementById('voiceSettings');
            const speedSlider = document.getElementById('speedSlider');
            const pitchSlider = document.getElementById('pitchSlider');
            const speedValue = document.getElementById('speedValue');
            const pitchValue = document.getElementById('pitchValue');

            let currentAudioUrl = null;
            let currentTranslationId = null;

            // Character counter
            inputText.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });

            // Toggle voice settings
            toggleSettings.addEventListener('click', function() {
                voiceSettings.classList.toggle('hidden');
            });

            // Update speed display
            speedSlider.addEventListener('input', function() {
                speedValue.textContent = this.value + 'x';
            });

            // Update pitch display
            pitchSlider.addEventListener('input', function() {
                pitchValue.textContent = this.value;
            });

            // Form submission
            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                // Validation
                if (!inputText.value.trim()) {
                    showError('Please enter some text to translate');
                    return;
                }

                // Show loading
                translateBtn.disabled = true;
                loadingSpinner.classList.remove('hidden');
                resultSection.classList.add('hidden');

                try {
                    const formData = new FormData(form);

                    const response = await fetch('{{ route('translate') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Display translated text
                        document.getElementById('translatedText').textContent = data.data
                            .translated_text;

                        // Set audio source
                        const audioPlayer = document.getElementById('audioPlayer');
                        audioPlayer.src = data.data.audio_url;
                        currentAudioUrl = data.data.audio_url;
                        currentTranslationId = data.data.id;

                        // Show result section
                        resultSection.classList.remove('hidden');

                        // Scroll to result
                        resultSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });
                    } else {
                        showError(data.message || 'Translation failed. Please try again.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showError('An error occurred. Please check your connection and try again.');
                } finally {
                    translateBtn.disabled = false;
                    loadingSpinner.classList.add('hidden');
                }
            });

            // Download button
            document.getElementById('downloadBtn').addEventListener('click', function() {
                if (currentTranslationId) {
                    window.location.href = `/download/${currentTranslationId}`;
                }
            });

            // New translation button
            document.getElementById('newTranslation').addEventListener('click', function() {
                form.reset();
                resultSection.classList.add('hidden');
                inputText.focus();
                charCount.textContent = '0';
                speedValue.textContent = '1.0x';
                pitchValue.textContent = '0';
            });
        });
    </script>
@endpush