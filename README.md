[中文版 README](./README.zh-CN.md)

# 115 Open Platform PHP SDK

115 Open Platform PHP SDK. Composer installable, well-documented, with unit tests.

Provides device code auth, QR code login, token management, user info, file management, and offline download. Based on the official documentation, suitable for secondary development and rapid integration.

---

## Features
- Device Code Authorization
- QR Code Login
- Token Management
- User Info
- File Management
- Offline Download

---

## Installation

```bash
composer require dustink66/115open-php-sdk
```

---

## Quick Start

```php
<?php
require 'vendor/autoload.php';
use Open115\Client;

$client = new Client('your_client_id');
// Device Code Auth
$authUrl = $client->auth->getDeviceCodeUrl();
// Get user info
$user = $client->user->getInfo();
```

---

## Main API Examples

```php
// List files
$files = $client->fileManager->list();

// Offline download
$client->offline->addTask($url);
```

---

## Contributing
Pull requests and issues are welcome!

---

## License
MIT 