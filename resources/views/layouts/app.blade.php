<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="container mx-auto mt-10 mb-10 max-w-lg">

<div>
    <h2 class="text-2xl mb-4">Create polls</h2>
    <livewire:pages::poll.create />
</div>

<div>
    <h2 class="text-2xl mb-4">Available polls</h2>
    <livewire:polls />
</div>

@livewireScripts
</body>
</html>

