<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        {{-- Top nav / sidebar could go here --}}
        <main class="max-w-6xl mx-auto py-6">
            @yield('content')
        </main>
    </div>
</body>
</html>