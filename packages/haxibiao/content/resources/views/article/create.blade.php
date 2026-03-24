@extends('layouts.app')

@section('title')
    发布文章
@endsection
@section('keywords')
@endsection
@section('description')
@endsection

@section('content')

    <div class="flex w-full gap-2">
        <div class="basis-2/3">
            <div class="p-2">
                {!! Form::open(['method' => 'POST', 'route' => 'article.store', 'class' => 'form-horizontal', 'id' => 'article_form', 'enctype' => 'multipart/form-data']) !!}
                <div class="">
                    <div class="">
                        <legend>发布文章</legend>
                    </div>

                    <div class="{{ $errors->has('title') ? ' has-error' : '' }}">
                        {!! Form::label('title', '标题') !!}
                        {!! Form::text('title', null, ['class' => 'form-control', 'required' => 'required']) !!}
                        <small class="text-danger">{{ $errors->first('title') }}</small>
                    </div>

                    <div class="">

                        {{-- 定时发布 --}}
                        {{-- 编辑发帖直接上首页 --}}

                    </div>

                    <div class="">
                        <div class="">
                            <div class="{{ $errors->has('keywords') ? ' has-error-for-editor' : '' }}">
                                {!! Form::label('keywords', '关键词(用英文,隔开 或者按Tab键自动隔开关键词) 必须填！！！') !!}

                                <tags-input name="keywords"></tags-input>
                                <small class="text-danger">{{ $errors->first('keywords') }}</small>
                            </div>

                            {{-- <div class="">
                                {!! Form::label('slug', 'slug(非必填,不能为纯数字)') !!}
                                <input class="form-control" name="slug" value="" />
                            </div> --}}
                        </div>
                    </div>

                    <div class="article {{ $errors->has('body') ? ' has-error-for-editor' : '' }}">
                        {!! Form::label('body', '正文') !!}
                        {{-- <editor name="body" autosave=true></editor> --}}
                        <livewire:editor :name="'body'"></livewire:editor>
                        <small class="text-danger">{{ $errors->first('body') }}</small>
                    </div>

                    {{-- 选择配图 --}}
                    <image-select></image-select>

                    @editor
                    <div class="">
                        <div class="">
                            <div class="{{ $errors->has('category_id') ? ' has-error' : '' }}">
                                {!! Form::label('category_ids', '专题(直接收录！)') !!}
                                <category-select></category-select>
                                <small class="text-danger">{{ $errors->first('category_id') }}</small>
                            </div>
                        </div>
                    </div>
                    @endeditor

                    <div class="flex items-center h-20">
                        <div class="flex gap-2">
                            <input type="hidden" name="author" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="author_id" value="{{ Auth::user()->id }}">
                            <input type="hidden" name="user_name" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                            <input type="hidden" name="cover">
                            <input type="hidden" name="status" id="hidden_status" value="1">
                            {!! Form::button('存稿', ['class' => 'btn btn-warning btn-draft', 'id' => 'draftBtn']) !!}
                            {!! Form::submit('发布', ['class' => 'btn btn-success']) !!}
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}

                {{-- 帖子主配图modal --}}
                <modal-images></modal-images>

            </div>
        </div>
        <div class="basis-1/3">
            @include('home.aside')
        </div>
    </div>

@endsection

@push('js')
    @include('article.parts.js_for_article')
@endpush
