@extends('layouts.movie')
@section('title', '影厅')

@section('content')
    <div class="mx-auto max-w-screen-xl pt-[3px] md:px-4 xl:px-0 pb-36">

        {{-- 轮播图 --}}
        {{-- @include('movie.parts.slides') --}}

        <div class="w-full px-2 md:px-0 my-7">
            @foreach ($categoryMovies as $cate => $data)
                <div class="py-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xl text-black">热门{{ $cate }}</p>
                        <a href="/dianshiju?region={{ $cate }}" class="flex items-center">
                            <span class="text-sm text-slate-500 mr-[2px]">更多</span>
                            <svg class="h-[14px] w-[14px] fill-slate-500" viewBox="0 0 1024 1024"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M761.055557 532.128047c0.512619-0.992555 1.343475-1.823411 1.792447-2.848649 8.800538-18.304636 5.919204-40.703346-9.664077-55.424808L399.935923 139.743798c-19.264507-18.208305-49.631179-17.344765-67.872168 1.888778-18.208305 19.264507-17.375729 49.631179 1.888778 67.872168l316.960409 299.839269L335.199677 813.631716c-19.071845 18.399247-19.648112 48.767639-1.247144 67.872168 9.407768 9.791372 21.984142 14.688778 34.560516 14.688778 12.000108 0 24.000215-4.479398 33.311652-13.439914l350.048434-337.375729c0.672598-0.672598 0.927187-1.599785 1.599785-2.303346 0.512619-0.479935 1.056202-0.832576 1.567101-1.343475C757.759656 538.879828 759.199462 535.391265 761.055557 532.128047z">
                                </path>
                            </svg>
                        </a>
                    </div>
                    <div class="mt-2">
                        <div class="grid grid-cols-3 gap-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 md:gap-5">
                            @foreach ($data[0] ?? [] as $movie)
                                @include('movie.parts.movie_item')
                            @endforeach
                        </div>
                        <ul class="hidden grid-cols-4 gap-3 py-3 mt-2 md:grid lg:grid-cols-5 xl:grid-cols-6">
                            @foreach ($data[1] ?? [] as $index => $movie)
                                @if ($index == 0 || $index == 1 || $index == 2)
                                    @if ($index == 0)
                                        <li class="text-sm text-black hover:text-[#29b6f6]">
                                            <a href="/movie/{{ $movie->id }}" class="flex items-center">
                                                <div class="rounded bg-[#ff7701] w-7 h-6 text-center leading-6">
                                                    <span class="font-semibold text-white">{{ $index + 1 }}</span>
                                                </div>
                                                <p class="ml-1 truncate">{{ $movie->name }}</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if ($index == 1)
                                        <li class="text-sm text-black hover:text-[#29b6f6]">
                                            <a href="/movie/{{ $movie->id }}" class="flex items-center">
                                                <div class="rounded bg-[#ff4a4a] w-7 h-6 text-center leading-6">
                                                    <span class="font-semibold text-white">{{ $index + 1 }}</span>
                                                </div>
                                                <p class="ml-1 truncate">{{ $movie->name }}</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if ($index == 2)
                                        <li class="text-sm text-black hover:text-[#29b6f6]">
                                            <a href="/movie/{{ $movie->id }}" class="flex items-center">
                                                <div class="rounded bg-[#ff7701] w-7 h-6 text-center leading-6">
                                                    <span class="font-semibold text-white">{{ $index + 1 }}</span>
                                                </div>
                                                <p class="ml-1 truncate">{{ $movie->name }}</p>
                                            </a>
                                        </li>
                                    @endif
                                @else
                                    <li class="text-sm text-black hover:text-[#29b6f6]">
                                        <a href="/movie/{{ $movie->id }}" class="flex items-center">
                                            <div class="rounded bg-[#eee] w-7 h-6 text-center leading-6">
                                                <span class="font-semibold text-black">{{ $index + 1 }}</span>
                                            </div>
                                            <p class="ml-1 truncate">{{ $movie->name }}</p>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@stop
