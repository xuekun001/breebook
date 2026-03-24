<div class="my-7">
    <div class="flex items-center">
        <p class="mr-2 text-lg text-black">全部评论（1234）</p>
        <div class="h-[1px] flex-1 bg-slate-200"></div>
    </div>
    <div class="mt-4">
        <div class="flex items-start">
            <img src="{{ pwa_asset('/images/movie/noavatar.png') }}" alt="头像"
                class="h-12 w-12 rounded-full object-cover cursor-pointer mr-3" />
            @include('movie.parts.comment.input')
        </div>
        <div class="mt-7">
            {{-- @include('movie.parts.comment.item') --}}
        </div>
    </div>
</div>
