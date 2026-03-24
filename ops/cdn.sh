#!/bin/bash

echo "清空CDN"
php artisan cloudflare:cdn --purge --host=boylove.top
php artisan cloudflare:cdn --purge --host=fuhouse.top
