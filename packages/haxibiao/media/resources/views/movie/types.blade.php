@extends('layouts.movie')

@section('title', '影视分类')

@section('content')
    <div class="w-full mt-1">
        <div class="grid grid-cols-3 gap-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 md:gap-5">
            @foreach (movie_types() as $path => $name)
                <div class="w-full py-1 overflow-hidden text-center duration-500 ease-in group hover:scale-105">
                    <a href="{{ $path }}">
                        <img src="/images/movie/cover.png" alt="{{ $name }}"
                            class="h-[150px] sm:h-[255px] w-[225px] rounded-lg object-cover" />
                    </a>
                    <div class="text-[15px] font-bold text-black truncate group-hover:text-[#29b6f6] my-1">
                        <a href="{{ $path }}">{{ $name }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@stop
