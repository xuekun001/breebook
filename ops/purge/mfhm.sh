echo "清空CF CDN 缓存"

php artisan cloudflare:cdn --purge --host=mfhm.top
php artisan cloudflare:cdn --purge --host=mfmh.top

php artisan cloudflare:cdn --purge --host=mianfeihanman.com
php artisan cloudflare:cdn --purge --host=mianfeihanman.top
php artisan cloudflare:cdn --purge --host=mianfeihanman.xyz
php artisan cloudflare:cdn --purge --host=mianfeihanman.club