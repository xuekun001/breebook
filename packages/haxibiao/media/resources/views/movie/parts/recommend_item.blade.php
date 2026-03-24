<div class="flex flex-col md:flex-row md:h-[80px] w-full items-start overflow-hidden">
    <a href="/movie/{{ $movie->id }}"
        class="h-[105px] md:h-full w-full md:w-[196px] duration-500 ease-in rounded-sm hover:scale-105 overflow-hidden">
        <img src="{{ $movie->cover }}" alt="{{ $movie->name }}" class="object-cover w-full h-full" />
    </a>
    <div class="flex flex-col justify-between w-full h-full px-1 mt-2 overflow-hidden md:mt-0">
        <a href="/movie/{{ $movie->id }}"
            class="text-sm md:text-base text-black hover:text-[#29b6f6]">{{ $movie->name }}</a>
        <span class="mt-1 text-xs truncate text-slate-500 md:mt-0">{{ $movie->actors }}</span>
    </div>
</div>
