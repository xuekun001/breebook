<x-guest-layout>
    <x-slot name="title">
        {{ $cartoon->name }}
    </x-slot>

    <div class="bg-[#F2F3F6]">
        <div class="bg-[#F2F3F6]">

            @include('cartoon.parts.nav')

            <div class="mx-auto mt-5 max-w-7xl" x-data="app()">
                <div class="flex flex-row p-3 mx-0 mb-3 bg-white shadow-sm sm:mx-5 sm:p-5">
                    <img src="{{ $cartoon->cover }}" class="w-1/3 mr-2 md:mr-5 md:w-52" />
                    <div class="flex flex-col justify-between flex-1">
                        <p class="text-xl">{{ $cartoon->name }}</p>
                        <div class="flex flex-col justify-around w-full md:flex-row md:h-auto h-1/4 md:justify-start">
                            <div class="flex items-center w-full md:w-1/2">
                                <p class="text-sm text-gray-500">作者:</p>
                                <p class="text-sm text-gray-800">{{ $cartoon->producer ?? '美娜讚 ,钢铁王' }}</p>
                            </div>
                            <div class="flex items-center w-full md:w-1/2">
                                <p class="text-sm text-gray-500">状态:</p>
                                <p class="text-sm text-gray-800">已完结</p>
                            </div>
                        </div>
                        <div class="flex flex-col justify-around md:flex-row md:h-auto h-1/4 md:justify-start">
                            <div class="flex w-full md:w-1/2">
                                <div class="flex items-center w-1/2">
                                    <p class="text-sm text-gray-500">分类:</p>
                                    <p class="text-sm text-gray-800">免费韩漫</p>
                                </div>
                                <div class="flex items-center w-1/2">
                                    <p class="text-sm text-gray-500">地区:</p>
                                    <p class="text-sm text-gray-800">韩国</p>
                                </div>
                            </div>
                            <div class="flex items-center w-full md:w-1/2">
                                <p class="text-sm text-gray-500">最后更新:</p>
                                <p class="text-sm text-gray-800">2022-10-08</p>
                            </div>
                        </div>
                        <p class="hidden h-20 overflow-hidden text-sm text-[#707070] md:block">
                            {{ $cartoon->introduction }}
                        </p>
                        <div class="flex">
                            <a href="/cartoon/{{ $cartoon->id }}/chapter/1"
                                class="mr-3 w-1/3 rounded-sm bg-[#FF5F00] py-2 text-center md:w-32">
                                <p class="text-sm text-white">从头看</p>
                            </a>
                            <a href="/cartoon/{{ $cartoon->id }}/chapter/{{ count(data_get($cartoon->data, 'chapters')) }}"
                                class="mr-3 w-1/3 rounded-sm bg-[#FF5F00] text-center py-2 md:w-32">
                                <p class="text-sm text-white">追着看</p>
                            </a>
                            <a href="{{ env('CPA_APP') }}" class="mr-3 w-1/3 rounded-sm bg-[#FF5F00] py-2 md:w-32">
                                <p class="text-sm text-white">APP阅读</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col p-3 mx-0 mb-3 bg-white shadow-sm sm:mx-5 sm:p-5">
                    <div class="flex justify-between my-2">
                        <p class="text-xl text-[#FF5F00]">漫画列表</p>
                        <button class="flex items-center">
                            <p class="px-6 py-1 text-gray-800 text-md">倒序</p>
                        </button>
                    </div>
                    <ul class="grid grid-cols-2 gap-2 mt-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                        {{-- 如果章节的顺序是正的 --}}
                        @php
                            $chapters = data_get($cartoon->data, 'chapters');
                            $chapters_count = count($chapters);
                        @endphp
                        @foreach ($chapters as $index_hua => $chapter)
                            <li class="w-full">
                                <a href="/cartoon/{{ $cartoon->id }}/chapter/{{ $index_hua + 1 }}"
                                    class="h-10 flex items-center m-1 px-1 w-full rounded-sm bg-[#EDEDED]">
                                    <p class="text-sm">
                                        {{ data_get($chapter, 'title', $loop->index . '话') }}
                                    </p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="flex flex-col p-3 mx-0 mb-3 bg-white shadow-sm sm:mx-5 sm:p-5">
                    <div class="flex justify-between my-2">
                        <p class="text-lg text-[#FF5F00]">剧情简介</p>
                    </div>
                    <p class="">{{ $cartoon->introduction }}</p>
                </div>
                <div class="flex flex-col p-3 mx-0 mb-3 bg-white shadow-sm sm:mx-5 sm:p-5">
                    <div class="mb-0">
                        <div class="flex justify-between mb-3">
                            <div class="flex items-center">
                                <p class="text-lg text-gray-800 md:text-xl">猜你喜欢</p>
                            </div>
                        </div>
                        <ul
                            class="grid grid-cols-3 gap-x-2 gap-y-5 sm:grid-cols-3 sm:gap-x-5 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($guess as $cartoon)
                                <li class="flex flex-col">
                                    <a href="/cartoon/{{ $cartoon->id }}" class="relative block">
                                        <img src="{{ $cartoon->cover }}" alt=""
                                            class="aspect-[3/4] rounded-md" />
                                    </a>
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="my-1 text-sm text-gray-800 sm:text-md">{{ $cartoon->name }}</a>
                                    <p class="hidden text-xs text-gray-500 sm:block">
                                        {{ $cartoon->producer ?? '美娜讚 ,钢铁王' }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <footer class="flex h-20 items-center justify-center bg-[#fff] shadow-md">
                <p class="text-sm">© 2022 mfhm.top Theme by</p>
                <a href="" class="ml-2 text-sm hover:text-[#FF6C12]">免费韩漫</a>
            </footer>

        </div>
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
