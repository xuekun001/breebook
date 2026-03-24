echo "添加网站"

# php artisan cloudflare:zone --add  mfhm.top
# php artisan cloudflare:zone --add  mfmh.top

# php artisan cloudflare:zone --add  mianfeihanman.com
# php artisan cloudflare:zone --add  mianfeihanman.top
# php artisan cloudflare:zone --add  mianfeihanman.xyz
# php artisan cloudflare:zone --add  mianfeihanman.club


echo "设置DNS"

# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com mianfeihanman.com
# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com mianfeihanman.top
# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com mianfeihanman.xyz
# php artisan cloudflare:zone --dns_name=@ --dns_content=baidu.com mianfeihanman.club