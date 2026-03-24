<?php

namespace Haxibiao\Breeze\Console\Ops;

use Illuminate\Console\Command;

/**
 * 批量管理 Cloudfare CDN
 */
class CloudflareCdn extends Command
{
    protected $name = 'cloudflare:cdn';

    protected $signature = 'cloudflare:cdn
		{--key= : cloudflare api key}
		{--email= : cloudflare email}
		{--purge : 清理cdn缓存}
		{--rules : 更新页面缓存规则和--settings}
        {--cache_month : 固定缓存1个月,静态站适用 }
        {--www : 是否更新www域名的规则}
        {--cdn : 是否添加到storj/b2/web3.storage/ipfs的cdn网关}
        {--settings : 是否更新b2的cdn设置 如ssl,缓存，加速等}
        {--host=* : 一个或者多个域名要进行操作的.}';

    protected $description = '管理 CloudFlare\'s cdn,比如 缓存.';

    protected $email;
    protected $key;

    public function handle()
    {
        $domain      = data_get($this->option('host'), '0');
        $this->email = $this->option('email') ?? getCloudflareEmail($domain) ?? config('breeze.cloudfare.email');
        $this->key   = $this->option('key') ?? getCloudflareKey($domain) ?? config('breeze.cloudfare.key');

        if ($this->option('purge')) {
            $this->purge();
        }

        if ($this->option('rules')) {
            $this->rules();
            $this->ssl_flexible();
            $this->email_encode_off();
        }

        if ($this->option('settings')) {
            $this->ssl_flexible();
            $this->email_encode_off();
        }

        return 0;
    }

    public function purge()
    {
        $hosts = $this->option('host');
        $zones = filterCloudflareZones($this->email, $this->key, $hosts);
        foreach ($zones as $domain => $zone) {
            $this->line("开始清理: https://" . $domain);
            $result = execCloudflareZoneApi($this->email, $this->key,
                $zone, "DELETE", "/purge_cache", ["purge_everything" => true]);
            if (data_get($result, 'success') == true) {
                $this->info("$domain purge successful");
            } else {
                $this->error("$domain purge fail");
            }
        }
        return 0;
    }

    public function ssl_flexible()
    {
        $hosts = $this->option('host');
        $zones = filterCloudflareZones($this->email, $this->key, $hosts);
        foreach ($zones as $domain => $zone) {
            $result = execCloudflareZoneApi($this->email, $this->key,
                $zone, 'PATCH', "/settings/ssl", ["value" => 'flexible']);
            if (data_get($result, 'success') == true) {
                $this->info("$domain SSL设置 successful");
            } else {
                $this->error("$domain SSL设置 fail");
            }
        }
    }

    public function email_encode_off()
    {
        $hosts = $this->option('host');
        $zones = filterCloudflareZones($this->email, $this->key, $hosts);
        foreach ($zones as $domain => $zone) {
            $result = execCloudflareZoneApi($this->email, $this->key,
                $zone, 'PATCH', "/settings/email_obfuscation", ["value" => 'off']);
            if (data_get($result, 'success') == true) {
                $this->info("$domain 禁用電子郵件混淆js successful");
            } else {
                $this->error("$domain 禁用電子郵件混淆js fail");
            }
        }
    }

    public function rules()
    {
        $hosts = $this->option('host');
        $zones = filterCloudflareZones($this->email, $this->key, $hosts);

        foreach ($zones as $domain => $zone) {
            $this->info("开始处理页面规则 $domain / $zone ");
            $api = "/pagerules?status=active&order=status&direction=desc&match=all";

            $url = $domain . "/*";
            if ($this->option('www')) {
                $url = "www." . $domain . "/*";
            }
            if ($this->option('cdn')) {
                $url = "cdn." . $domain . "/*";
            }

            //查询
            $result = execCloudflareZoneApi($this->email, $this->key,
                $zone, "GET", $api, ["get_rules" => true]);
            foreach (data_get($result, 'result') as $rs) {
                foreach (data_get($rs, 'targets') as $target) {
                    if ($url == data_get($target, 'constraint.value')) {
                        $this->info("删除已存在规则:" . $url);
                        $pagerule_id = data_get($rs, 'id');
                        $result      = execCloudflareZoneApi($this->email, $this->key,
                            $zone, "DELETE", "/pagerules/" . $pagerule_id);
                        $this->comment("删除结果：" . data_get($result, 'success'));
                    }
                }
            }

            //创建
            $this->info('创建...');
            $actions = [
                [
                    "id"    => "cache_level",
                    "value" => 'cache_everything',
                ],
                [
                    "id"    => "explicit_cache_control",
                    "value" => 'on',
                ],
            ];
            if ($this->option('cache_month')) {
                $actions[] = [
                    'id'    => 'edge_cache_ttl',
                    'value' => 86400 * 30,
                ];
            }
            $data = [
                "targets"  => [
                    [
                        "target"     => "url",
                        "constraint" => [
                            "operator" => "matches",
                            "value"    => $url,
                        ],
                    ],
                ],
                "actions"  => $actions,
                "priority" => 1,
                "status"   => "active",
            ];

            //如果是b2的cdn的页面规则，之需要ssl full
            if ($this->option('cdn')) {
                $data = [
                    "targets"  => [
                        [
                            "target"     => "url",
                            "constraint" => [
                                "operator" => "matches",
                                "value"    => $url,
                            ],
                        ],
                    ],
                    "actions"  => [
                        [
                            "id"    => "ssl",
                            "value" => 'full',
                        ],
                    ],
                    "priority" => 1,
                    "status"   => "active",
                ];
            }

            $result = execCloudflareZoneApi($this->email, $this->key,
                $zone, "POST", $api, $data);
            $this->line("创建结果:");
            $this->line(json_encode($result));

            //查询
            $this->info("查询...");
            $result = execCloudflareZoneApi($this->email, $this->key,
                $zone, "GET", $api, ["get_rules" => true]);
            $this->line("查询结果:");
            $this->line(json_encode($result));

            $result = data_get($result, 'result');
            foreach ($result as $rs) {
                foreach (data_get($rs, 'targets') as $target) {
                    if ($url == data_get($target, 'constraint.value')) {
                        $this->info("已创建规则给:" . $url);
                        // foreach (data_get($rs, 'actions') as $action) {
                        //     if ('cache_level' == data_get($action, 'id')) {
                        //         $value = data_get($action, 'value');
                        //         $this->info("规则包含 cache_level = " . $value);
                        //     }
                        // }
                    }
                }
            }

        }
    }

}
