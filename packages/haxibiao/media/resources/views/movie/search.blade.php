@extends('layouts.movie')
@section('title', '搜索')

@section('content')
    <div class="mx-auto max-w-screen-xl pt-[3px] px-2 md:px-4 xl:px-0 pb-36 flex items-start mt-5">
        <div class="w-full lg:w-[74%] mb-7">
            @foreach ($result as $movie)
                <div class="flex items-start mb-5">
                    <div class="h-[214px] w-[154px] rounded-lg duration-500 ease-in hover:scale-105 overflow-hidden">
                        <a href="/movie/{{ $movie->id }}" class="flex-1">
                            <img src="{{ $movie->cover }}" alt="{{ $movie->name }}" class="object-cover w-full h-full" />
                        </a>
                    </div>
                    <div class="flex-1 ml-2 overflow-hidden">
                        <div class="pb-2">
                            <a href="/movie/{{ $movie->id }}" class="text-lg font-medium text-black hover:text-[#29b6f6]">
                                <span>{{ $movie->name }}</span>
                                <span class="text-xs text-slate-400">（2020）电影</span>
                            </a>
                            <div class="mt-2 text-sm truncate text-slate-700">
                                <span class="text-slate-400">导&nbsp;&nbsp;演：</span>
                                <span>{{ $movie->producer }}</span>
                            </div>
                            <div class="mt-2 text-sm truncate text-slate-700">
                                <span class="text-slate-400">主&nbsp;&nbsp;演：</span>
                                <span>{{ $movie->actors }}</span>
                            </div>
                            <div class="mt-2 overflow-hidden text-sm text-slate-700 h-14 text-ellipsis">
                                <span class="text-slate-400">简&nbsp;&nbsp;介：</span>
                                <span>{{ $movie->introduction }}</span>
                            </div>
                        </div>
                        <ul class="flex items-center mt-4 gap-x-3">
                            <li class="flex items-center justify-center w-8 h-8 rounded bg-slate-200">
                                <a href="/movie/{{ $movie->id }}">1</a>
                            </li>
                            <li class="flex items-center justify-center w-8 h-8 rounded bg-slate-200">
                                <a href="/movie/{{ $movie->id }}">...</a>
                            </li>
                        </ul>
                    </div>
                </div>
            @endforeach
            <div class="mt-4 overflow-hidden">
                {{ $result->links() }}
            </div>
        </div>
        <div class="hidden pl-3 lg:block lg:w-[26%]">
            @include('movie.parts.hot_search')
        </div>
    </div>
@stop
