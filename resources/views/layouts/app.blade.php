<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hot Wheels Collector Store')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Pixel Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'pixel': ['"Press Start 2P"', 'cursive'],
                        'body': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'hw': {
                            'red': '#C41E3A',
                            'darkred': '#8B0000',
                            'yellow': '#FFD700',
                            'darkyellow': '#DAA520',
                            'blue': '#1a1a2e',
                            'darkblue': '#0f0f1a',
                            'gray': '#2a2a3e',
                            'lightgray': '#3a3a4e',
                        },
                    },
                },
            },
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/hotwheels.css') }}">

    @stack('styles')
</head>
<body class="font-sans min-h-screen flex flex-col">
    @include('components.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('components.footer')

    <!-- Global JS -->
    <script src="{{ asset('js/navbar.js') }}"></script>

    @stack('scripts')
</body>
</html>