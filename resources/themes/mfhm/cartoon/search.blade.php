<x-guest-layout>

    <x-slot name="title">
        搜索漫画关键词《{{ get_kw() }}》的结果
    </x-slot>

    <div class="bg-[#F2F3F6]">
        <div class="bg-[#F2F3F6]">

            @include('cartoon.parts.nav')

            <div class="mx-auto mt-5 max-w-7xl" x-data="app()">
                <div class="p-3 mx-0 mb-3 bg-white shadow-sm sm:mx-5 sm:p-5">
                    <p class="mb-3 text-lg">搜索到与 “ <span class="text-[#FF5F00]">{{ get_kw() }}</span> ” 相关的韩漫结果</p>

                    @foreach ($data['results'] as $cartoon)
                        <div class="flex flex-row pb-4 mt-4 border-b">
                            <img src="{{ $cartoon->cover }}" class="w-1/3 mr-2 md:mr-5 md:w-52" />
                            <div class="flex flex-col justify-between flex-1">
                                <p class="text-xl">{{ $cartoon->name }}</p>
                                <div
                                    class="flex flex-col justify-around w-full md:flex-row md:h-auto h-1/4 md:justify-start">
                                    <div class="flex items-center w-full md:w-1/2">
                                        <p class="text-sm text-gray-500">作者:</p>
                                        <p class="text-sm text-gray-800">{{ $cartoon->producer }}</p>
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
                                    <a href="/cartoon/{{ $cartoon->id }}"
                                        class="mr-3 w-1/3 rounded-sm bg-[#FF5F00] py-2 text-center md:w-32">
                                        <p class="text-sm text-white">查看详情</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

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
