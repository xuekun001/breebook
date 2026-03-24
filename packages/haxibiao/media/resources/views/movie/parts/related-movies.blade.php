<div class="mt-7">
    @if (count($recommend) > 0)
        <div class="flex items-center justify-between">
            <p class="text-lg text-black">相关视频推荐</p>
        </div>
    @endif
    <div class="flex flex-row flex-wrap my-3 -mr-3 sm:space-x-3 sm:mr-0">
        @foreach ($recommend ?? [] as $movie)
            <div
                class="cursor-pointer group w-[30%] sm:w-[15%] md:w-[15.25%] xl:w-[15.58%] mb-3 sm:mb-0 mr-3 sm:mr-0 ease-in-out duration-500 hover:-translate-y-[8px]">
                <a href="/movie/{{ $movie->id }}"
                    class="block w-full h-[153px] sm:h-[142px] md:h-[167px] xl:h-[204px] rounded overflow-hidden relative">
                    @if ($movie->cover)
                        <img src="{{ $movie->cover }}" alt="{{ $movie->name }}" class="object-cover w-full h-full" />
                    @else
                        <div class="w-full h-full bg-[#f8f9fd] flex items-center justify-center">
                            <svg class="w-20 h-20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path
                                    d="M20,4a1,1,0,0,0,.71-1.7,1,1,0,0,0-1.42,0,1,1,0,0,0-.21.32A.84.84,0,0,0,19,3a1,1,0,0,0,1,1Zm0,9a1,1,0,0,0-1,1v.39l-1.48-1.48a2.77,2.77,0,0,0-3.93,0l-.7.7-2.48-2.49a2.86,2.86,0,0,0-3.93,0L5,12.6V7A1,1,0,0,1,6,6H16a1,1,0,0,0,0-2H6A3,3,0,0,0,3,7V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V14A1,1,0,0,0,20,13ZM6,20a1,1,0,0,1-1-1V15.43l2.9-2.9a.79.79,0,0,1,1.09,0l3.17,3.17,0,0L16.45,20Zm13-1a1,1,0,0,1-.18.53L14.31,15l.7-.7a.78.78,0,0,1,1.1,0L19,17.22ZM20,5a1,1,0,0,0-1,1v4a1,1,0,0,0,2,0V6A1,1,0,0,0,20,5Z"
                                    fill="#f1f2f3">
                                </path>
                            </svg>
                        </div>
                    @endif
                    <div
                        class="absolute bottom-0 right-0 w-full bg-gradient-to-b from-transparent to-[#00000080] px-2 pt-2 pb-1 flex justify-end">
                        <span class="text-xs font-medium text-white">
                            @if ($movie->finished)
                                <span>已完结</span>
                            @else
                                <span>更新至{{ $movie->count_series }}集</span>
                            @endif
                        </span>
                    </div>
                </a>
                <div class="mt-2">
                    <a href="/movie/{{ $movie->id }}"
                        class="block text-sm text-black truncate group-hover:text-[#29b6f6]">{{ $movie->name }}</a>
                    <p class="mt-1 text-xs truncate text-slate-500">{{ $movie->actors }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
