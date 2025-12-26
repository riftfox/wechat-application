<?php

namespace Riftfox\WeChatApplication;

interface ApplicationInterface
{
    const TYPE_OFFICE = 1; // 公众号
    const TYPE_SERVICE = 2; // 服务号
    const TYPE_MINI_PROGRAM = 3; // 小程序

    const ENCRYPTION_MODE_PLAIN_TEXT = 0; // 明文
    const ENCRYPTION_MODE_SAFE = 1; // 安全模式
    const ENCRYPTION_MODE_COMPATIBILITY = 2; // 兼容模式

    public function getAppId();
    public function getAppSecret();
    public function getToken();
    public function getType();
    public function getEncodingAesKey();
    public function getEncryptionMode();

    public function typeLabels(): array;
    public function getTypeLabel(ApplicationInterface $app): string;
    public function encryptionModeLabels(): array;
    public function getEncryptionModeLabel(ApplicationInterface $app): string;
}
