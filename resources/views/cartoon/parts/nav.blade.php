@php
    $is_in_chapter = str_contains(request()->path(), '/chapter/');
@endphp

<nav class="{{ $is_in_chapter ? 'fixed top-0 left-0 right-0 z-30' : '' }} bg-white shadow-md">
    <div class="flex items-center justify-between px-5 py-2 mx-auto max-w-7xl">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center">
                <div class="relative block group md:hidden">
                    <svg class=" h-6 w-6 fill-[#333] mr-2" viewBox="0 0 1024 1024" version="1.1"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M918.507 443.947H104.64c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16s-30.72-68.16-68.16-68.16z m-0.32 306.88H104.32c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16 0-37.547-30.614-68.16-68.16-68.16z m1.066-610.667H105.387c-37.547 0-68.16 30.72-68.16 68.16 0 37.547 30.72 68.16 68.16 68.16h813.866c37.547 0 68.16-30.72 68.16-68.16 0-37.547-30.72-68.16-68.16-68.16z"
                            p-id="7360"></path>
                    </svg>
                    <div
                        class="absolute left-0 z-50 w-56 h-0 overflow-hidden transition-all duration-700 bg-white shadow-xl top-10 group-hover:h-36">
                        <div class="p-5">
                            <a class="block mb-4" href="/"> 首页 </a>
                            <a class="block mb-4" href="/cartoon"> 漫画分类 </a>
                            <a class="block mb-4" href="/book"> 小说 </a>
                        </div>
                    </div>
                </div>
                <img src="/img/logo/boylove.svg" class="w-24 h-10 rounded-md" />
            </div>
            <ul class="items-center hidden md:flex">
                <li class="mr-7">
                    <a href="/" class="flex items-center">
                        <div class="relative">
                            <div
                                class="h-8 w-8 rounded-full {{ starts_with(request()->path(), '/') ? 'bg-[#FFBF99]' : '' }}">
                            </div>
                            <div class="absolute top-0 bottom-0 left-0 right-0 text-center">
                                <p class="text-md leading-8 text-[#2A638D] duration-500">首页</p>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="mr-7">
                    <a href="/cartoon" class="flex items-center">
                        <div class="relative">
                            <div
                                class="mx-5 h-8 w-8 rounded-full {{ starts_with(request()->path(), 'cartoon') ? 'bg-[#FFBF99]' : '' }} bg-white hover:bg-[#FFBF99]">
                            </div>
                            <div class="absolute top-0 bottom-0 left-0 right-0 text-center">
                                <p class="leading-8 text-gray-700 duration-500 text-md">漫画分类</p>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="mr-7">
                    <a href="/book" class="flex items-center">
                        <div class="relative">
                            <div
                                class="h-8 w-8 rounded-full {{ starts_with(request()->path(), 'book') ? 'bg-[#FFBF99]' : '' }} bg-white hover:bg-[#76C5CC]">
                            </div>
                            <div class="absolute top-0 bottom-0 left-0 right-0 text-center">
                                <p class="leading-8 duration-500 text-md text-7ray-800">小说</p>
                            </div>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="flex items-center bg-white">
                <div
                    class="w-48 mr-3 overflow-hidden duration-300 ease-in bg-gray-100 rounded-full focus-within:shadow-gary-200 h-9 focus-within:shadow-md">
                    @php
                        $search_action = '/cartoon/search';
                        if (str_contains(request()->path(), 'book')) {
                            $search_action = '/book/search';
                        }
                    @endphp
                    <form method="get" action="{{ $search_action }}" class="flex items-center h-full">
                        <input placeholder="请输入关键词..." name="query"
                            class="w-full h-full py-0 m-0 ml-5 text-xs text-black bg-gray-100 placeholder:text-gray-500 focus:outline-none sm:text-sm" />
                        <button type="submit" class="w-10 h-full">
                            <svg class="w-6 h-6 mx-2 fill-slate-400" viewBox="0 0 1024 1024"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M469.333 192c153.174 0 277.334 124.16 277.334 277.333 0 68.054-24.534 130.411-65.216 178.688L846.336 818.24l-48.341 49.877L630.4 695.125a276.053 276.053 0 0 1-161.067 51.542C316.16 746.667 192 622.507 192 469.333S316.16 192 469.333 192z m0 64C351.51 256 256 351.51 256 469.333s95.51 213.334 213.333 213.334 213.334-95.51 213.334-213.334S587.157 256 469.333 256z">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
