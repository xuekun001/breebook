<div class="relevant">
    <div class="plate-title">
        <span>相关电影</span>
        <a href="/search/movies{{ request('q') ? '?q=' . request('q') : '' }}" class="all right">查看全部<i
                class="iconfont icon-youbian"></i></a>
    </div>
    <div class="container-fluid list">
        <div class="">
            @foreach ($data['movies'] as $movie)
                <div class="pl-3 note-list">
                    <div class="note-info">
                        <a href="/movie/{{ $movie->id }}" class="avatar-category">
                            <img src="{{ $movie->cover }}" alt="">
                        </a>
                        <div class="title">
                            <a href="/movie/{{ $movie->id }}" class="name">{{ $movie->name }}</a>
                        </div>
                        <div class="info">
                            主演:@if ($movie->actors)
                                {{ $movie->actors }}
                            @else
                                未知
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
