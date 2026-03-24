#!/bin/bash

echo "修复权限"
chmod -R 777 ./bootstrap/cache
chmod -R 777 ./storage
git config core.filemode false

echo "安装nova授权"
composer config --global http-basic.nova.laravel.com "ivan@haxibiao.com" "yxKoSTZ5NEpPm9vqsfr9MxdiqsF4R3HFnY9FLvRzZsYrbTT3wn"

echo "更新子模块"
export GIT_SSL_NO_VERIFY=1
git config --global http.sslVerify false
git submodule init && git submodule update && git pull --recurse-submodules

echo "安装 composer"
composer install -o --no-dev
[ ! -d ./public/storage ] && php artisan storage:link

echo "更新缓存"
# php artisan optimize:clear
php artisan view:clear

