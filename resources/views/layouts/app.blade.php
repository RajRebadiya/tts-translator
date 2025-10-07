<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TTS Translator - Text to Speech Translation')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .wave {
            animation: wave 1.5s ease-in-out infinite;
        }
        @keyframes wave {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 text-white">
                    <i class="fas fa-language text-3xl wave"></i>
                    {{-- <span class="text-2xl font-bold">TTS Translator</span> --}}
                </a>
                <div class="space-x-4">
                    <a href="{{ route('home') }}" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                    <a href="{{ route('history') }}" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-history mr-1"></i> History
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16 py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} TTS Translator. Built with Laravel & Google Cloud APIs</p>
            <p class="text-sm text-gray-400 mt-2">Supports 10+ languages with natural voice synthesis</p>
        </div>
    </footer>

    <script>
        // CSRF Token setup for AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Global error handler
        window.showError = function(message) {
            alert(message);
        };

        window.showSuccess = function(message) {
            alert(message);
        };
    </script>
    @stack('scripts')
</body>
</html>