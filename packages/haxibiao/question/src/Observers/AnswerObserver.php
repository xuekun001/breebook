<?php

namespace Haxibiao\Question\Observers;

use Haxibiao\Wallet\BanUser;
use Haxibiao\Question\Answer;
use Haxibiao\Task\Jobs\ReviewTask;

class AnswerObserver
{
    /**
     * Handle the answer "created" event.
     *
     * @param  \App\Answer  $answer
     * @return void
     */
    public function created(Answer $answer)
    {
        if (!is_null($answer->user_id)) {
            dispatch(new ReviewTask($answer->user_id, get_class($answer)));
        }
        
        //总答题数高≥100，答对率=100% 进行封禁处理。
        $user = $answer->user;
        if ($user->profile->answers_count >= 100) {
            if ($user->profile->correct_count / $user->profile->answers_count > 0.95) {
                $reason = "异常日期:" . now() . "恶意刷题，答对率百分百";
                //封禁用户
                BanUser::record($user, $reason);
            }
        }
        
    }


    /**
     * Handle the answer "updated" event.
     *
     * @param  \App\Answer  $answer
     * @return void
     */
    public function updated(Answer $answer)
    {
    }

    /**
     * Handle the answer "deleted" event.
     *
     * @param  \App\Answer  $answer
     * @return void
     */
    public function deleted(Answer $answer)
    {
        //
    }

    /**
     * Handle the answer "restored" event.
     *
     * @param  \App\Answer  $answer
     * @return void
     */
    public function restored(Answer $answer)
    {
        //
    }

    /**
     * Handle the answer "force deleted" event.
     *
     * @param  \App\Answer  $answer
     * @return void
     */
    public function forceDeleted(Answer $answer)
    {
        //
    }
}
