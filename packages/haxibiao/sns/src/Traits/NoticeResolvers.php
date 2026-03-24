<?php

namespace Haxibiao\Sns\Traits;

use GraphQL\Type\Definition\ResolveInfo;
use Haxibiao\Sns\Notice;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

trait NoticeResolvers
{
    /**
     * 系统消息详情
     */
    public function resolveNotice($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        if (config('app.name') == 'datizhuanqian') {
            return Notice::getNotice($args['id']);
        }
        $noticbuild = Notice::where('expires_at', '>', now());
        return $noticbuild;
    }

    /**
     * 系统消息详情
     */
    public function resolvePushNotice($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        return Notice::getPushNotice(get_referer());
    }

    /**
     * 未过期系统消息
     */
    public function resolveNotices($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        if (config('app.name') == 'datizhuanqian') {
            $qb      = Notice::getNoticesQuery(get_referer(), getDeviceRootBrand());
            $notices = $qb->get();
            $user    = getUser();
            Notice::markAsRead($user, $notices);
            return $qb;
        }
        //公共消息
        $publicNotice = \App\Notice::active()
            ->whereNull('to_user_id');
        return $publicNotice->orderBy('created_at', 'desc');
    }

    //个人消息
    public function resolvePersonalNotices($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user_id    = data_get($args, 'user_id');
        $noticbuild = Notice::active()
            ->where('to_user_id', $user_id);
        return $noticbuild->orderBy('created_at', 'desc');
    }

}
