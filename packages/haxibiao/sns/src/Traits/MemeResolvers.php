<?php

namespace Haxibiao\Sns\Traits;

use App\Image;
use GraphQL\Type\Definition\ResolveInfo;
use Haxibiao\Sns\Meme;

trait MemeResolvers
{

    public function resolveCreateMeme($root, $args, $context, ResolveInfo $info)
    {
        app_track_event("消息", "创建表情包");
        $user = getUser();

        $type  = data_get($args, 'type') ?? null;
        $title = data_get($args, 'title') ?? null;
        $image = data_get($args, 'image');

        $meme          = new Meme();
        $meme->type    = $type;
        $meme->title   = $title;
        $meme->user_id = $user->id;
        if (!empty($image)) {
            $image          = Image::saveImage($image);
            $meme->image_id = $image->id;
        }
        $meme->save();

        return $meme;
    }

    public function resolveMemes($root, $args, $context, ResolveInfo $info)
    {
        app_track_event("消息", "查询表情包");
        $user_id = $args['user_id'] ?? null;
        $keyword = $args['keyword'] ?? null;
        return Meme::query()->when($user_id, function ($query) use ($user_id) {
            return $query->where('user_id', $user_id);
        })->when($keyword, function ($query) use ($keyword) {
            return $query->where('keyword', $keyword);
        });
    }

    public function resolveDeleteMemes($root, $args, $context, ResolveInfo $info)
    {
        app_track_event("消息", "删除表情包");
        $ids = $args['ids'];
        return Meme::whereIn('id', $ids)->delete();
    }
}