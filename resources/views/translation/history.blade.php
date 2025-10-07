@extends('layouts.app')

@section('title', 'Translation History')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800 mb-2">
                <i class="fas fa-history mr-2 sm:mr-3"></i> Translation History
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Browse and manage all your previous translations</p>
        </div>

        @if ($translations->count() > 0)
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8">
                <div class="space-y-4 sm:space-y-6">
                    @foreach ($translations as $translation)
                        <div
                            class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-4 sm:p-6 border-l-4 border-purple-500">
                            <div class="flex flex-col">
                                <!-- Translation Info -->
                                <div class="flex-1 mb-4">
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <span
                                            class="bg-purple-100 text-purple-800 px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                                            {{ $translation->language_name }}
                                        </span>
                                        <span class="text-gray-500 text-xs sm:text-sm">
                                            <i class="fas fa-clock mr-1"></i>
                                            <span
                                                class="hidden sm:inline">{{ $translation->created_at->format('M d, Y h:i A') }}</span>
                                            <span class="sm:hidden">{{ $translation->created_at->format('M d, Y') }}</span>
                                        </span>
                                    </div>

                                    <div class="mb-3">
                                        <p class="text-xs sm:text-sm text-gray-500 font-semibold mb-1">Original (English):
                                        </p>
                                        <p class="text-sm sm:text-base text-gray-700 break-words">
                                            {{ $translation->original_text }}</p>
                                    </div>

                                    <div class="mb-3">
                                        <p class="text-xs sm:text-sm text-gray-500 font-semibold mb-1">Translation:</p>
                                        <p class="text-sm sm:text-base text-gray-900 font-medium break-words">
                                            {{ $translation->translated_text }}</p>
                                    </div>

                                    <div
                                        class="flex flex-wrap items-center gap-2 sm:gap-4 text-xs sm:text-sm text-gray-600">
                                        <span>
                                            <i class="fas fa-user mr-1"></i>
                                            {{ ucfirst($translation->voice_gender) }}
                                        </span>
                                        <span>
                                            <i class="fas fa-tachometer-alt mr-1"></i>
                                            {{ $translation->voice_speed }}x
                                        </span>
                                        <span>
                                            <i class="fas fa-sliders-h mr-1"></i>
                                            <span class="hidden sm:inline">Pitch: </span>{{ $translation->voice_pitch }}
                                        </span>
                                    </div>

                                    <!-- Audio Player -->
                                    @if ($translation->audio_url)
                                        <div class="mt-4">
                                            <audio controls class="w-full">
                                                <source src="{{ $translation->audio_url }}" type="audio/mpeg">
                                                Your browser does not support the audio element.
                                            </audio>
                                        </div>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 pt-4 border-t border-gray-200">
                                    @if ($translation->audio_url)
                                        <a href="{{ route('download', $translation->id) }}"
                                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 sm:py-2.5 rounded-lg transition text-center text-sm sm:text-base font-medium"
                                            title="Download Audio">
                                            <i class="fas fa-download mr-2"></i> Download
                                        </a>
                                    @endif

                                    <button onclick="deleteTranslation({{ $translation->id }})"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 sm:py-2.5 rounded-lg transition text-center text-sm sm:text-base font-medium"
                                        title="Delete">
                                        <i class="fas fa-trash mr-2"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6 sm:mt-8">
                    {{ $translations->links() }}
                </div>
            </div>
        @else
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-xl p-8 sm:p-12 text-center">
                <i class="fas fa-inbox text-5xl sm:text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-700 mb-2">No Translations Yet</h3>
                <p class="text-sm sm:text-base text-gray-500 mb-6">Start translating text to see your history here</p>
                <a href="{{ route('home') }}"
                    class="btn-primary text-white font-semibold py-3 px-6 sm:px-8 rounded-lg inline-block transition transform hover:scale-105 text-sm sm:text-base">
                    <i class="fas fa-plus mr-2"></i> Create Translation
                </a>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        async function deleteTranslation(id) {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            });

            if (!result.isConfirmed) {
                return;
            }

            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const response = await fetch(`/translation/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    await Swal.fire({
                        title: 'Deleted!',
                        text: 'Translation deleted successfully',
                        icon: 'success',
                        confirmButtonColor: '#8b5cf6',
                        timer: 2000
                    });
                    location.reload();
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Failed to delete translation',
                        icon: 'error',
                        confirmButtonColor: '#8b5cf6'
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while deleting',
                    icon: 'error',
                    confirmButtonColor: '#8b5cf6'
                });
            }
        }
    </script>
@endpush
