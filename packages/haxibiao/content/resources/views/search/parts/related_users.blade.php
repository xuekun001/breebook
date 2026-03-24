<div class="relevant">
    <div class="plate-title">
        <span>相关用户</span>
        <a href="/search/users{{ request('q') ? '?q=' . request('q') : '' }}" class="all right">查看全部<i
                class="iconfont icon-youbian"></i></a>
    </div>
    <div class="container-fluid list">
        <div class="flex flex-wrap row">
            @foreach ($data['users'] as $user)
                <div class="w-full col-sm-4 col-xs-12 md:w-1/3">
                    <div class="pl-3 user-info user-sm">
                        <div class="avatar">
                            <img src="{{ $user->avatar }}" alt="">
                        </div>
                        <div class="title">
                            <a href="/user/{{ $user->id }}" class="name">{{ $user->name }}</a>
                        </div>
                        <div class="info">写了{{ $user->count_words }}字 ·
                            {{ $user->count_likes }}喜欢</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
