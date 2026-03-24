@extends('layouts.movie')

@section('title'){{ $cate }} @stop
@section('keywords') {{ cms_seo_keywords() }} @stop
@section('description') {{ cms_seo_description() }} @stop

@section('content')
    <div class="mx-auto max-w-screen-xl pt-[3px] px-2 md:px-4 xl:px-0 pb-36">
        <div class="w-full px-3 mt-4 overflow-hidden bg-gray-100 rounded">
            <ul class="text-[13px] text-slate-700 flex items-center flex-wrap my-3 md:hidden">
                <li class="mr-5 mb-2 py-[2px] px-3 bg-slate-500 text-white rounded-l-full rounded-br-full">
                    <span>分类</span>
                </li>
                <li class="mr-5 mb-2 py-[2px] px-2 bg-red-50 text-red-400 font-bold rounded-full">
                    <a href="#">
                        <span>电视剧</span>
                    </a>
                </li>
                <li class="mr-5 mb-2 py-[2px] px-2">
                    <a href="#">
                        <span>电影</span>
                    </a>
                </li>
                <li class="mr-5 mb-2 py-[2px] px-2">
                    <a href="#">
                        <span>综艺</span>
                    </a>
                </li>
                <li class="mr-5 mb-2 py-[2px] px-2">
                    <a href="#">
                        <span>动漫</span>
                    </a>
                </li>
            </ul>
            <ul class="text-[13px] text-slate-700 flex items-center flex-wrap my-3">
                <li class="mr-5 mb-2 py-[2px] px-3 bg-slate-500 text-white rounded-l-full rounded-br-full">
                    <span>地区</span>
                </li>
                <li
                    class="mr-5 mb-2 py-[2px] px-2 {{ request('region') == '' ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                    <a href="{{ url()->current() }}">
                        <span>全部</span>
                    </a>
                </li>
                @foreach (movie_regions() as $region)
                    <li
                        class="mr-5 mb-2 py-[2px] px-2 {{ request('region') == $region ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                        <a href="{{ url()->current() . '?region=' . $region }}">
                            <span>{{ $region }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <ul class="text-[13px] text-slate-700 flex items-center flex-wrap my-3">
                <li class="mr-5 mb-2 py-[2px] px-3 bg-slate-500 text-white rounded-l-full rounded-br-full">
                    <span>年份</span>
                </li>
                <li
                    class="mr-5 mb-2 py-[2px] px-2 {{ request('year') == '' ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                    <a href="{{ url()->current() }}">
                        <span>全部</span>
                    </a>
                </li>
                @foreach (movie_years() as $year)
                    <li
                        class="mr-5 mb-2 py-[2px] px-2 {{ request('year') == $year ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                        <a href="{{ url()->current() . '?year=' . $year }}">
                            <span>{{ $year }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <ul class="text-[13px] text-slate-700 flex items-center flex-wrap my-3">
                <li class="mr-5 mb-2 py-[2px] px-3 bg-slate-500 text-white rounded-l-full rounded-br-full">
                    <span>排序</span>
                </li>
                <li
                    class="mr-5 mb-2 py-[2px] px-2 {{ request('order') == '' ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                    <a href="{{ url()->current() }}">
                        <span>最新</span>
                    </a>
                </li>
                <li
                    class="mr-5 mb-2 py-[2px] px-2 {{ request('order') == 'hot' ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                    <a href="{{ url()->current() . '?order=hot' }}">
                        <span>最热</span>
                    </a>
                </li>
                <li
                    class="mr-5 mb-2 py-[2px] px-2 {{ request('order') == 'score' ? 'bg-red-50 text-red-400 font-bold rounded-full' : '' }}">
                    <a href="{{ url()->current() . '?order=score' }}">
                        <span>评分</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="w-full my-7">
            <div class="grid grid-cols-3 gap-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 md:gap-5">
                @foreach ($movies as $movie)
                    @include('movie.parts.movie_item')
                @endforeach
            </div>
            <div class="mt-4 overflow-hidden">
                {{ $movies->links() }}
            </div>
        </div>
    </div>
@stop
