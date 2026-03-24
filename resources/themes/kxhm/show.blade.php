<x-guest-layout>

    <x-slot name="title">
        {{ $cartoon->name }}
    </x-slot>

    <div class="bg-[#0B0C2A]">

        @include('cartoon.parts.nav')

        <div class="bg-[#0B0C2A]" x-data="{}">
            <div class="py-10 mx-auto max-w-7xl">
                <div class="flex flex-col p-5 shadow-sm md:flex-row ">
                    <img src="{{ $cartoon->cover }}" class="mr-7 h-80 w-60 mb-7" />
                    <div class="flex flex-col">
                        <div class="flex justify-between mb-5">
                            <div class="">
                                <p class="mb-2 text-2xl text-white">{{ $cartoon->name }}</p>
                                <p class="text-sm text-[#B7B7B7]">美娜讚 / 鋼鐵王</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="flex mb-2">
                                    <svg class="mr-1 h-6 w-6 fill-[#E89F12]" viewBox="0 0 1024 1024"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M784.16441 645.6c-3.8 3.7-5.5 9-4.6 14.2L835.36441 985c1.8 10.3-6.4 18.7-15.8 18.7-2.5 0-5-0.6-7.5-1.9L520.16441 848.3c-2.3-1.2-4.9-1.8-7.5-1.8s-5.1 0.6-7.5 1.8l-292.1 153.5c-2.5 1.3-5 1.9-7.5 1.9-9.3 0-17.5-8.4-15.8-18.7L245.66441 659.8c0.9-5.2-0.8-10.5-4.6-14.2L4.86441 415.3C-4.63559 406 0.56441 389.9 13.66441 388l326.5-47.5c5.2-0.8 9.7-4 12-8.8l146-295.9c2.9-5.9 8.6-8.9 14.3-8.9s11.4 3 14.3 8.9l146 295.9c2.3 4.7 6.8 8 12 8.8L1011.66441 388c13.1 1.9 18.4 18 8.9 27.3L784.16441 645.6z"
                                            p-id="3419"></path>
                                    </svg>
                                    <svg class="mr-1 h-6 w-6 fill-[#E89F12]" viewBox="0 0 1024 1024"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M784.16441 645.6c-3.8 3.7-5.5 9-4.6 14.2L835.36441 985c1.8 10.3-6.4 18.7-15.8 18.7-2.5 0-5-0.6-7.5-1.9L520.16441 848.3c-2.3-1.2-4.9-1.8-7.5-1.8s-5.1 0.6-7.5 1.8l-292.1 153.5c-2.5 1.3-5 1.9-7.5 1.9-9.3 0-17.5-8.4-15.8-18.7L245.66441 659.8c0.9-5.2-0.8-10.5-4.6-14.2L4.86441 415.3C-4.63559 406 0.56441 389.9 13.66441 388l326.5-47.5c5.2-0.8 9.7-4 12-8.8l146-295.9c2.9-5.9 8.6-8.9 14.3-8.9s11.4 3 14.3 8.9l146 295.9c2.3 4.7 6.8 8 12 8.8L1011.66441 388c13.1 1.9 18.4 18 8.9 27.3L784.16441 645.6z"
                                            p-id="3419"></path>
                                    </svg>
                                    <svg class="mr-1 h-6 w-6 fill-[#E89F12]" viewBox="0 0 1024 1024"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M784.16441 645.6c-3.8 3.7-5.5 9-4.6 14.2L835.36441 985c1.8 10.3-6.4 18.7-15.8 18.7-2.5 0-5-0.6-7.5-1.9L520.16441 848.3c-2.3-1.2-4.9-1.8-7.5-1.8s-5.1 0.6-7.5 1.8l-292.1 153.5c-2.5 1.3-5 1.9-7.5 1.9-9.3 0-17.5-8.4-15.8-18.7L245.66441 659.8c0.9-5.2-0.8-10.5-4.6-14.2L4.86441 415.3C-4.63559 406 0.56441 389.9 13.66441 388l326.5-47.5c5.2-0.8 9.7-4 12-8.8l146-295.9c2.9-5.9 8.6-8.9 14.3-8.9s11.4 3 14.3 8.9l146 295.9c2.3 4.7 6.8 8 12 8.8L1011.66441 388c13.1 1.9 18.4 18 8.9 27.3L784.16441 645.6z"
                                            p-id="3419"></path>
                                    </svg>
                                    <svg class="mr-1 h-6 w-6 fill-[#E89F12]" viewBox="0 0 1024 1024"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M784.16441 645.6c-3.8 3.7-5.5 9-4.6 14.2L835.36441 985c1.8 10.3-6.4 18.7-15.8 18.7-2.5 0-5-0.6-7.5-1.9L520.16441 848.3c-2.3-1.2-4.9-1.8-7.5-1.8s-5.1 0.6-7.5 1.8l-292.1 153.5c-2.5 1.3-5 1.9-7.5 1.9-9.3 0-17.5-8.4-15.8-18.7L245.66441 659.8c0.9-5.2-0.8-10.5-4.6-14.2L4.86441 415.3C-4.63559 406 0.56441 389.9 13.66441 388l326.5-47.5c5.2-0.8 9.7-4 12-8.8l146-295.9c2.9-5.9 8.6-8.9 14.3-8.9s11.4 3 14.3 8.9l146 295.9c2.3 4.7 6.8 8 12 8.8L1011.66441 388c13.1 1.9 18.4 18 8.9 27.3L784.16441 645.6z"
                                            p-id="3419"></path>
                                    </svg>
                                    <svg class="h-6 w-6 fill-[#E89F12]" viewBox="0 0 1024 1024"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M1020.53613 415.3c9.5-9.3 4.3-25.4-8.9-27.3l-326.5-47.5c-5.2-0.8-9.7-4-12-8.8l-146-295.9c-2.9-5.9-8.6-8.9-14.3-8.9s-11.4 3-14.3 8.9l-146 295.9c-2.3 4.7-6.8 8-12 8.8L13.73613 388c-13.1 1.9-18.4 18-8.9 27.3l236.3 230.3c3.8 3.7 5.5 9 4.6 14.2L190.03613 985c-1.8 10.3 6.4 18.7 15.8 18.7 2.5 0 5-0.6 7.5-1.9l292.1-153.5c2.3-1.2 4.9-1.8 7.5-1.8s5.1 0.6 7.5 1.8l292.1 153.5c2.5 1.3 5 1.9 7.5 1.9 9.3 0 17.5-8.4 15.8-18.7L779.73613 659.8c-0.9-5.2 0.8-10.5 4.6-14.2l236.2-230.3zM716.63613 670.6L755.93613 900l-206-108.3c-1.7-0.9-3.5-1.7-5.2-2.5V216.3l71 143.8c11.7 23.6 34.2 40 60.2 43.8l230.3 33.5-166.6 162.4c-18.9 18.3-27.5 44.8-23 70.8z"
                                            p-id="3582"></path>
                                    </svg>
                                </div>
                                <p class="text-md text-[#B7B7B7]">评分：9.8</p>
                            </div>
                        </div>
                        <p class="text-md h-24 overflow-hidden text-[#B7B7B7]">
                            {{ $cartoon->introduction ?? '该漫画暂无简介...' }}
                        </p>
                        <div class="flex items-center my-5">
                            <div class="mr-2 h-2 w-2 bg-[#B7B7B7]"></div>
                            <p class="text-[#B7B7B7]">最近更新：2022-09-23</p>
                        </div>
                        <div class="flex mt-5">
                            <a href="/cartoon/{{ $cartoon->id }}/chapter/1"
                                class="mr-2 rounded-l-md bg-[#FE0101] px-8 py-3">
                                <p class="text-sm text-white">开始阅读</p>
                            </a>
                            <a href="{{ env('CPA_APP') }}"
                                class="flex items-center text-white rounded-r-md bg-[#FE0101] px-1">
                                下载APP
                                <svg class="w-3 h-3 fill-white" viewBox="0 0 1024 1024"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M246.109091 1014.690909c-13.963636-13.963636-13.963636-41.890909 0-55.854545L692.945455 512 246.109091 65.163636C232.145455 51.2 232.145455 23.272727 246.109091 9.309091c13.963636-13.963636 41.890909-13.963636 55.854545 0l479.418182 474.763636c13.963636 13.963636 13.963636 41.890909 0 55.854546L301.963636 1014.690909c-9.309091 4.654545-18.618182 9.309091-27.927272 9.309091s-23.272727-4.654545-27.927273-9.309091z"
                                        p-id="3412"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col px-5 md:flex-row">
                    <div class="flex-1 mb-10">
                        <div class="flex items-center">
                            <div class="mr-3 h-8 w-1 bg-[#E53537]"></div>
                            <p class="text-xl text-white">全部章节</p>
                        </div>
                        <ul class="grid grid-cols-2 gap-4 mt-6">
                            @php
                                $chapters = data_get($cartoon->data, 'chapters');
                                $chapters_count = count($chapters);
                            @endphp
                            @foreach ($chapters as $index_hua => $chapter)
                                <li class="w-full">
                                    <a class="block w-full rounded-md bg-[#47485B]"
                                        href="/cartoon/{{ $cartoon->id }}/chapter/{{ $chapters_count - $index_hua }}">
                                        <p class="py-3 text-gray-200 text-md">
                                            {{ data_get($chapter, 'title', $loop->index . '话') }}
                                        </p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="ml-0 mb-16 md:ml-5 lg:w-[400px] md:w-[200px] w-full">
                        <div class="flex justify-between mb-5">
                            <div class="flex items-center">
                                <div class="mr-3 h-8 w-1 bg-[#E53537]"></div>
                                <p class="text-2xl text-white">你可能喜欢</p>
                            </div>
                        </div>
                        <ul class="grid grid-cols-2 lg:grid-cols-2 md:grid-cols-1 gap-x-5 gap-y-5">
                            @foreach ($guess as $cartoon)
                                <li class="flex flex-col">
                                    <a href="" class="relative block">
                                        <img src="{{ $cartoon->cover }}" alt=""
                                            class="aspect-[3/4] rounded-md" />
                                        <p
                                            class="absolute top-2 left-2 rounded-sm bg-[#E53537] px-2 text-sm text-[#fff]">
                                            连载</p>
                                        <div
                                            class="absolute right-2 top-2 flex items-center rounded-sm bg-[#3D3D3D] px-2">
                                            <svg class="block w-4 h-4 mx-1 fill-white" viewBox="0 0 1024 1024"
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
                                        <div class="absolute left-2 bottom-2 rounded-md bg-[#33333399] px-2 py-1">
                                            <p class="text-white tetx-sm">{{ $cartoon->name }}</p>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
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
                            <a href="" class="flex items-center h-full">
                                <p class="text-sm text-white duration-500">首页</p>
                            </a>
                        </li>
                        <li class="h-full px-5 mr-3">
                            <a href="" class="flex items-center h-full">
                                <p class="text-sm text-white duration-500">全部漫画</p>
                            </a>
                        </li>
                        <li class="h-full px-5 mr-3">
                            <a href="" class="flex items-center h-full">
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


</x-guest-layout>
