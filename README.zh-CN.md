# 115开放平台 PHP SDK

115开放平台 PHP SDK，支持 Composer 安装，包含丰富注释与单元测试。

本项目支持设备码授权、二维码登录、Token管理、用户信息、文件管理、离线下载等功能，基于官方开发文档实现，适用于二次开发和快速集成。

---

## 特性
- 设备码授权
- 二维码登录
- Token 获取与刷新
- 用户信息获取
- 文件管理
- 离线下载

---

## 安装

```bash
composer require dustink66/115open-php-sdk
```

---

## 快速上手

```php
<?php
require 'vendor/autoload.php';
use Open115\Client;

$client = new Client('your_client_id');
// 设备码授权
$authUrl = $client->auth->getDeviceCodeUrl();
// 获取用户信息
$user = $client->user->getInfo();
```

---

## 主要API示例

```php
// 文件列表
$files = $client->fileManager->list();

// 离线下载
$client->offline->addTask($url);
```

---

## 贡献
欢迎提交 issue 和 PR！

---

## 许可证
MIT
