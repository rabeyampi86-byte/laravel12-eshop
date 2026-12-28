<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="{{ asset('shop-template/assets/favicon.ico') }}">
    {{-- The template's CSS. It includes Bootstrap, so shop.css does not import it again. --}}
    <link rel="stylesheet" href="{{ asset('shop-template/css/styles.css') }}">
    @viteReactRefresh
    @vite(['resources/css/shop.css', 'resources/js/app.jsx'])

    <x-inertia::head>
        <title>My Shop</title>
    </x-inertia::head>
</head>
<body>
    <x-inertia::app />
</body>
</html>
