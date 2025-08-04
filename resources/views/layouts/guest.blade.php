<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Pacifico&family=Poppins:wght@700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased" style="background: #f8fafc url('{{ asset('images/DSH background.jpg') }}') no-repeat center center fixed; background-size: cover; min-height: 100vh;">
        <div class="min-h-screen flex items-center justify-center">
            <div class="w-full sm:max-w-md flex flex-col items-center">
                <div class="bg-white rounded-lg shadow-lg p-4 mb-4">
                    <a href="/" style="display: inline-block; transform: scale(0.7); margin-bottom: 0; padding-bottom: 0;">
                        <x-application-logo class="fill-current text-gray-500" style="display: inline-block; margin-bottom: 0; padding-bottom: 0;" />
                    </a>
                </div>
                <div class="w-full px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg" style="margin-top: 0;">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
