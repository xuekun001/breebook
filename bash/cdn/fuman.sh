#!/bin/bash

echo "添加域名"
# php artisan cloudflare:zone --add fuhouse.top
# php artisan cloudflare:zone --add boylove.best
# php artisan cloudflare:zone --add boylove.cloud
# php artisan cloudflare:zone --add boylove.icu
# php artisan cloudflare:zone --add boylove.in


echo "修改DNS"
# php artisan cloudflare:zone --dns_name=@ --dns_content=us001.haxibiao.com fuhouse.top
php artisan cloudflare:zone --dns_name=@ --dns_content=us001.haxibiao.com boylove.best
php artisan cloudflare:zone --dns_name=@ --dns_content=us001.haxibiao.com boylove.cloud
php artisan cloudflare:zone --dns_name=@ --dns_content=us001.haxibiao.com boylove.icu
php artisan cloudflare:zone --dns_name=@ --dns_content=us001.haxibiao.com boylove.in


echo "优化缓存"
# php artisan cloudflare:cdn --rules --cache_month --host=fuhouse.top
php artisan cloudflare:cdn --rules boylove.best
php artisan cloudflare:cdn --rules boylove.cloud
php artisan cloudflare:cdn --rules boylove.icu
php artisan cloudflare:cdn --rules boylove.in
