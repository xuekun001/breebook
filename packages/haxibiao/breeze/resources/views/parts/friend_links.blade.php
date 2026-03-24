@php
    $links = [];
@endphp
{{-- 友情链接的事情交给cf workers --}}

@foreach ($links as $link)
    <a href="{{ $link['website_domain'] }}">{{ $link['website_name'] }}</a><em> · </em>
@endforeach
