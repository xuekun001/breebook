<?php

/**
 * 通过域名提取cf的account id
 */
function getCloudflareAccount($domain)
{
    $cloudflare_accounts = config('cloudflare.accounts', []);
    foreach ($cloudflare_accounts as $cloudflare_account) {
        if ($domain == data_get($cloudflare_account, 'domain')) {
            return $cloudflare_account;
        }
    }
    return [];
}

function getCfByEmail($email)
{
    $accounts = config('cloudflare.accounts', []);
    foreach ($accounts as $account) {
        if ($email == data_get($account, 'email')) {
            return $account;
        }
    }
    return [];
}

function getCloudflareAccountId($email, $default = null)
{
    return data_get(getCfByEmail($email), 'account', $default);
}

function getCloudflareEmail($domain)
{
    return data_get(getCloudflareAccount($domain), 'email', config('breeze.cloudfare.email'));
}

function getCloudflareKey($email)
{
    return data_get(getCfByEmail($email), 'key', config('breeze.cloudfare.key'));
}

function cloudflareZoneApi($zone, $path)
{
    return "https://api.cloudflare.com/client/v4/zones/" . $zone . $path;
}

/**
 * zone 的创建删除等管理层操作
 */
function execCloudflareZonesApi($email, $key, $method = 'POST', $api = "", $data = null): array
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.cloudflare.com/client/v4/zones/" . $api);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $headers = [
        'X-Auth-Email: ' . $email,
        'X-Auth-Key: ' . $key,
        'Content-Type: application/json',
    ];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    if (!empty($data)) {
        $data = json_encode($data);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    }
    $json   = curl_exec($ch);
    $result = json_decode($json, true);
    curl_close($ch);
    if (!is_array($result)) {
        dd("execZonesApi 出错，需要重试 结果 json:" . $json);
    }
    return $result;
}

/**
 * zone的rules,设置等修改
 */
function execCloudflareZoneApi($email, $key, $zone, $method = 'POST', $api = "/settings/ssl", $data = null): array
{
    $api = "https://api.cloudflare.com/client/v4/zones/" . $zone . $api;
    $ch  = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $headers = [
        'X-Auth-Email: ' . $email,
        'X-Auth-Key: ' . $key,
        'Content-Type: application/json',
    ];

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if (!empty($data)) {
        $data = json_encode($data);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    }
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    $json   = curl_exec($ch);
    $result = json_decode($json, true);
    curl_close($ch);
    if (!is_array($result)) {
        dd("execZoneApi 出错，需要重试 结果 json:" . $json);
    }
    return $result;
}

function filterCloudflareZones($email, $key, $hosts)
{
    $zones     = [];
    $zones_all = getCloudflareZones($email, $key);
    foreach ($hosts as $domain) {
        if ($zone = $zones_all[$domain] ?? null) {
            $zones[$domain] = $zone;
        }
    }
    return $zones;
}

/**
 * 获取全部zones(最大10*1000)
 */
function getCloudflareZones($email, $key)
{
    $page      = 1;
    $pageMax   = 10;
    $per_page  = 1000;
    $zones_all = [];
    for ($p = $page; $p <= $pageMax; $p++) {
        $zones = getCloudflareZonesPage($email, $key, $p, $per_page);
        if (empty($zones)) {
            break;
        }
        $zones_all = array_merge($zones_all, $zones);
    }
    return $zones_all;
}

function getCloudflareZonesPage($email, $key, $page = 1, $per_page = 1000)
{
    $cache_key = sprintf('cloudflare_zones_%s_%s', $email, $page);
    $zones     = cache()->remember($cache_key, 60, function () use ($email, $key, $page, $per_page) {
        $ch_query = curl_init();
        $url      = "https://api.cloudflare.com/client/v4/zones?status=active&page=$page&per_page=$per_page&order=status&direction=desc&match=all";
        curl_setopt($ch_query, CURLOPT_URL, $url);
        curl_setopt($ch_query, CURLOPT_RETURNTRANSFER, 1);
        $headers = array(
            'X-Auth-Email: ' . $email,
            'X-Auth-Key: ' . $key,
            'Content-Type: application/json',
        );
        curl_setopt($ch_query, CURLOPT_HTTPHEADER, $headers);
        $curl_result = curl_exec($ch_query);
        $cf_result   = json_decode($curl_result, true);
        curl_close($ch_query);

        if (data_get($cf_result, 'success') != true) {
            throw new \Exception("getZones fail !!! raw cloudflare result:" . $curl_result);
        }

        $result = $cf_result['result'];
        if (blank($result)) {
            return [];
        }

        return array_combine(
            data_get($result, '*.name'),
            data_get($result, '*.id')
        );
    });
    return $zones;
}
