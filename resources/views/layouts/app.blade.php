<!DOCTYPE html>
<html class="h-full bg-gray-900">
<head>
    <title>My Laravel App</title>

    @vite('resources/css/app.css')

    <script type="module" src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1.0.0"></script>
</head>

<body class="h-full text-white">

<nav class="bg-gray-800/60 px-6 py-4 flex gap-4">
    <a href="/" class="hover:text-indigo-400">Home</a>
    <a href="/about" class="hover:text-indigo-400">About</a>
    <a href="/kalkulator" class="hover:text-indigo-400">Kalkulator</a>
    <a href="/galeri" class="hover:text-indigo-400">Galeri</a>
</nav>

<main class="p-6">
    @yield('content')
</main>

</body>
</html>