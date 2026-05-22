# 澄衡财务咨询官网

这是一个纯 PHP 版本的单页官网，包含本地 FAQ 匹配、DeepSeek 润色回答、未命中问题记录后台和人工微信引导。

## 本地运行

需要 PHP 8+，并启用 PDO SQLite 扩展。

```bash
php -S 127.0.0.1:8000
```

打开：

```text
http://127.0.0.1:8000/index.php
```

## 配置

可以通过环境变量配置：

```text
DEEPSEEK_API_KEY=你的DeepSeekKey
DEEPSEEK_BASE_URL=https://api.deepseek.com
DEEPSEEK_MODEL=deepseek-chat
CONSULTANT_WECHAT=你的微信号
ADMIN_USER=admin
ADMIN_PASSWORD_HASH=后台密码哈希
```

如果没有配置 `DEEPSEEK_API_KEY`，FAQ 命中后会直接返回本地标准答案，不影响客服基础可用性。

## 后台

地址：

```text
http://127.0.0.1:8000/admin/login.php
```

默认账号：

```text
admin / admin123
```

部署前请修改 `ADMIN_PASSWORD_HASH`，并设置真实人工微信号。
