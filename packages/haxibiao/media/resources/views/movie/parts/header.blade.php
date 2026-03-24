<div class="w-full bg-white border-b border-b-[#0000000d] shadow-sm shadow-[#0000000d]">
    <div class="max-w-screen-xl px-2 mx-auto md:px-4 xl:px-0">
        <div class="flex items-center w-full h-16">
            @include('movie.parts.banner')
            <ul class="flex items-center flex-1 h-full md:space-x-8">
                <li class="hidden ml-4 md:block">
                    <a href="/">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == 'dianshiju' ? 'text-[#ff5c38]' : '' }}">首页</span>
                    </a>
                </li>
                <li class="hidden md:block">
                    <a href="/dianshiju">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == 'dianshiju' ? 'text-[#ff5c38]' : '' }}">电视剧</span>
                    </a>
                </li>
                <li class="hidden md:block">
                    <a href="/dianying">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == 'dianying' ? 'text-[#ff5c38]' : '' }}">电影</span>
                    </a>
                </li>
                <li class="hidden md:block">
                    <a href="/movie/zongyi">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == 'movie/zongyi' ? 'text-[#ff5c38]' : '' }}">综艺</span>
                    </a>
                </li>
                <li class="hidden md:block">
                    <a href="/movie/dongman">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == 'movie/dongman' ? 'text-[#ff5c38]' : '' }}">动漫</span>
                    </a>
                </li>
                <li class="hidden md:block">
                    <a href="/movie/lunli">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == 'movie/lunli' ? 'text-[#ff5c38]' : '' }}">伦理</span>
                    </a>
                </li>
                <li class="block ml-1 mr-3 md:hidden">
                    <a href="/">
                        <span
                            class="text-base text-black hover:text-[#ff5c38] {{ request()->path() == '/' ? 'text-[#ff5c38]' : '' }}">网站首页</span>
                    </a>
                </li>
                <li>
                    <a href="/apps">
                        <span class="text-base text-black hover:text-[#ff5c38]">下载APP</span>
                    </a>
                </li>
            </ul>
            @include('movie.parts.search_box')
        </div>
    </div>
</div>
