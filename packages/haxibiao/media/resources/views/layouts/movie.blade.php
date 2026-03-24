<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - {{ seo_site_name() }}</title>
    <meta name="keywords" content="@yield('keywords')" />
    <meta name="description" content="@yield('description')" />

    @stack('meta')

    @pwa

    @stack('css')

    @livewireStyles

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <div class="relative w-full min-h-screen">
        <main>
            @include('movie.parts.header')
            @yield('content')
            {{ $slot ?? '' }}
            @include('movie.parts.footer')
        </main>
    </div>

    {{-- jetsteam views 用layouts app --}}
    @stack('modals')

    @stack('js')

    @livewireScripts
</body>

</html>
