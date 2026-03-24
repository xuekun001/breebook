{{-- GA统计 --}}
{{-- @if ($ga_id = google_tj_id())
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga_id }}"></script>
    <script>
        function gtag() {
            dataLayer.push(arguments)
        }
        window.dataLayer = window.dataLayer || [], gtag("js", new Date), console.log("{{ $ga_id }}",
            "{{ $ga_id }}"), gtag("config", "{{ $ga_id }}");
    </script>
@endif --}}
