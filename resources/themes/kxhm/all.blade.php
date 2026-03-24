<x-guest-layout>

    <x-slot name="title">
        全部漫画
    </x-slot>

    <div class="bg-[#0B0C2A]">

        @include('cartoon.parts.nav', ['all' => true])

        <div class="bg-[#0B0C2A]" x-data="app()">
            <div class="flex flex-col px-5 mx-auto max-w-7xl md:flex-row">
                <div class="">
                    <div class="mb-10">
                        <div class="my-10">
                            <div class="flex flex-wrap items-center mb-6">
                                <a href="/cartoon/all"
                                    class="text- mr-3 bg-[#E53537] py-3 px-6 text-sm text-gray-100">全部</a>
                                <a href="/cartoon/all?china=1" class="px-6 py-3 mr-3 text-sm text-gray-300 text-">国漫</a>
                                <a href="/cartoon/all?korea=1" class="px-6 py-3 mr-3 text-sm text-gray-300 text-">韩漫</a>
                                <a href="/cartoon/all?japan=1" class="px-6 py-3 mr-3 text-sm text-gray-300 text-">日漫</a>
                            </div>
                            <div class="flex flex-wrap items-center mb-6">
                                <a href="/cartoon/all"
                                    class="text- mr-3 bg-[#E53537] py-3 px-6 text-sm text-gray-100">全部</a>
                                <a href="/cartoon/all?finish=1"class="px-6 py-3 mr-3 text-sm text-gray-300 text-">完结</a>
                                <a
                                    href="/cartoon/all?continue=1"class="px-6 py-3 mr-3 text-sm text-gray-300 text-">连载</a>
                            </div>
                            <div class="flex flex-wrap items-center mb-6">
                                <a href="/cartoon/all?hot=1"
                                    class="text- mr-3 bg-[#E53537] py-3 px-6 text-sm text-gray-100">最热门</a>
                                <a href="/cartoon/all?update=1"
                                    class="px-6 py-3 mr-3 text-sm text-gray-300 text-">最近更新</a>
                                <a href="/cartoon/all?new=1" class="px-6 py-3 mr-3 text-sm text-gray-300 text-">最新上架</a>
                            </div>
                        </div>
                        <ul class="grid grid-cols-2 gap-x-5 gap-y-5 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($data['all'] as $cartoon)
                                <li class="flex flex-col">
                                    <a href="/cartoon/{{ $cartoon->id }}" class="relative block">
                                        <img src="{{ $cartoon->cover }}" alt=""
                                            class="aspect-[3/4] rounded-md" />
                                        <p
                                            class="absolute top-2 left-2 rounded-sm bg-[#E53537] px-2 text-sm text-[#fff]">
                                            连载
                                        </p>
                                        <div class="absolute right-2 bottom-2 flex w-20 rounded-sm bg-[#3D3D3D]">
                                            <svg class="block w-5 h-5 mx-2 fill-white" viewBox="0 0 1024 1024"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1018.737778 480.711111s-4.266667-12.8-8.533334-17.066667l-21.333333-42.666666c-21.333333-34.133333-51.2-76.8-93.866667-123.733334C813.937778 207.644444 685.937778 113.777778 511.004444 113.777778s-302.933333 93.866667-384 183.466666c-42.666667 46.933333-72.533333 89.6-93.866666 123.733334-8.533333 17.066667-17.066667 29.866667-21.333334 42.666666-4.266667 4.266667-8.533333 17.066667-8.533333 17.066667-4.266667 12.8-4.266667 25.6 0 34.133333 0 0 4.266667 12.8 8.533333 17.066667l21.333334 42.666667c21.333333 34.133333 51.2 76.8 93.866666 123.733333 81.066667 89.6 209.066667 183.466667 384 183.466667s302.933333-93.866667 384-183.466667c42.666667-46.933333 72.533333-89.6 93.866667-123.733333 8.533333-17.066667 17.066667-29.866667 21.333333-42.666667 4.266667-4.266667 8.533333-17.066667 8.533334-17.066667 4.266667-12.8 4.266667-21.333333 0-34.133333z m-102.4 46.933333c-17.066667 29.866667-46.933333 72.533333-81.066667 110.933334-76.8 81.066667-183.466667 157.866667-324.266667 157.866666s-247.466667-76.8-324.266666-157.866666c-38.4-38.4-64-81.066667-81.066667-110.933334-8.533333-12.8-12.8-21.333333-17.066667-29.866666 4.266667-8.533333 8.533333-17.066667 17.066667-29.866667 21.333333-29.866667 46.933333-72.533333 81.066667-110.933333C263.537778 275.911111 370.204444 199.111111 511.004444 199.111111s247.466667 76.8 324.266667 157.866667c38.4 38.4 64 81.066667 81.066667 110.933333 8.533333 12.8 12.8 21.333333 17.066666 29.866667-4.266667 8.533333-12.8 17.066667-17.066666 29.866666z"
                                                    p-id="2581"></path>
                                                <path
                                                    d="M511.004444 344.177778c-76.8 0-145.066667 68.266667-145.066666 153.6 0 85.333333 68.266667 153.6 145.066666 153.6 76.8 0 145.066667-68.266667 145.066667-153.6 0-85.333333-68.266667-153.6-145.066667-153.6z m-230.4 153.6c0-128 102.4-238.933333 230.4-238.933334s230.4 110.933333 230.4 238.933334-102.4 238.933333-230.4 238.933333-230.4-110.933333-230.4-238.933333z"
                                                    p-id="2582"></path>
                                            </svg>
                                            <p class="text-sm text-white">1.2w</p>
                                        </div>
                                    </a>
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="my-4 text-white">{{ $cartoon->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="pager">
                            {!! $data['all']->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="bg-[#070721] shadow-md">
            <div class="relative flex items-center justify-between px-5 pt-10 mx-auto max-w-7xl">
                <a href="#head"
                    class="absolute right-1/2 -top-6 -mr-6 flex h-12 w-12 items-center justify-center rounded-full bg-[#FE0101]">
                    <svg class="w-5 h-5 fill-white" viewBox="0 0 1024 1024" version="1.1"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M854.016 739.328l-313.344-309.248-313.344 309.248q-14.336 14.336-32.768 21.504t-37.376 7.168-36.864-7.168-32.256-21.504q-29.696-28.672-29.696-68.608t29.696-68.608l376.832-373.76q14.336-14.336 34.304-22.528t40.448-9.216 39.424 5.12 31.232 20.48l382.976 379.904q28.672 28.672 28.672 68.608t-28.672 68.608q-14.336 14.336-32.768 21.504t-37.376 7.168-36.864-7.168-32.256-21.504z"
                            p-id="3926"></path>
                    </svg>
                </a>
                <div class="flex flex-col items-center justify-between w-full md:flex-row">
                    <div class="flex py-2">
                        <p class="text-3xl text-[#FE0101]">开心</p>
                        <p class="text-3xl text-white">看漫画</p>
                    </div>
                    <ul class="flex items-center py-2">
                        <li class="h-full px-5 mr-3">
                            <a href="/" class="flex items-center h-full">
                                <p class="text-sm text-white duration-500">首页</p>
                            </a>
                        </li>
                        <li class="h-full px-5 mr-3">
                            <a href="/cartoon/all" class="flex items-center h-full">
                                <p class="text-sm text-white duration-500">全部漫画</p>
                            </a>
                        </li>
                        <li class="h-full px-5 mr-3">
                            <a href="//twhm.xyz/Rank" class="flex items-center h-full">
                                <p class="text-sm text-white duration-500">排行</p>
                            </a>
                        </li>
                    </ul>
                    <div class="flex flex-col items-center">
                        <p class="py-2 text-[#3D3D3D]">Copyright ©2022 All rights reserved</p>
                        <div class="flex py-2">
                            <p class="text-md text-[#FE0101]">开心</p>
                            <p class="text-white text-md">看漫画</p>
                        </div>
                        <div class="mb-10 flex h-16 w-16 items-center justify-center bg-[#FE5701]">
                            <svg class="w-10 h-10 fill-white" viewBox="0 0 1024 1024" version="1.1"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M1024.5 240v13.3L570.2 492.9c-36.9 19.5-81 19.7-118.2 0.7L0.5 261.8V240c0-35.3 28.7-64 64-64h896c35.3 0 64 28.7 64 64z"
                                    p-id="2694"></path>
                                <path
                                    d="M1024.5 325.7V784c0 35.3-28.7 64-64 64h-896c-35.3 0-64-28.7-64-64V333.7l452 232c37.1 19.1 81.2 18.8 118.1-0.7l453.9-239.3z"
                                    p-id="2695"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>


    <script>
        function app() {
            return {
                init() {

                }
            }
        }
    </script>

</x-guest-layout>
