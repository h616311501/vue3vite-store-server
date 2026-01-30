#!/bin/bash

echo "========== PHP-FPM Socket 检查 =========="
echo ""

echo "1. 检查PHP-FPM进程..."
ps aux | grep php-fpm | grep -v grep
echo ""

echo "2. 检查socket文件是否存在..."
echo "检查 /tmp/php-cgi-74.sock:"
ls -la /tmp/php-cgi-74.sock 2>&1
echo ""

echo "3. 检查socket文件权限..."
if [ -S /tmp/php-cgi-74.sock ]; then
    echo "Socket文件存在，权限信息："
    ls -la /tmp/php-cgi-74.sock
    echo ""
    echo "文件所有者："
    stat -c "%U:%G" /tmp/php-cgi-74.sock
else
    echo "✗ Socket文件不存在！"
    echo "这可能是502错误的根本原因。"
fi
echo ""

echo "4. 检查PHP-FPM配置..."
if [ -f /www/server/php/74/etc/php-fpm.conf ]; then
    echo "查找socket配置："
    grep -n "listen" /www/server/php/74/etc/php-fpm.conf | head -5
fi
echo ""

echo "5. 检查Nginx用户..."
grep "^user" /www/server/nginx/conf/nginx.conf 2>/dev/null || echo "使用默认用户www"
echo ""

echo "6. 检查Nginx错误日志（最近10行）..."
tail -10 /www/wwwlogs/tingwei.xin.error.log 2>/dev/null || echo "日志文件不存在或无法访问"
echo ""

echo "========== 检查完成 =========="
