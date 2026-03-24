#!/bin/bash

echo "修复数据"
php artisan migrate --seed
