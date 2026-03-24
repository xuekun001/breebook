echo "清空CF CDN 缓存"

php artisan cloudflare:cdn --purge --host=twhm.top
php artisan cloudflare:cdn --purge --host=twhm.club
php artisan cloudflare:cdn --purge --host=twhm.xyz
php artisan cloudflare:cdn --purge --host=twhm.info
php artisan cloudflare:cdn --purge --host=twhm.life