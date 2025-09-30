<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heading ?? 'Job Board' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-gray-200 py-4">
        <div class="flex justify-center space-x-4">
            <a href="/" class="bg-blue-600 text-white rounded-md px-4 py-2 hover:bg-blue-500">Home</a>
            <a href="/jobs" class="bg-blue-600 text-white rounded-md px-4 py-2 hover:bg-blue-500">Jobs</a>
            <a href="/jobs/create" class="bg-green-600 text-white rounded-md px-4 py-2 hover:bg-green-500">+ Create Job</a>
            <a href="/contact" class="bg-purple-600 text-white rounded-md px-4 py-2 hover:bg-purple-500">Contact</a>
        </div>
    </nav>

    <header class="text-center mt-6">
        <h1 class="text-3xl font-bold text-blue-700">{{ $heading }}</h1>
    </header>

    <main class="mt-6 px-4">
        {{ $slot }}
    </main>

</body>
</html>
