<?php
/**
 * 检查 PHP 扩展
 */

echo "========================================\n";
echo "PHP 扩展检查\n";
echo "========================================\n";
echo "PHP 版本: " . PHP_VERSION . "\n";
echo "PHP 路径: " . PHP_BINARY . "\n";
echo "----------------------------------------\n\n";

$required = [
    'pdo' => 'PDO 扩展',
    'pdo_mysql' => 'PDO MySQL 驱动',
    'mysqli' => 'MySQLi 扩展',
    'mbstring' => 'mbstring 扩展',
    'openssl' => 'OpenSSL 扩展',
    'curl' => 'cURL 扩展',
    'fileinfo' => 'Fileinfo 扩展',
    'gd' => 'GD 图像处理',
];

echo "必需扩展检查:\n";
echo "----------------------------------------\n";

$missing = [];
foreach ($required as $ext => $name) {
    if (extension_loaded($ext)) {
        $version = phpversion($ext) ?: '已加载';
        echo "✅ {$name} ({$ext}) - {$version}\n";
    } else {
        echo "❌ {$name} ({$ext}) - 未加载\n";
        $missing[] = $ext;
    }
}

echo "\n----------------------------------------\n";

if (empty($missing)) {
    echo "✅ 所有必需扩展都已加载！\n";
} else {
    echo "❌ 缺少以下扩展:\n";
    foreach ($missing as $ext) {
        echo "   - {$ext}\n";
    }
    echo "\n解决方法:\n";
    echo "1. 打开 PHP 配置文件: php.ini\n";
    echo "2. 找到以下行并取消注释（删除前面的分号）:\n";
    foreach ($missing as $ext) {
        echo "   extension={$ext}\n";
    }
    echo "3. 保存文件并重启 PHP-CGI\n";
}

echo "\n========================================\n";
