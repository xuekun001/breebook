<?php

namespace Haxibiao\Breeze\Traits;

trait HasApiToken
{
    public static function bootHasApiToken()
    {
        self::saving(function ($user) {
            //兼容breeze之后升级tallstack的注册用户，fortify等已不用breeze古老的api_token了
            if (blank($user->api_token)) {
                $user->api_token = str_random(60);
            }
        });
    }
}
