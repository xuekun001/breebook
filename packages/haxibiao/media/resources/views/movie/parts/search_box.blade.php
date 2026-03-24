<div
    class="h-10 w-[32%] focus-within:w-[40%] md:w-[25%] md:focus-within:w-[27%] ease-in duration-500 rounded-md border border-[#11122620] shadow-md shadow-[#11122620] overflow-hidden">
    <form method="get" action="/movie/search" class="flex items-center h-full">
        <input placeholder="{{ $kw ?? '搜索你想看 de 视频' }}" name="query"
            class="w-full h-full px-2 py-0 m-0 text-sm text-black placeholder:text-[#999999] focus:outline-none" />
        <button type="submit" class="w-10 h-full">
            <svg class="w-7 h-7 fill-slate-600" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M469.333 192c153.174 0 277.334 124.16 277.334 277.333 0 68.054-24.534 130.411-65.216 178.688L846.336 818.24l-48.341 49.877L630.4 695.125a276.053 276.053 0 0 1-161.067 51.542C316.16 746.667 192 622.507 192 469.333S316.16 192 469.333 192z m0 64C351.51 256 256 351.51 256 469.333s95.51 213.334 213.333 213.334 213.334-95.51 213.334-213.334S587.157 256 469.333 256z">
                </path>
            </svg>
        </button>
    </form>
</div>