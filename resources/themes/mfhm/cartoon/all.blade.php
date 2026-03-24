@php
    $status_text = '最近更新';
    if (request('status') == 2) {
        $status_text = '连载中';
    }
    if (request('status') == 3) {
        $status_text = '已完结';
    }
@endphp

<x-guest-layout>

    <x-slot name="title">
        {{ $status_text }}
    </x-slot>

    <div class="bg-[#F2F3F6]">

        @include('cartoon.parts.nav')

        <div class="bg-[#F2F3F6]" x-data="app()">
            <div class="mx-auto max-w-7xl sm:px-5">
                <div class="p-3 mt-3 mb-3 bg-white md:p-5">
                    <div class="mb-0">
                        <div class="flex justify-between mb-3">
                            <div class="flex items-center">
                                <p class="text-lg text-gray-800 md:text-xl">{{ $status_text }}的韩漫(＇∀＇)</p>
                                <!-- <p class="text-lg text-gray-800 md:text-xl">今日更新了 <span class="text-[#FF6C12]"> 11 </span>  部免费韩漫(＇∀＇)</p> -->
                                <!-- <p class="text-lg text-gray-800 md:text-xl">连载中的韩漫(＇∀＇)</p> -->
                            </div>
                        </div>
                        <ul
                            class="grid grid-cols-3 gap-x-2 gap-y-5 sm:grid-cols-3 sm:gap-x-5 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($data['all'] as $cartoon)
                                <li class="flex flex-col">
                                    <a href="/cartoon/{{ $cartoon->id }}" class="relative block">
                                        <img src="{{ $cartoon->cover }}" alt=""
                                            class="aspect-[3/4] rounded-md" />
                                    </a>
                                    <a href=""
                                        class="my-1 text-sm text-gray-800 sm:text-md">{{ $cartoon->name }}</a>
                                    <p class="hidden text-xs text-gray-500 sm:block">美娜讚 ,钢铁王</p>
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
        <footer class="flex h-20 items-center justify-center bg-[#fff] shadow-md">
            <p class="text-sm">© 202 mfhm.top Theme by</p>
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
