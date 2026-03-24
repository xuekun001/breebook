{{-- Web Application Manifest --}}
<link rel="manifest" href="/manifest.json">

{{-- Chrome for Android theme color --}}
<meta name="theme-color" content="{{ $config['theme_color'] }}">

{{-- Add to homescreen for Chrome on Android --}}
<meta name="mobile-web-app-capable" content="{{ $config['display'] == 'standalone' ? 'yes' : 'no' }}">
<meta name="application-name" content="{{ $config['short_name'] }}">
<link rel="icon" sizes="{{ data_get(end($config['icons']), 'sizes') }}"
    href="{{ pwa_asset(data_get(end($config['icons']), 'src')) }}">

{{-- Add to homescreen for Safari on iOS --}}
<meta name="apple-mobile-web-app-capable" content="{{ $config['display'] == 'standalone' ? 'yes' : 'no' }}">
<meta name="apple-mobile-web-app-status-bar-style" content="{{ $config['status_bar'] }}">
<meta name="apple-mobile-web-app-title" content="{{ $config['short_name'] }}">
<link rel="apple-touch-icon" href="{{ pwa_asset(data_get(end($config['icons']), 'src')) }}">


{{-- Splah screens for Safari on iOS --}}
@if (config('pwa.manifest.splash'))
    <link href="{{ pwa_asset($config['splash']['828x1792']) }}"
        media="(device-width: 320px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ pwa_asset($config['splash']['1242x2688']) }}"
        media="(device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
@endif


{{-- Tile for Win8 --}}
<meta name="msapplication-TileColor" content="{{ $config['background_color'] }}">
<meta name="msapplication-TileImage" content="{{ pwa_asset(data_get(end($config['icons']), 'src')) }}">

<script type="text/javascript">
    "serviceWorker" in navigator && navigator.serviceWorker.register(
        "/serviceworker.js?t=" + (new Date).getTime(), {
            scope: "."
        }).then(function(e) {
        console.log("serviceWorker 注册 successful 到 scope: ", e.scope)
    }, function(e) {
        console.log("serviceWorker 注册 failed: ", e)
    });
</script>
