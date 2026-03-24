<x-guest-layout>

    <x-slot name="title">
        {{ $cartoon->name }}
    </x-slot>


    <div class="bg-[#FBFAFA]">

        @include('cartoon.parts.nav')

        @include('parts.cpa.banner')

        <div class="mx-auto mt-0 max-w-7xl sm:mt-5">
            <div class="flex flex-row p-2 mx-0 sm:mx-5 sm:p-5">
                <img src="{{ $cartoon->cover }}"
                    class=" md:w-auto w-2/5 mr-3 shadow-lg md:mr-7 md:h-96 aspect-[180/240]" />
                <div class="flex flex-col justify-between">
                    <p class="text-xl">{{ $cartoon->name }}</p>
                    <p class="text-xs text-[#000000] sm:text-sm">连载中</p>
                    <div class="items-center hidden md:flex">
                        <p class="text-xs text-[#777] sm:text-sm">作者：</p>
                        <p class="text-xs text-[#000000] sm:text-sm">{{ $cartoon->author }}</p>
                    </div>
                    <div class="flex items-center">
                        <p class="text-xs text-[#777] sm:text-sm">订阅：</p>
                        <p class="text-xs text-[#000000] sm:text-sm">18,295</p>
                    </div>
                    <div class="items-center hidden sm:flex">
                        <p class="text-xs text-[#777] sm:text-sm">最后更新：</p>
                        <p class="text-xs text-[#000000] sm:text-sm">
                            {{ $cartoon->updated_at ? date('Y-m-d', strtotime($cartoon->updated_at)) : '2022-10-20' }}
                        </p>
                    </div>
                    <div class="flex items-center">
                        <p class="text-xs text-[#777] sm:text-sm">最新话数：</p>
                        <p class="text-xs text-[#000000] sm:text-sm">{{ $cartoon->last_chapter }}</p>
                    </div>
                    <div class="flex">
                        <a href="/cartoon/{{ $cartoon->id }}/chapter/1">
                            <button class="mr-3 rounded-sm bg-[#2A638C] px-8 py-2">
                                <p class="text-xs text-white sm:text-sm">开始阅读</p>
                            </button>
                        </a>
                    </div>

                    <div class="flex items-center">
                        <p class="text-xs text-[#777] sm:text-sm">标签：</p>
                        <ul class="flex flex-wrap flex-1">
                            @foreach ($cartoon->type_array as $type)
                                <li class="my-1 mr-2">
                                    <a href="/cartoon?type={{ $type }}"
                                        class="rounded-sm bg-[#FFBA47] px-2 py-1 text-xs text-white sm:text-sm">{{ $type }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="items-start hidden md:flex">
                        <p class="hidden text-xs text-[#000] sm:text-sm md:flex">简介：</p>
                        <p class="h-20 flex-1 overflow-hidden text-xs text-[#000] sm:text-sm">
                            {{ $cartoon->introduction }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex mx-0 my-5 sm:mx-5">
                <div class="flex-1 p-5 bg-white shadow-sm">
                    <div class="flex items-center">
                        <svg class="mr-2 h-5 w-5 fill-[#FFBA47]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M918.507 443.947H104.64c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16s-30.72-68.16-68.16-68.16z m-0.32 306.88H104.32c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16 0-37.547-30.614-68.16-68.16-68.16z m1.066-610.667H105.387c-37.547 0-68.16 30.72-68.16 68.16 0 37.547 30.72 68.16 68.16 68.16h813.866c37.547 0 68.16-30.72 68.16-68.16 0-37.547-30.72-68.16-68.16-68.16z"
                                p-id="7360"></path>
                        </svg>
                        <p class="text-gray-800 text-md sm:text-xl">目录</p>
                    </div>
                    <ul class="grid grid-cols-4 gap-4 mt-6">
                        {{-- 如果章节的顺序是正的 --}}
                        @php
                            $chapters = data_get($cartoon->data, 'chapters', []);
                            $chapters_count = count($chapters);
                        @endphp
                        @foreach ($chapters as $index => $chapter)
                            <li class="w-full">
                                <a href="/cartoon/{{ $cartoon->id }}/chapter/{{ $index + 1 }}">
                                    <button class="h-10 w-full rounded-sm border border-gray-200 bg-[#FBFAFA]">
                                        <p class="text-xs sm:text-sm">
                                            {{ $chapter['title'] ?? '第' . ($index + 1) . '话' }}
                                        </p>
                                    </button>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="flex mx-0 my-5 sm:mx-5">
                <div class="flex-1 p-5 bg-white shadow-sm">
                    <div class="flex items-center mb-5">

                        <svg class="mr-2 h-5 w-5 fill-[#FFBA47]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M768 332.8l-76.8 76.8c0 0 0-307.2-256-409.6 0 0-25.6 281.6-153.6 384s-384 409.6 128 640c0 0-256-281.6 76.8-486.4 0 0-25.6 102.4 102.4 204.8s0 281.6 0 281.6S1203.2 870.4 768 332.8z"
                                p-id="2021"></path>
                        </svg>
                        <p class="text-gray-800 text-md sm:text-xl">猜你喜欢</p>
                    </div>
                    <ul class="grid grid-cols-2 lg:grid-cols-6 md:grid-cols-4 sm:grid-cols-3 gap-x-3 gap-y-5">
                        @foreach ($guess as $cartoon)
                            <li class="">
                                <a href="/cartoon/{{ $cartoon->id }}" class="">
                                    <div class="relative">
                                        <img src="{{ $cartoon->cover }}" alt="" class="aspect-[3/4]" />
                                        @if ($cartoon->finished == 1)
                                            <div class="absolute  left-0 top-0 bg-[#2A638C]">
                                                <p class="px-2 py-1 text-xs text-white">完结</p>
                                            </div>
                                        @else
                                            <div class="absolute  left-0 top-0 bg-[#F44336]">
                                                <p class="px-2 py-1 text-xs text-white">连载</p>
                                            </div>
                                        @endif
                                        <div class="absolute bottom-0 left-0 right-0 flex justify-between p-2"
                                            style="background-image: linear-gradient(transparent,rgba(0,0,0,.5));">
                                            <p class=" text-xs text-[#FFF]">{{ $cartoon->author }}</p>
                                            <p class="text-xs text-gray-300">{{ $cartoon->last_chapter }}</p>
                                        </div>
                                    </div>
                                    <p class="mt-2 mb-1 text-sm text-gray-800">{{ $cartoon->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $cartoon->last_chapter }}</p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="flex flex-col items-center mt-12">
                <img src="/img/boylovetop.jpg" class="w-full lg:w-[960px]" />
            </div>
        </div>

    </div>

</x-guest-layout>
