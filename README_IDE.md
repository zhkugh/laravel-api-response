# IDE 支持说明

## Intelephense / PHPStorm 自动补全

本包提供了 IDE 辅助文件，让 IDE 能够识别动态注册的 Response 宏方法。

### 文件说明

1. **`ide-helper.php`** - IDE 辅助文件（根目录）
   - 提供 `@method` 注释让 IDE 识别宏方法
   - 使用 `@mixin` 扩展 Response Facade

2. **`.phpstorm.meta.php`** - PhpStorm 元数据文件
   - 为 PhpStorm 提供类型提示
   - 自动识别宏方法的返回类型

### 配置方法

#### VS Code + Intelephense

**方式一：项目级配置（推荐）**

在项目根目录创建或编辑 `.vscode/settings.json`：

```json
{
    "intelephense.stubs": [
        "vendor/zhkugh/laravel-api-response/ide-helper.php"
    ]
}
```

**方式二：用户级配置**

在 VS Code 设置中添加：

```json
{
    "intelephense.stubs": [
        "vendor/zhkugh/laravel-api-response/ide-helper.php"
    ]
}
```

#### PhpStorm

1. 确保 `.phpstorm.meta.php` 在项目根目录（已自动包含）
2. File -> Invalidate Caches / Restart
3. PhpStorm 会自动识别

### 支持的 IDE

- ✅ Intelephense (VS Code)
- ✅ PhpStorm
- ✅ PHP Intelephense
- ✅ Laravel IDE Helper（兼容）

### 示例

```php
use Illuminate\Support\Facades\Response;

// IDE 现在可以识别这些方法
Response::success($data);
Response::error('错误');
Response::paginated($users);

// response() 辅助函数也支持
response()->success($data);
response()->error('错误');
```

### 故障排除

如果 IDE 仍然无法识别：

1. **VS Code + Intelephense**：
   - 检查 `intelephense.stubs` 配置是否正确
   - 重启 VS Code
   - 运行命令：`Intelephense: Index workspace`

2. **PhpStorm**：
   - File -> Invalidate Caches / Restart
   - 确保 `.phpstorm.meta.php` 在项目根目录

3. **通用**：
   - 运行 `composer dump-autoload`
   - 确保包已正确安装
   - 检查 IDE 设置中是否启用了 PHP 语言服务器
