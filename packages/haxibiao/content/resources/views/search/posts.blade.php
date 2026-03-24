@extends('layouts.app')

@section('title') 搜索视频 {{ get_kw() }} @endsection

@section('content')
    <div id="search-content" class="articles">
        <section class="clearfix left-aside">
            @include('search.aside')
            <div class="main">
                <div class="search-content">
                    <div class="plate-title">
                        <span>综合排序</span>
                        <a href="javascript:;" class="right">{{ $data['posts']->total() }} 个结果</a>
                    </div>
                    <div class="note-list">
                        @foreach ($data['posts'] as $post)
                            <li class="article-item {{ $post->video->cover ? 'have-img' : '' }}">
                                @if ($post->video->cover)
                                    <a class="wrap-img" href="/video/{{ $post->id }}">
                                        <img src="{{ $post->video->cover }}" alt="">
                                    </a>
                                @endif
                                <div class="content">
                                    <div class="author">
                                        <a class="avatar" href="/user/{{ $post->user_id }}">
                                            <img src="{{ $post->user->avatar }}" alt="">
                                        </a>
                                        <div class="info">
                                            <a class="nickname"
                                                href="/user/{{ $post->user_id }}">{{ $post->user->name }}</a>
                                            @if ($post->user->is_signed)
                                                <img class="badge-icon" src="/images/signed.png" data-toggle="tooltip"
                                                    data-placement="top" title="{{ config('app.name') }}签约作者" alt="">
                                            @endif
                                            @if ($post->user->is_editor)
                                                <img class="badge-icon" src="/images/editor.png" data-toggle="tooltip"
                                                    data-placement="top" title="{{ config('app.name') }}小编" alt="">
                                            @endif
                                            <span class="time"
                                                data-shared-at="{{ $post->created_at }}">{{ $post->timeAgo() }}</span>
                                        </div>
                                    </div>
                                    <a class="title" href="{{ $post->url }}">
                                        <span>{!! str_limit($post->description) !!}</span>
                                    </a>
                                    <p class="abstract">
                                        {!! $post->description !!}
                                    </p>
                                    <div class="meta">
                                        <a href="/video/{{ $post->id }}">
                                            <i class="iconfont icon-liulan"></i> {{ $post->hits ?? rand(1, 100) }}
                                        </a>
                                        <a href="{{ $post->url }}">
                                            <i class="iconfont icon-svg37"></i> {{ $post->count_replies ?? rand(1, 50) }}
                                        </a>
                                        <span><i class="iconfont icon-03xihuan"></i>
                                            {{ $post->count_likes ?? rand(1, 20) }}</span>
                                        @if ($post->count_tips)
                                            <span><i class="iconfont icon-qianqianqian"></i>
                                                {{ $post->count_tips }}</span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </div>
                    @if (!$data['posts']->total())
                        <blank-content></blank-content>
                    @endif
                    {!! $data['posts']->appends(['q' => $data['query']])->render() !!}
                </div>
            </div>
        </section>
    </div>
@endsection
