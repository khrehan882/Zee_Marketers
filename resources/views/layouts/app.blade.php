<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    <div class="flex min-h-screen">

        {{-- Main content --}}
        <div class="flex-1 flex flex-col">

            {{-- Page Heading (optional) --}}
            @isset($header)
                <header class="bg-white shadow p-4">
                    {{ $header }}
                </header>
            @endisset

            {{-- Page Content --}}
            <main class="flex-1 p-6 bg-gray-100">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>
