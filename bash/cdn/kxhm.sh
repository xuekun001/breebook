echo "添加网站"

# php artisan cloudflare:zone --add  kxkhm.top
# php artisan cloudflare:zone --add  kxhm.top

# php artisan cloudflare:zone --add  kxmh.top

# php artisan cloudflare:zone --add  kaixinhanman.com
# php artisan cloudflare:zone --add  kaixinhanman.top
# php artisan cloudflare:zone --add  kaixinhanman.xyz
# php artisan cloudflare:zone --add  kaixinhanman.club


echo "设置缓存规则"

# php artisan cloudflare:cdn --rules --cache_month --host=kxhm.top


echo "设置DNS"

# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com kxmh.top

# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com kaixinhanman.com
# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com kaixinhanman.top
# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com kaixinhanman.xyz
# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com kaixinhanman.club