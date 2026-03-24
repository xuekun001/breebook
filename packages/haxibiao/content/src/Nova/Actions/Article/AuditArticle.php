<?php

namespace Haxibiao\Content\Nova\Actions\Article;

use App\Category;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Actions\Actionable;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Nova;

class AuditArticle extends Action
{
    use InteractsWithQueue, Queueable, SerializesModels, Actionable;

    public $name = '审核文章';
    public function uriKey()
    {
        return str_slug(Nova::humanize($this));
    }
    /**
     * Perform the action on the given models.
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Support\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        if (!isset($fields->type) and !isset($fields->status) and !isset($fields->category)) {
            return Action::danger('状态或者类型或者分类不能为空！');
        }

        \DB::beginTransaction();
        try {
            foreach ($models as $article) {
                if (isset($fields->status)) {
                    $article->status = $fields->status;
                }
                // if (isset($fields->type)) {
                //     $article->type = $fields->type;
                // }
                // if (isset($fields->category)) {
                //     $article->category_id = $fields->category;
                // }

                if (isset($fields->comment)) {
                    //验证的时候，这个评论才显示
                    $json['comment'] = $fields->comment;
                    $article->json   = array_merge($article->json ?? [], $json);
                }
                $article->save();
            }
        } catch (\Exception$e) {
            \Log::error($e->getMessage());
            \DB::rollBack();
            return Action::danger('数据批量变更失败，数据回滚');
        }
        DB::commit();

        return Action::message('修改成功!,成功修改掉' . count($models) . '条数据');
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            Select::make('状态', 'status')->options(
                [
                    2  => '已审核',
                    1  => '已发布',
                    0  => '草稿',
                    -1 => '下架',
                ]
            ),
            Textarea::make('审核评论', 'comment')->placeholder('审核通过的帖子，才显示这个评论'),
            // Select::make('类型', 'type')->options(
            //     [
            //         'video'   => '视频',
            //         'article' => '文章',
            //         'post'    => '动态',
            //     ]
            // ),
            // Select::make('专题', 'category')->options(
            //     function () {
            //         $datas    = \App\Category::query()->orderBy('count', 'DESC')->get(['id', 'name'])->toArray();
            //         $category = []; $j = 0;
            //         foreach ($datas as $data) {
            //             $category[$data['id']] = $data['name'];
            //         }
            //         return $category;
            //     }
            // ),
        ];
    }
}
