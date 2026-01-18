<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Kurdish:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Noto Sans Kurdish', sans-serif;
        }
        
        .glass-card {
            background: rgba(15, 30, 82, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 4, 82, 0.2);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .reaction-btn {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .reaction-btn:hover {
            transform: translateY(-4px);
        }
        
        .reaction-btn.active {
            transform: scale(1.1);
        }
        
        .textarea-style {
            background: rgba(15, 30, 82, 0.1);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        
        .textarea-style:focus {
            border-color: rgba(102, 126, 234, 0.5);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body dir="rtl" class="min-h-screen bg-gradient-to-br from-[#0f0f23] via-[#0f1e52] to-[#000328] text-gray-100">
    <!-- Floating Navigation -->
    <nav class="fixed top-6 right-1/2 translate-x-1/2 z-50 w-auto px-6 py-3 glass-card rounded-2xl flex items-center justify-center gap-8">
        <a href="/dashboard" class="flex items-center gap-2 hover:text-purple-300 transition-colors duration-200">
            <i class="fas fa-home text-sm"></i>
            <span class="text-sm font-semibold">بەشێ سەرەکی</span>
        </a>
        
        <div class="w-px h-6 bg-gradient-to-b from-transparent via-white/30 to-transparent"></div>
        
        <a href="/logout" class="flex items-center gap-2 hover:text-red-300 transition-colors duration-200">
            <i class="fas fa-sign-out-alt text-sm"></i>
            <span class="text-sm font-semibold">دەرکەفتن</span>
        </a>
    </nav>

    {{ $slot }}

    <!-- Footer -->
    <footer class="mt-12 pb-6 text-center">
        <p class="text-sm text-gray-400">© 2023 {{ config('app.name', 'Laravel') }}. هەموو مافەکان پارێزراون</p>
    </footer>
</body>
</html>