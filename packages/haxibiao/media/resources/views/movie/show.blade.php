@extends('layouts.movie')

@section('title')
    《{{ $movie->name }}》-超清中文在线观看-{{ $movie->type }}
@endsection

@section('keywords')
    {{ $movie->name }}在线观看，{{ $movie->name }}超清中文字幕，{{ $movie->name }}手机观看
@endsection

@section('description')
    在线观看{{ $movie->name }}，超清中字在线播放手机观看，{{ $movie->name }}剧情：{{ $movie->introduction }}
@endsection

@push('meta')
    <meta property="og:type" content="video" />
    <meta property="og:title" content="{{ $movie->name }}" />
    <meta property="og:description" content="{{ $movie->introduction }}" />
    <meta property="og:image" content="{{ $movie->cover }}" />
    <meta property="og:url" content="/movie/{{ $movie->id }}" />
    <meta property="og:video:actor" content="{{ $movie->actors }}" />
    <meta property="og:video:director" content="{{ $movie->producer }}" />
    <meta property="og:video:release_date" content="{{ $movie->year }}" />
    <meta property="og:video:alias" content="{{ $movie->name }}" />
    <meta property="og:video:area" content="{{ $movie->region }}" />
    <meta property="og:video:score" content="{{ $movie->score }}" />
    <meta property="og:video:class" content="{{ $movie->type_name }}" />
    <meta property="og:video:otitle" content="{{ $movie->name }}" />
@endpush

@section('content')
    <div class="mx-auto max-w-screen-xl pt-[3px] md:px-4 xl:px-0 pb-36">

        {{-- 播放器 --}}
        @include('movie.parts.player')

        <div class="flex items-start px-2 mt-3 md:px-0">
            <div class=" w-full lg:w-[74%]">
                <div class="flex items-start">
                    <img src="{{ $movie->cover }}" alt="{{ $movie->name }}"
                        class="h-[180px] w-[134px] rounded-sm object-cover" />
                    <div class="pl-2 pr-1 overflow-hidden">
                        <p class="mb-1 text-xl font-medium text-black">
                            {{ $movie->name }}
                            <span class="text-xs text-slate-400">（{{ $movie->year }}）</span>
                        </p>
                        <div class="flex flex-col items-start mb-2 text-xs text-black md:items-center md:flex-row">
                            <div class="mb-1 md:mb-0">
                                <span class="mr-3">{{ $movie->custom_type }}</span>
                                <span class="mr-3">{{ $movie->type }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="mr-3">
                                    {{ $movie->finished ? '已完结' : '更新中' }}
                                    @if (!$movie->finished)
                                        <span>,{{ $movie->count_series }}集</span>
                                    @endif
                                </span>
                                <div class="flex items-center border-l border-l-[#c0c0c0] cursor-pointer">
                                    <img src="{{ pwa_asset('/images/movie/noavatar.png') }}" alt="迷影社"
                                        class="object-cover w-4 h-4 ml-3 rounded-full" />
                                    <span class="ml-1 text-[#fb7299]">迷影社</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-1 text-xs text-black truncate">
                            <span>导&nbsp;&nbsp;演：</span>
                            <span>{{ $movie->producer }}</span>
                        </div>
                        <div class="mb-1 text-xs text-black truncate">
                            <span>主&nbsp;&nbsp;演：</span>
                            <span>{{ $movie->actors }}</span>
                        </div>
                        <p class="mb-3 text-xs leading-5 text-black">{{ $movie->introduction }}</p>
                        <p class="text-xs text-slate-500">
                            {{ mt_rand(30, 120) }}.5万播放&nbsp;&nbsp;·&nbsp;&nbsp;{{ $movie->count_favorites }}人收藏&nbsp;&nbsp;·&nbsp;&nbsp;{{ $movie->count_comments }}评论
                        </p>
                    </div>
                </div>

                {{-- 相关推荐 --}}
                {{-- <livewire:related-movies :movie="$movie" /> --}}
                @include('movie.parts.related-movies')

                {{-- 评论 --}}
                {{-- <livewire:movie-comments :movie="$movie" /> --}}
                @include('movie.parts.comments')

            </div>
            <div class="hidden pl-5 lg:block lg:w-[26%]">
                <p class="text-lg text-black">近期热播榜单</p>
                <div class="grid grid-cols-1 gap-3 my-3">
                    @foreach ($more ?? [] as $movie)
                        @include('movie.parts.recommend_item')
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
