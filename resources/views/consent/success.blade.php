<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-green-500">Thank You!</h1>
        <p class="text-gray-700 dark:text-gray-300 mt-2">Your consent form has been submitted successfully.</p>
        <p class="text-gray-500 dark:text-gray-400 mt-4">You may now close this window.</p>
    </div>
</body>
</html>
