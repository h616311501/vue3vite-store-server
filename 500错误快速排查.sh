#!/bin/bash

echo "========== 500错误快速排查 =========="
echo ""

echo "1. Nginx错误日志（最近20行）："
tail -20 /www/wwwlogs/tingwei.xin.error.log 2>/dev/null || echo "日志文件不存在"
echo ""

echo "2. PHP-FPM错误日志："
tail -20 /www/server/php/74/var/log/php-fpm.log 2>/dev/null || echo "PHP-FPM日志文件不存在"
echo ""

echo "3. Runtime目录检查："
ls -la /www/wwwroot/WWW/runtime/ 2>/dev/null || echo "Runtime目录不存在"
echo ""

echo "4. Runtime目录权限："
ls -ld /www/wwwroot/WWW/runtime 2>/dev/null
echo ""

echo "5. .env文件检查："
if [ -f /www/wwwroot/WWW/.env ]; then
    echo ".env文件存在"
    echo "数据库配置（隐藏密码）："
    grep -E "database|DB_" /www/wwwroot/WWW/.env 2>/dev/null | sed 's/password=.*/password=***/' | sed 's/PASSWORD=.*/PASSWORD=***/' || echo "未找到数据库配置"
else
    echo ".env文件不存在！这可能是问题所在"
fi
echo ""

echo "6. 检查index.php文件："
ls -la /www/wwwroot/WWW/public/index.php
echo ""

echo "7. 检查vendor目录（Composer依赖）："
if [ -d /www/wwwroot/WWW/vendor ]; then
    echo "vendor目录存在"
    ls -la /www/wwwroot/WWW/vendor/autoload.php 2>/dev/null || echo "autoload.php不存在"
else
    echo "vendor目录不存在！需要运行 composer install"
fi
echo ""

echo "8. 测试直接访问index.php："
echo "执行: curl 'https://tingwei.xin/index.php?s=/api/goods/1'"
echo ""

echo "========== 排查完成 =========="
