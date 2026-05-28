@props([
'title' => 'Floenk'
])

<!DOCTYPE html>
<html lang="en" data-theme="dracula">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @VITE(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-primary">
    <x-nav/>

    <main class="mx-w-3xl mx-auto p-8 mt-6">
        {{ $slot  }}
    </main>
    
</body>
</html>