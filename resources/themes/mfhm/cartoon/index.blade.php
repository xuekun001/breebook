<x-guest-layout>
    <x-slot name="title">
        免费韩漫
    </x-slot>

    <div class="bg-[#F2F3F6]">

        @include('cartoon.parts.nav')

        <div class="bg-[#F2F3F6]" x-data="app()">
            <div class="mx-auto max-w-7xl sm:px-5">
                <div class="p-3 mt-3 mb-3 bg-white md:p-5">
                    <div class="mb-0">
                        <div class="flex justify-between mb-3">
                            <div class="flex items-center">
                                <p class="text-lg text-gray-800 md:text-xl">强烈推荐(＇∀＇)</p>
                            </div>
                        </div>
                        <ul
                            class="grid grid-cols-3 gap-x-2 gap-y-5 sm:grid-cols-3 sm:gap-x-5 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($data['recommend'] as $cartoon)
                                <li class="flex flex-col">
                                    <a href="/cartoon/{{ $cartoon->id }}" class="relative block">
                                        <img src="{{ $cartoon->cover }}" alt=""
                                            class="aspect-[3/4] rounded-md" />
                                    </a>
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="my-1 text-sm text-gray-800 sm:text-md">{{ $cartoon->name }}</a>
                                    <p class="hidden text-xs text-gray-500 sm:block">美娜讚 ,钢铁王</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="p-3 mb-3 bg-white md:p-5">
                    <div class="mb-0">
                        <div class="flex justify-between mb-3">
                            <div class="flex items-center">
                                <p class="text-lg text-gray-800 md:text-xl">连载更新( ﾟ∀ﾟ)o彡ﾟo彡ﾟ</p>
                            </div>
                            <button class="flex items-center">
                                <p class="mr-3 text-sm text-gray-800"> 今日更新 <span class="text-red-500">11</span> 话</p>
                            </button>
                        </div>
                        <ul
                            class="grid grid-cols-3 gap-x-2 gap-y-5 sm:grid-cols-3 sm:gap-x-5 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($data['continue'] as $cartoon)
                                <li class="flex flex-col">
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="relative block overflow-hidden rounded-md">
                                        <img src="{{ $cartoon->cover }}" alt="" class="aspect-[3/4]" />
                                        <div class="absolute bottom-0 left-0 right-0 flex p-1"
                                            style="background-image: linear-gradient(transparent,rgba(0,0,0,.5));">
                                            <p class="w-10 text-xs text-[#FFF]">更新至</p>
                                            <p class="text-xs text-[#FFFF01]">第10话</p>
                                        </div>
                                    </a>
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="my-1 text-sm text-gray-800 sm:text-md">{{ $cartoon->name }}</a>
                                    <p class="hidden text-xs text-gray-500 sm:block">美娜讚 ,钢铁王</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="p-3 mt-3 mb-3 bg-white md:p-5">
                    <div class="mb-0">
                        <div class="flex justify-between mb-3">
                            <div class="flex items-center">
                                <p class="text-lg text-gray-800 md:text-xl">最新上传A漫</p>
                            </div>
                        </div>
                        <ul
                            class="grid grid-cols-3 gap-x-2 gap-y-5 sm:grid-cols-3 sm:gap-x-5 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($data['update'] as $cartoon)
                                <li class="flex flex-col">
                                    <a href="/cartoon/{{ $cartoon->id }}" class="relative block">
                                        <img src="{{ $cartoon->cover }}" alt=""
                                            class="aspect-[3/4] rounded-md" />
                                    </a>
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="my-1 text-sm text-gray-800 sm:text-md">{{ $cartoon->name }}</a>
                                    <p class="hidden text-xs text-gray-500 sm:block">美娜讚 ,钢铁王</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>
        </div>
        <footer class="flex h-20 items-center justify-center bg-[#fff] shadow-md">
            <p class="text-sm">© 2022 mfhm.top Theme by</p>
            <a href="" class="ml-2 text-sm hover:text-[#FF6C12]">免费韩漫</a>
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
