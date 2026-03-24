<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? '' }} - {{ config('app.name_cn', '免费漫画') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="/css/swiper.min.css" />
</head>

<body>
    <div class="font-sans antialiased text-gray-900" x-data="app()">
        {{ $slot }}
    </div>

    @include('parts.footer.js')
</body>

</html>
