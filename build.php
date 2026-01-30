<?php
/**
 * 项目打包脚本 - 用于宝塔部署
 * 使用方法: php build.php
 */

// 打包输出目录
$outputDir = __DIR__ . '/dist';
$projectName = 'vue3vite-store-server';

// 需要排除的目录和文件
$excludePaths = [
    '.git',
    '.idea',
    '.vscode',
    'node_modules',
    'runtime/log',
    'runtime/cache',
    'runtime/temp',
    'runtime/schema',
    'public/storage',
    '.env',
    '*.log',
    'composer.phar',
    'build.php',
    '宝塔部署指南.md',
];

// 需要保留但清空内容的目录
$emptyDirs = [
    'runtime/log',
    'runtime/cache',
    'runtime/temp',
    'runtime/schema',
];

echo "开始打包项目...\n";

// 创建输出目录
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

$zipFile = $outputDir . '/' . $projectName . '-' . date('YmdHis') . '.zip';

// 如果存在 zip 扩展，使用 PHP 内置函数打包
if (class_exists('ZipArchive')) {
    $zip = new ZipArchive();
    
    if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
        die("无法创建 ZIP 文件: $zipFile\n");
    }
    
    $basePath = realpath(__DIR__);
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($basePath),
        RecursiveIteratorIterator::LEAVE_ONLY_FILES
    );
    
    $addedCount = 0;
    foreach ($files as $file) {
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($basePath) + 1);
        
        // 检查是否需要排除
        $shouldExclude = false;
        foreach ($excludePaths as $exclude) {
            if (strpos($relativePath, $exclude) !== false || fnmatch($exclude, basename($relativePath))) {
                $shouldExclude = true;
                break;
            }
        }
        
        if (!$shouldExclude) {
            $zip->addFile($filePath, $relativePath);
            $addedCount++;
        }
    }
    
    // 创建空目录
    foreach ($emptyDirs as $emptyDir) {
        $zip->addEmptyDir($emptyDir);
    }
    
    // 添加 .env.example 文件
    if (file_exists(__DIR__ . '/.env.example')) {
        $zip->addFile(__DIR__ . '/.env.example', '.env.example');
    }
    
    // 添加部署指南
    if (file_exists(__DIR__ . '/宝塔部署指南.md')) {
        $zip->addFile(__DIR__ . '/宝塔部署指南.md', '宝塔部署指南.md');
    }
    
    $zip->close();
    
    echo "打包完成！\n";
    echo "文件数量: $addedCount\n";
    echo "输出文件: $zipFile\n";
    echo "文件大小: " . formatBytes(filesize($zipFile)) . "\n";
    echo "\n";
    echo "部署步骤:\n";
    echo "1. 将 $zipFile 上传到服务器\n";
    echo "2. 解压到网站目录\n";
    echo "3. 复制 .env.example 为 .env 并配置数据库信息\n";
    echo "4. 设置目录权限: chmod -R 755 runtime public/storage\n";
    echo "5. 安装依赖: composer install --no-dev --optimize-autoloader\n";
    echo "6. 导入数据库\n";
    echo "7. 配置网站运行目录为 /public\n";
    echo "8. 配置伪静态规则\n";
    
} else {
    echo "错误: 未安装 ZipArchive 扩展\n";
    echo "请安装 php-zip 扩展，或手动打包以下目录:\n";
    echo "- app/\n";
    echo "- config/\n";
    echo "- extend/\n";
    echo "- public/\n";
    echo "- route/\n";
    echo "- vendor/\n";
    echo "- composer.json\n";
    echo "- composer.lock\n";
    echo "- .env.example\n";
    echo "- think (可选)\n";
    echo "\n排除以下目录:\n";
    foreach ($excludePaths as $path) {
        echo "- $path\n";
    }
}

function formatBytes($size, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $base = log($size, 1024);
    return round(pow(1024, $base - floor($base)), $precision) . ' ' . $units[floor($base)];
}
