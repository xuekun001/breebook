{{-- 1.所有章节 $chatpers ，当前章节index: $chapter, 当前章节对象： $current_chapter --}}
{{-- 2.漫画图片 $chapter_pics --}}
{{-- 3.上下页的URL $chapter_prev_url $chapter_next_url --}}
@php
    $chapters = data_get($cartoon->data, 'chapters');
    $current_chapter = data_get($chapters, $chapter - 1);
    $chapter_pics = data_get($current_chapter, 'images');
    
    $chapter_prev = $chapter - 1;
    $chapter_prev = $chapter_prev ?? 1;
    $chapter_prev_url = '/cartoon/' . $cartoon->id . '/chapter/' . $chapter_prev;
    $chapter_next = $chapter + 1;
    if ($chapter_next > count($chapters)) {
        $chapter_next_url = '/cartoon/' . $cartoon->id;
    } else {
        $chapter_next_url = '/cartoon/' . $cartoon->id . '/chapter/' . $chapter_next;
    }
@endphp

<x-guest-layout>
    <x-slot name="title">
        {{ $cartoon->name }} - 第 {{ $chapter ?? 1 }} 话
    </x-slot>

    <div class="bg-[#FFFFFF]">

        @include('cartoon.parts.nav')

        <div class="fixed top-12 left-0 right-0 z-10 bg-[#FEBF99] shadow-md mt-2 transition"
            :class="{ 'translate-y-0': showHeader, '-translate-y-full': !showHeader }">
            <div class="flex justify-center w-full p-3 text-sm">
                <a href="/cartoon/{{ $cartoon->id }}">
                    <svg class="mr-3 h-7 w-7 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M901.12 570.0608H187.7504V453.9392H901.12a29.0304 29.0304 0 0 1 29.0304 29.0304v58.0608a29.0304 29.0304 0 0 1-29.0304 29.0304z"
                            p-id="5583"></path>
                        <path
                            d="M419.3792 807.8848L123.4944 512l295.8848-295.8848a29.0304 29.0304 0 0 1 40.96 0l40.96 40.96a28.928 28.928 0 0 1 0 40.96L287.6928 512l213.76 213.8112a28.928 28.928 0 0 1 0 40.96l-40.96 40.96a28.928 28.928 0 0 1-41.1136 0.1536z"
                            p-id="5584"></path>
                    </svg>
                </a>
                <div class="flex items-end ">
                    <a href="/cartoon/{{ $cartoon->id }}" class="text-[#222] text-2xl mr-4"> {{ $cartoon->name }}</a>
                    <a href="" class="text-[#333] text-lg">
                        {{ $chapters[$chapter - 1]['title'] }}
                    </a>
                </div>
            </div>
        </div>

        {{-- 左侧菜单目录 --}}
        <div class="fixed top-36 left-0 z-10 bg-[#FEBF99] shadow-md transition"
            :class="{ 'translate-x-0': showHeader, '-translate-x-full': !showHeader }">
            <div x-on:click="open = true" class="flex items-center w-full p-3 text-sm">
                <svg class=" h-6 w-6 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M918.507 443.947H104.64c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16s-30.72-68.16-68.16-68.16z m-0.32 306.88H104.32c-37.547 0-68.16 30.72-68.16 68.16 0 37.546 30.72 68.16 68.16 68.16h813.867c37.546 0 68.16-30.72 68.16-68.16 0-37.547-30.614-68.16-68.16-68.16z m1.066-610.667H105.387c-37.547 0-68.16 30.72-68.16 68.16 0 37.547 30.72 68.16 68.16 68.16h813.866c37.547 0 68.16-30.72 68.16-68.16 0-37.547-30.72-68.16-68.16-68.16z"
                        p-id="7360"></path>
                </svg>

                <div class="items-end hidden md:flex">
                    <a href="/cartoon/{{ $cartoon->id }}" class="text-[#222] text-xl mr-4 ml-3">目录</a>
                </div>
            </div>
            <a href="{{ $chapter_prev_url }}" class="flex w-full p-2 text-sm">
                <svg class=" h-6 w-6 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M901.12 570.0608H187.7504V453.9392H901.12a29.0304 29.0304 0 0 1 29.0304 29.0304v58.0608a29.0304 29.0304 0 0 1-29.0304 29.0304z"
                        p-id="5583"></path>
                    <path
                        d="M419.3792 807.8848L123.4944 512l295.8848-295.8848a29.0304 29.0304 0 0 1 40.96 0l40.96 40.96a28.928 28.928 0 0 1 0 40.96L287.6928 512l213.76 213.8112a28.928 28.928 0 0 1 0 40.96l-40.96 40.96a28.928 28.928 0 0 1-41.1136 0.1536z"
                        p-id="5584"></path>
                </svg>
                <div class="items-end hidden ml-3 md:flex">
                    <p class="text-[#222] text-xl mr-4">上一章</p>
                </div>
            </a>
            <a href="{{ $chapter_next_url }}" class="flex w-full p-2 text-sm">
                <svg class=" h-6 w-6 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M909.966 546.631c0.086-0.116 0.165-0.235 0.25-0.351 0.47-0.649 0.931-1.304 1.374-1.972 0.141-0.212 0.273-0.429 0.41-0.641 0.375-0.582 0.747-1.167 1.102-1.763 0.156-0.261 0.302-0.527 0.453-0.79 0.322-0.561 0.642-1.124 0.948-1.697 0.148-0.278 0.288-0.561 0.431-0.841 0.292-0.571 0.579-1.142 0.852-1.723 0.128-0.274 0.248-0.548 0.371-0.823 0.27-0.6 0.536-1.201 0.787-1.809 0.104-0.254 0.202-0.51 0.301-0.764 0.25-0.635 0.495-1.273 0.725-1.919 0.083-0.233 0.159-0.469 0.237-0.704 0.227-0.668 0.447-1.338 0.651-2.017 0.065-0.221 0.125-0.441 0.187-0.661 0.197-0.69 0.39-1.382 0.563-2.082 0.054-0.224 0.102-0.448 0.156-0.672 0.163-0.693 0.319-1.387 0.457-2.089 0.050-0.254 0.091-0.509 0.136-0.763 0.122-0.669 0.241-1.34 0.341-2.017 0.047-0.322 0.081-0.647 0.123-0.97 0.079-0.61 0.16-1.218 0.22-1.834 0.046-0.467 0.071-0.934 0.106-1.401 0.035-0.479 0.080-0.955 0.103-1.438 0.094-1.924 0.094-3.852 0-5.777-0.024-0.482-0.069-0.959-0.103-1.439-0.035-0.467-0.060-0.934-0.106-1.401-0.059-0.616-0.141-1.225-0.22-1.835-0.042-0.323-0.076-0.647-0.123-0.969-0.099-0.677-0.219-1.349-0.341-2.019-0.046-0.254-0.086-0.509-0.136-0.762-0.138-0.702-0.295-1.397-0.457-2.091-0.052-0.224-0.099-0.448-0.155-0.671-0.173-0.701-0.364-1.394-0.563-2.085-0.063-0.22-0.122-0.44-0.187-0.66-0.204-0.678-0.424-1.35-0.651-2.018-0.080-0.234-0.155-0.47-0.237-0.704-0.229-0.646-0.474-1.284-0.725-1.919-0.1-0.255-0.196-0.51-0.301-0.763-0.251-0.61-0.517-1.213-0.788-1.812-0.124-0.273-0.243-0.548-0.37-0.821-0.273-0.581-0.561-1.154-0.853-1.725-0.143-0.279-0.281-0.561-0.43-0.839-0.305-0.573-0.624-1.137-0.948-1.698-0.151-0.263-0.298-0.528-0.453-0.789-0.355-0.597-0.727-1.181-1.102-1.763-0.138-0.213-0.27-0.429-0.41-0.641-0.443-0.668-0.904-1.323-1.374-1.972-0.085-0.117-0.165-0.235-0.25-0.351-1.858-2.524-3.915-4.892-6.147-7.085l-233.526-233.524c-22.841-22.841-59.845-22.841-82.688 0s-22.841 59.845 0 82.688l134.081 134.081h-560.533c-32.32 0-58.476 26.182-58.475 58.475s26.154 58.475 58.475 58.475h560.533l-134.081 134.079c-22.841 22.841-22.841 59.845 0 82.688 11.421 11.421 26.381 17.131 41.344 17.131s29.922-5.711 41.344-17.131l233.527-233.527c2.232-2.192 4.287-4.56 6.145-7.084z"
                        p-id="9237"></path>
                </svg>
                <div class="items-end hidden md:flex ">
                    <p class="text-[#222] text-xl mr-4 ml-3">下一章</p>
                </div>
            </a>

        </div>

        {{-- 目录弹窗 --}}
        <div x-show="open" x-show="open" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 " x-transition:enter-end="opacity-100 "
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 "
            x-transition:leave-end="opacity-0"
            class="fixed top-0 bottom-0 right-0 left-0 z-50 bg-[#DDDDDDDD] pt-10 shadow-lg">
            <div class="mx-auto flex flex-col max-h-full w-full bg-white p-5 md:w-[768px]">
                <div class="flex justify-between border-b border-[#]">
                    <p class="mb-3 text-xl">目录</p>
                    <svg x-on:click="open = false" class="w-6 h-6 mx-2 fill-red-500" viewBox="0 0 1024 1024"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M886.784 746.496q29.696 30.72 43.52 56.32t-4.608 58.368q-4.096 6.144-11.264 14.848t-14.848 16.896-15.36 14.848-12.8 9.728q-25.6 15.36-60.416 8.192t-62.464-34.816l-43.008-43.008-57.344-57.344-67.584-67.584-73.728-73.728-131.072 131.072q-60.416 60.416-98.304 99.328-38.912 38.912-77.312 48.128t-68.096-17.408l-7.168-7.168-11.264-11.264-11.264-11.264q-6.144-6.144-7.168-8.192-11.264-14.336-13.312-29.184t2.56-29.184 13.824-27.648 20.48-24.576q9.216-8.192 32.768-30.72l55.296-57.344q33.792-32.768 75.264-73.728t86.528-86.016q-49.152-49.152-93.696-93.184t-79.872-78.848-57.856-56.832-27.648-27.136q-26.624-26.624-27.136-52.736t17.92-52.736q8.192-10.24 23.552-24.064t21.504-17.92q30.72-20.48 55.296-17.92t49.152 28.16l31.744 31.744q23.552 23.552 58.368 57.344t78.336 76.288 90.624 88.576q38.912-38.912 76.288-75.776t69.632-69.12 58.368-57.856 43.52-43.008q24.576-23.552 53.248-31.232t55.296 12.8q1.024 1.024 6.656 5.12t11.264 9.216 10.752 9.728 7.168 5.632q27.648 26.624 27.136 57.856t-27.136 57.856q-18.432 18.432-45.568 46.08t-60.416 60.416-70.144 69.632l-77.824 77.824q37.888 36.864 74.24 72.192t67.584 66.048 56.32 56.32 41.472 41.984z"
                            p-id="2574"></path>
                    </svg>
                </div>
                <ul class="grid flex-1 grid-cols-3 gap-4 px-5 mt-6 overflow-y-scroll">
                    @foreach ($chapters as $chapter_item)
                        @php
                            $chapter_index = data_get($chapter_item, 'index', 1);
                            $chapter_title = data_get($chapter_item, 'title', '第' . $chapter_index . '话');
                        @endphp
                        <li class="w-full">
                            <a href="/cartoon/{{ $cartoon->id }}/chapter/{{ $chapter_index }}">
                                <button class="h-10 w-full rounded-md border border-gray-200 bg-[#FFF]">
                                    <p class="text-sm text-gray-800 hover:text-[#FEBA47]">
                                        {{ $chapter_title }}</p>
                                </button>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>


        <div class="flex items-center justify-between mx-auto max-w-7xl">
            <div x-on:click="showHeader = !showHeader" class="mx-auto flex w-[200%] flex-col items-center lg:w-1/2">

                {{-- 漫画图片 --}}
                @foreach ($chapter_pics as $pic_path)
                    <img src="{{ cdnimg(cdn_path($pic_path)) }}" class="w-full" />
                @endforeach

                <a href="{{ $chapter_next_url }}"
                    class="block my-20 mr-3 w-1/3 rounded-sm bg-[#32AAFE] px-8 py-3 focus:outline-none">
                    <p class="text-sm text-white">下一话</p>
                </a>
            </div>
        </div>

        <footer class="mt-12 bg-[#EFEFEF]">
            {{-- APP 火箭 TOP --}}
            @include('cartoon.parts.right_rocket')
            @include('cartoon.parts.copyright')
        </footer>
    </div>

</x-guest-layout>
