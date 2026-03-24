<nav id="head" class="h-16 bg-[#070721] shadow-md">
    <div class="flex items-center justify-between h-16 px-5 mx-auto max-w-7xl">
        <div class="flex items-center justify-between w-full">
            <a href="/" class="flex">
                <p class="text-3xl text-[#FE0101]">{{ config('APP_NAME_CN') }}</p>
            </a>
            <ul class="items-center hidden h-16 sm:flex" x-data="navData()">
                <script>
                    function navData() {
                        return {
                            init() {
                                currentNav = 'home';
                                if (location.href.includes('cartoon/all')) {
                                    currentNav = 'all';
                                    isAll = true;
                                    isHome = false;
                                    isRank = false
                                }
                                if (location.href.includes('cartoon/rank')) {
                                    currentNav = 'rank';
                                    isRank = true;
                                    isHome = false;
                                    isAll = false
                                }
                                console.log('currentNav', currentNav);
                            },
                            isRank: false,
                            isAll: false,
                            isHome: true,
                            currentNav: 'home'
                        }
                    }
                </script>

                <li class="h-full px-5 mr-3" :class="{ 'bg-[#FE0101]': isHome }">
                    <a href="/" class="flex items-center h-full">
                        <p class="text-sm text-white duration-500">首页</p>
                    </a>
                </li>
                <li class="h-full px-5 mr-3" :class="{ 'bg-[#FE0101]': isAll }">
                    <a href="/cartoon/all" class="flex items-center h-full">
                        <p class="text-sm text-[#ccc] duration-500 hover:text-white">全部漫画</p>
                    </a>
                </li>
                <li class="h-full px-5 mr-3" :class="{ 'bg-[#FE0101]': isRank }">
                    <a href="/cartoon/rank" class="flex items-center h-full">
                        <p class="text-sm text-[#ccc] duration-500 hover:text-white">排行</p>
                    </a>
                </li>
                <li class="h-full px-5 mr-3">
                    <a href="{{ env('CPA_APP') }}" class="flex items-center h-full">
                        <p class="text-sm text-[#ccc] duration-500 hover:text-white">下载APP</p>
                    </a>
                </li>
            </ul>
            <div class="flex items-center">
                <a href="/cartoon/search" class="w-10 h-full">
                    <svg class="w-6 h-6 mx-2 fill-white" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M469.333 192c153.174 0 277.334 124.16 277.334 277.333 0 68.054-24.534 130.411-65.216 178.688L846.336 818.24l-48.341 49.877L630.4 695.125a276.053 276.053 0 0 1-161.067 51.542C316.16 746.667 192 622.507 192 469.333S316.16 192 469.333 192z m0 64C351.51 256 256 351.51 256 469.333s95.51 213.334 213.333 213.334 213.334-95.51 213.334-213.334S587.157 256 469.333 256z">
                        </path>
                    </svg>
                </a>
                <div class="relative group">
                    <button class="ml-3 flex items-center bg-[#222222] p-1 sm:hidden">
                        <p class="text-sm text-white">更多</p>
                        <svg class="block w-5 h-5 mx-2 fill-white" viewBox="0 0 1024 1024"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M918.507 443.947H104.64c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16s-30.72-68.16-68.16-68.16z m-0.32 306.88H104.32c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16 0-37.547-30.614-68.16-68.16-68.16z m1.066-610.667H105.387c-37.547 0-68.16 30.72-68.16 68.16 0 37.547 30.72 68.16 68.16 68.16h813.866c37.547 0 68.16-30.72 68.16-68.16 0-37.547-30.72-68.16-68.16-68.16z"
                                p-id="7360"></path>
                        </svg>
                    </button>
                    <div
                        class="absolute right-0 z-50 w-56 h-0 overflow-hidden transition-all duration-700 bg-white shadow-xl top-10 group-hover:h-48">
                        <div class="p-5">
                            <a class="block mb-4" href="/"> 首页 </a>
                            <a class="block mb-4" href="/cartoon/all"> 全部漫画 </a>
                            <a class="block mb-4" href="/cartoon/rank"> 排行 </a>
                            <a class="block mb-4" href="{{ env('CPA_APP') }}"> 下载APP </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
