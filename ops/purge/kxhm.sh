echo "清空CF CDN 缓存"

php artisan cloudflare:cdn --purge --host=kxkhm.top
php artisan cloudflare:cdn --purge --host=kxhm.top
php artisan cloudflare:cdn --purge --host=kxmh.top

php artisan cloudflare:cdn --purge --host=kaixinhanman.com
php artisan cloudflare:cdn --purge --host=kaixinhanman.top
php artisan cloudflare:cdn --purge --host=kaixinhanman.xyz
php artisan cloudflare:cdn --purge --host=kaixinhanman.club