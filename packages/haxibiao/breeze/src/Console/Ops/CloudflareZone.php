<?php

namespace Haxibiao\Breeze\Console\Ops;

use Illuminate\Console\Command;

class CloudflareZone extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cloudflare:zone
		{domain}
		{--add : 是否新增zone}
		{--email=}
        {--key=}
        {--cf= : 切换cf账号}
        {--force}
        {--dns_type=CNAME : 更新dns记录的type,比如 A|CNAME}
        {--dns_name=cdn : 更新dns记录的name,比如 cdn,代表cdn.example.com}
        {--dns_content= : 更新dns记录的content,比如 127.0.0.1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '添加域名zone到cf';
    protected $email;
    protected $key;
    protected $account;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $domain = $this->argument('domain');
        $this->info(" === 开始处理域名:" . $domain);
        $this->email   = $this->option('email') ?? getCloudflareEmail($domain);
        $this->key     = $this->option('key') ?? getCloudflareKey($this->email);
        $this->account = getCloudflareAccountId($this->email, env('CLOUDFLARE_ACCOUNT'));

        if ($this->option('cf') == 'hashfun') {
            $this->account = '33bc032f2390867796737237e74d2832';
        }
        if ($this->option('cf') == 'haxifang') {
            $this->account = 'b95fbc08cb7a0d0956a6c30a8ddb3910';
        }
        if ($this->option('cf') == 'haxibiao') {
            $this->account = '9e7ebd7672c206613435d5e899e787f8';
        }

        if ($this->option('add')) {
            return $this->zone_add();
        }

        if ($this->option('dns_name')) {
            $this->zone_dns_add();
        }

        return 0;
    }

    public function zone_dns_add()
    {
        $domain = $this->argument('domain');
        $zones  = filterCloudflareZones($this->email, $this->key, [$domain]);
        $zone   = $zones[$domain] ?? null;

        $dns_type    = $this->option('dns_type');
        $dns_name    = $this->option('dns_name');
        $dns_content = $this->option('dns_content');
        $this->line("先查询 " . $dns_name);
        $record_id = null; //通过查询获得已存在的dns record id
        $records   = [];
        $api       = "/dns_records";
        $result    = execCloudflareZoneApi($this->email, $this->key, $zone, "GET", $api);
        if (data_get($result, 'success') == 'true') {
            $this->line("查询结果:");
            $records      = data_get($result, "result");
            $record_match = null;
            foreach ($records as $record) {
                $record_name = data_get($record, 'name');
                $record_type = data_get($record, 'type');
                $this->line(" - 已存在：type:$record_type, name:" . $record_name);

                $dns_name_alias = $dns_name;
                //注意: www = www.domain.com
                if (!str_contains($dns_name, $domain)) {
                    $dns_name_alias = $dns_name . "." . $domain;
                }
                //注意: @ = domain.com
                if ($dns_name == "@") {
                    $dns_name_alias = $domain;
                }
                if ($record_name == $dns_name_alias) {
                    $record_match = $record;
                }
                // $record_ids[] = [
                //     'id' => data_get($record, "id"),
                //     'name' => $record_name,
                //     'type' => $record_type,
                // ];
            }
            if ($record_match) {
                $this->info("存在dns name " . $dns_name);
                $record_id = data_get($record_match, "id");
                $this->info("存在dns name 的record_id " . $record_id);
            } else {
                $this->line("不存在dns name " . $dns_name);
            }
        } else {
            var_dump($result);
            $this->error("查询失败");
        }

        //只对第一次添加@记录的可以强制清空
        if ($this->option('force') && $dns_name == '@') {
            foreach ($records as $record) {
                $name = data_get($record, 'name');
                $type = data_get($record, 'type');
                $id   = data_get($record, 'id');

                $this->line(" - 删除 type:$type name:" . $name);
                $api    = "/dns_records/" . $id;
                $result = execCloudflareZoneApi($this->email, $this->key, $zone, "DELETE", $api);
                if (data_get($result, 'success') == 'true') {
                    $this->info("删除成功");
                } else {
                    $this->error('删除失败');
                }
            }
        } else {
            if ($record_id) {
                $this->line("已存在的先删除 " . $dns_name);
                $api    = "/dns_records/" . $record_id;
                $result = execCloudflareZoneApi($this->email, $this->key, $zone, "DELETE", $api);
                if (data_get($result, 'success') == 'true') {
                    $this->info("删除成功");
                } else {
                    $this->error('删除失败');
                }
            }
        }

        $this->line("增加dns记录 " . $dns_name . " => " . $dns_content);
        $data = [
            'type'     => $dns_type,
            'name'     => $dns_name == $domain ? '@' : $dns_name,
            'content'  => $dns_content,
            'ttl'      => 3600,
            'priority' => 10,
            'proxied'  => true,
        ];
        $api    = "/dns_records";
        $result = execCloudflareZoneApi($this->email, $this->key, $zone, "POST", $api, $data);
        if (data_get($result, 'success') == 'true') {
            $this->info("增加dns记录 success");
        } else {
            $this->error("增加dns记录 fail");
        }
    }

    public function zone_add()
    {
        $domain = $this->argument('domain');
        $result = execCloudflareZonesApi($this->email, $this->key,
            "POST", "", [
                "name"       => $domain,
                "account"    => [
                    "id" => $this->account,
                ],
                "jump_start" => false,
                "type"       => "full",
            ]);
        if (data_get($result, 'success') == 'true') {
            $this->info("create zone $domain success");
        } else {
            $this->error("create zone $domain fail");
        }
        return 0;
    }
}
