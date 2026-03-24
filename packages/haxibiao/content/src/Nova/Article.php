<?php

namespace Haxibiao\Content\Nova;

use App\Nova\Resource;
use Haxibiao\Content\Nova\Actions\Article\AuditArticle;
use Haxibiao\Content\Nova\Filters\ArticleStatusType;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;

class Article extends Resource
{

    public static $model = 'App\\Article';

    public static $group = '内容中心';

    public static $search = [
        'id', 'content',
    ];

    public static $with = ['user'];
    public static function label()
    {
        return "文章";
    }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('标题', 'title')->rules('required'),
            BelongsTo::make('作者', 'user', 'App\Nova\User')->exceptOnForms(),
            // BelongsTo::make('视频', 'video', Video::class)->exceptOnForms(),
            Text::make('简介', 'description')->hideFromIndex(),
            Text::make('正文', 'html')->asHtml()->hideFromIndex(),
            Text::make('热度', 'hits')->exceptOnForms(),
            Text::make('点赞', 'count_likes')->exceptOnForms(),
            Text::make('评论', 'count_comments')->exceptOnForms(),
            Select::make('状态', 'status')->options([
                1  => '公开',
                0  => '草稿',
                -1 => '下架',
            ])->displayUsingLabels(),

            Text::make('查看', function () {
                return "<a target='_blank' href='/article/" . $this->id . "'>查看</a>";
            })->asHtml(),
        ];
    }

    public function cards(Request $request)
    {
        return [];
    }

    public function filters(Request $request)
    {
        return [
            new ArticleStatusType,
        ];
    }

    public function lenses(Request $request)
    {
        return [];
    }

    public function actions(Request $request)
    {
        return [
            new AuditArticle,
        ];
    }
}
