# API测试和清理步骤

## ✅ PHP配置成功确认

根据测试结果：
- ✅ PHP-FPM正常运行
- ✅ Socket文件存在：`/tmp/php-cgi-74.sock`
- ✅ Socket权限：`srw-------` (600) - 所有者 `www:www`
- ✅ Nginx配置已更新
- ✅ PHP测试文件正常显示：`https://tingwei.xin/test.php`

## 下一步：测试API路由

### 1. 测试管理后台API

**正确的API路径：**
```
GET https://tingwei.xin/admin/goods/read/1
```

**注意：** 管理后台API需要token认证，如果没有token，会返回401或403错误。

**测试命令（使用curl）：**
```bash
# 不带token测试（应该返回认证错误）
curl -X GET "https://tingwei.xin/admin/goods/read/1"

# 带token测试（如果有token）
curl -X GET "https://tingwei.xin/admin/goods/read/1" \
  -H "token: your-token-here"
```

**预期结果：**
- 如果返回JSON格式的错误（如：`{"code":401,"msg":"未登录"}`）→ **路由正常，只是需要认证**
- 如果返回502或404 → 需要继续排查

### 2. 测试移动端API（无需认证）

**正确的API路径：**
```
GET https://tingwei.xin/api/goods/1
```

**测试命令：**
```bash
curl -X GET "https://tingwei.xin/api/goods/1"
```

**预期结果：**
- 返回商品信息的JSON数据 → **成功！**
- 返回404 → 检查路由配置
- 返回500 → 检查应用日志

### 3. 检查ThinkPHP路由

如果API返回404，可能是路由配置问题。检查：

**路由文件：**
- `route/admin.php` - 管理后台路由
- `route/api.php` - 移动端API路由

**确认路由定义：**
```php
// route/admin.php
Route::get('goods/read/:id','admin.Goods/adminread')->name("readGoods");

// route/api.php  
Route::get('goods/:id','mobile.Goods/read');
```

### 4. 查看应用日志

如果API返回500错误，查看应用日志：
```bash
# ThinkPHP应用日志
tail -f /www/wwwroot/WWW/runtime/log/$(date +%Y%m%d).log

# 或查看最近的日志文件
ls -lt /www/wwwroot/WWW/runtime/log/ | head -5
```

## 清理测试文件

**重要：** 删除测试文件 `test.php`，避免暴露PHP信息：

```bash
rm /www/wwwroot/WWW/public/test.php
```

或在宝塔面板中：
1. 文件管理 → `/www/wwwroot/WWW/public/`
2. 删除 `test.php` 文件

## Socket权限说明

当前socket权限是 `600` (`srw-------`)，这是安全的，因为：
- 所有者是 `www:www`
- Nginx和PHP-FPM都运行在 `www` 用户下
- 只有所有者可以访问

**如果需要更宽松的权限（某些特殊情况下）：**
```bash
chmod 666 /tmp/php-cgi-74.sock
```

**但当前600权限已经足够，无需修改。**

## 完整测试清单

- [x] PHP-FPM正常运行
- [x] Socket文件存在且权限正确
- [x] Nginx配置已更新
- [x] PHP测试文件正常显示
- [ ] 管理后台API测试（需要token）
- [ ] 移动端API测试
- [ ] 删除test.php测试文件
- [ ] 检查应用日志（如有错误）

## 常见API错误处理

### 错误1：404 Not Found

**可能原因：**
1. 路由路径错误
2. ThinkPHP路由未正确加载
3. 路由缓存问题

**解决方法：**
```bash
# 清除路由缓存
rm -rf /www/wwwroot/WWW/runtime/cache/*
rm -rf /www/wwwroot/WWW/runtime/temp/*

# 检查路由文件权限
chmod 644 /www/wwwroot/WWW/route/*.php
```

### 错误2：500 Internal Server Error

**可能原因：**
1. 数据库连接失败
2. 应用代码错误
3. 文件权限问题

**解决方法：**
```bash
# 查看应用日志
tail -50 /www/wwwroot/WWW/runtime/log/$(date +%Y%m%d).log

# 检查文件权限
chown -R www:www /www/wwwroot/WWW
chmod -R 755 /www/wwwroot/WWW
```

### 错误3：401 Unauthorized / 403 Forbidden

**这是正常的！** 表示路由正常，只是需要认证token。

**解决方法：**
- 先登录获取token
- 在请求头中添加token

## 最终验证

完成所有测试后，确认：

1. ✅ PHP正常工作
2. ✅ Nginx配置正确
3. ✅ API路由正常（或返回预期的认证错误）
4. ✅ 测试文件已删除
5. ✅ 应用日志无异常错误

## 总结

**已解决的问题：**
- ✅ 502 Bad Gateway错误 → PHP-FPM和Nginx配置已修复
- ✅ Socket文件权限 → 当前600权限正常工作
- ✅ Location块顺序 → 已调整正确顺序

**当前状态：**
- PHP 7.4.33正常运行
- Nginx 1.28.0配置正确
- Socket连接正常
- 可以开始测试API功能
