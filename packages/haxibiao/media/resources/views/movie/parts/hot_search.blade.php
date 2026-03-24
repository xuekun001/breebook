<p class="text-lg text-black">热门搜索</p>
<div class="grid grid-cols-1 gap-3 my-3">
    @foreach ($hot as $movie)
        @include('movie.parts.recommend_item')
    @endforeach
</div>
