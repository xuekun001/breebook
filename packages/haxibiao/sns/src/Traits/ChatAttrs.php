<?php

namespace Haxibiao\Sns\Traits;

use App\Notification;
use App\User;

trait ChatAttrs
{

    /**
     * 临时兼容icon
     *
     * @return string
     */
    public function getIconAttribute()
    {
        if (blank($this->getRawOriginal('icon'))) {
            $user = currentUser();
            if (empty($user)) {
                //给个默认的icon
                $user = User::first();
            }
            return $user->avatar_url;
        }
        return $this->getRawOriginal('icon');
    }

    /**
     * 获取聊天成员
     *
     * @param integer $offset
     * @param integer $limit
     * @return void
     */
    public function getMembersAttribute($offset = 0, $limit = 10)
    {
        // FIXME: 不要用这个Public的Property的方式写接口，不然会被livewire Hydrate 扫描加载破坏性能!!!
        // $uids = is_array($this->uids) ? $this->uids : @json_decode($this->uids) ?? [];
        // return User::whereIn('id', $uids)->skip($offset)->take($limit)->get();
        return [];
    }

    //下面3个都是获取聊天的对象 $with, $with_user $another_user
    public function getAnotherUserAttribute()
    {
        if ($user = currentUser()) {
            $diffUserID = array_diff($this->uids ?? [], [$user->id]);
            $user_id    = array_shift($diffUserID);
            return User::find($user_id);
        }
        return null;
    }

    public function getWithUserAttribute()
    {
        return $this->getAnotherUserAttribute();
    }

    /**
     * 私聊的对象
     *
     * @return User|null
     */
    public function getWithAttribute()
    {
        return $this->getAnotherUserAttribute();
    }

    public function getIsMemberAttribute()
    {
        if ($user = getUser(false)) {
            return in_array($user->id, $this->uids);
        }
        return false;
    }

    public function getUnreadsCountAttribute()
    {
        $user = getUser();

        return $user->chatUnreads($this->id);
    }

    public function getUnreadsAttribute()
    {
        return data_get($this->pivot, 'unreads');
    }

    public function getLastMessageAttribute()
    {
        $message = $this->messages()->latest('id')->first();
        return $message ? $message : null;
    }

    //FIXME: 这应该一个已读全部未读私信的mutation
    public function getClearUnreadAttribute()
    {
        if ($user = currentUser()) {
            $unread_notifications = Notification::where([
                'type'          => 'Haxibiao\Breeze\Notifications\ChatNewMessage',
                'notifiable_id' => $user->id,
                'read_at'       => null,
            ])->get();
            foreach ($unread_notifications as $notify) {
                $notify->read_at = now();
                $notify->save();
            }
            return true;
        }
        return false;
    }

}
