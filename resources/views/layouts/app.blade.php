<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Campus Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    <x-navbar />

    <main class="container mx-auto py-4">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>
