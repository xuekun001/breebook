<?php

namespace Haxibiao\Sns\Http\Api;

use App\Comment;
use App\Http\Controllers\Controller;
use App\Like;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function save(Request $request)
    {
        $input                     = $request->all();
        $comment                   = new Comment();
        $comment->commentable_type = data_get($input, 'type', data_get($input, 'commentable_type', 'comments'));
        $comment->commentable_id   = data_get($input, 'id', data_get($input, 'commentable_id', data_get($input, 'comment_id')));
        $comment->content          = data_get($input, 'body', data_get($input, 'content'));
        return $comment->saveComment($comment);
    }

    public function getWithToken(Request $request, $id, $type)
    {
        return $this->get($request, $id, $type);
    }

    public function get($id, $type)
    {
        $request = request();
        $user    = $request->user();

        //一起给前端返回 子评论 和 子评论的用户信息
        $qb = Comment::with(['user' => function ($query) {
            $query->select('id', 'name', 'avatar');
        }])

        //没看到有vue 用 commentable.user...
            ->with(['replyComments.user' => function ($query) {
                $query->select('id', 'name', 'avatar');
            }])
            ->with('replyComments')
            ->with('likes')
            ->where('comment_id', null)
            ->where('commentable_type', $type)
            ->where('commentable_id', $id);

        //评论排序
        if (request('order') == 'timeDesc') {
            //发布评论后，可以切换时间倒序
            $qb->latest('id');
        } else if (request('order') == 'like') {
            $qb->latest('count_likes');
        } else {
            //默认按时间排序（1楼开始）
            $qb->oldest('id');
        }

        $comments = $qb->paginate(5);

        foreach ($comments as $comment) {
            $comment->time  = diffForHumansCN($comment->created_at);
            $comment->liked = empty($user) ? 0 : $comment->likes()
                ->where('user_id', $user->id)
                ->exists();
            //FIXME: 举报评论这个以前vue就没仔细实现，后面livewire再做仔细
            $comment->reported = false;
            $comment->replying = 0;
            $count_likes       = Like::query()
                ->where('likable_type', 'comments')
                ->where('likable_id', $comment->id)
                ->count();

            $comment->count_likes = $count_likes;
            foreach ($comment->replyComments as $replyComment) {
                $replyComment->time  = diffForHumansCN($replyComment->created_at);
                $replyComment->liked = empty($user) ? 0 : $replyComment->likes()
                    ->where('user_id', $user->id)
                    ->exists();
            }
        }
        return $comments;
    }

    public function like($id)
    {
        return LikeController::toggle($id, 'comments');
    }

    public function report($id)
    {
        $reported               = false;
        $comment                = Comment::find($id);
        $comment->reports_count = $comment->reports_count + ($reported ? -1 : 1);
        $comment->save();
        return $comment;
    }

}
