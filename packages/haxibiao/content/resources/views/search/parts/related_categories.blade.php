<div class="relevant">
    <div class="plate-title">
        <span>相关专题</span>
        <a href="/search/categories{{ request('q') ? '?q=' . request('q') : '' }}" class="all right">查看全部<i
                class="iconfont icon-youbian"></i></a>
    </div>
    <div class="container-fluid list">
        <div class="row">
            @foreach ($data['categories'] as $category)
                <div class="w-full pl-3">
                    <div class="note-info note-sm">
                        <div class="avatar-category">
                            <img src="{{ $category->logo }}" alt="">
                        </div>
                        <div class="title">
                            <a href="/category/{{ $category->id }}" class="name">{{ $category->name }}</a>
                        </div>
                        <div class="info">收录了{{ $category->count_articles }}篇作品
                            · {{ $category->count_follows }}人关注</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
