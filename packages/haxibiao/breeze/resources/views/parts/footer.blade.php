<footer id="footer" class="clear-both">
    {{-- 站点地图 --}}
    {{-- @include('parts.sitemap_links') --}}

    {{-- 友情链接 --}}
    {!! seo_friendly_urls() !!}

    @include('parts.footer_icp')

    @include('parts.footer_copyright')
    
</footer>

@include('parts.js_for_footer')
