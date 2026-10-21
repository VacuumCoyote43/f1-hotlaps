<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08080c">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <title inertia>{{ config('app.name', 'F1 Hotlaps') }}</title>

    @routes
    @vite(['resources/js/app.js', "resources/js/pages/{$page['component']}.vue"])
    @inertiaHead
</head>
<body class="h-full">
    @inertia
</body>
</html>
