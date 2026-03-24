#!/bin/bash

echo "初始 env ..."
php artisan set:env --db_host=mysql

echo "修改 env ..."
php artisan update:env APP_NAME fuhouse
php artisan update:env DB_PASSWORD root

echo "清空opcache缓存..."
php artisan opcache:reset --host=fuhouse.top