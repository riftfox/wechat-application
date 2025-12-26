# WeChat Application Interface

这是一个为微信开发构建的 PHP 基础库，主要定义了应用程序接口规范 (`ApplicationInterface`) 并提供了相关的测试套件。

## 项目简介

本项目旨在解耦具体的微信 SDK 实现与业务逻辑。通过定义统一的 `ApplicationInterface`，你可以轻松地在项目中进行依赖注入，并使用 Codeception 编写不依赖真实微信服务器的单元测试。

## 目录结构

- `src/` - 源代码目录
  - `ApplicationInterface.php` - 核心接口定义
- `tests/` - 测试目录
  - `unit/` - 单元测试 (基于 Codeception)

## 环境要求

- PHP >= 7.4
- Composer

## 安装

```bash
composer require riftfox/wechat-application
```

## 使用说明

### 1. 依赖注入

在你的业务服务中，建议依赖 `ApplicationInterface` 而不是具体的实现类，这样可以提高代码的灵活性和可测试性。

```php
use Riftfox\WeChatApplication\ApplicationInterface;

class OrderService
{
    protected $wechatApp;

    public function __construct(ApplicationInterface $wechatApp)
    {
        $this->wechatApp = $wechatApp;
    }

    public function execute()
    {
        // 获取 Access Token 或 AppID
        $token = $this->wechatApp->getToken();
        // ... 业务逻辑
    }
}
```

## 测试

本项目使用 **Codeception** 进行单元测试。

运行所有测试：

```bash
vendor/bin/codecept run unit
```

## License

MIT License. Copyright (c) 2025 Sun-Choi Yau.