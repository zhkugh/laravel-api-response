<?php

/**
 * IDE Helper File for Response Macros
 * 
 * This file provides IDE autocomplete support for Response macros registered
 * by zhkugh/laravel-api-response package.
 * 
 * Configuration:
 * 
 * For VS Code + Intelephense:
 * Add to .vscode/settings.json:
 * {
 *     "intelephense.stubs": [
 *         "vendor/zhkugh/laravel-api-response/ide-helper.php"
 *     ]
 * }
 * 
 * For PhpStorm:
 * The .phpstorm.meta.php file is automatically detected.
 */

namespace Illuminate\Support\Facades;

/**
 * Response Facade with Macro Methods
 * 
 * @mixin \Illuminate\Routing\ResponseFactory
 * 
 * @method static \Illuminate\Http\JsonResponse success(mixed $data = null, ?string $message = null, int $code = 200) 成功响应
 * @method static \Illuminate\Http\JsonResponse error(?string $message = null, int $code = 400, mixed $errors = null) 错误响应
 * @method static \Illuminate\Http\JsonResponse paginated(\Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Http\Resources\Json\ResourceCollection $paginator, ?string $message = null) 分页响应
 * @method static \Illuminate\Http\JsonResponse created(mixed $data = null, ?string $message = null) 创建成功响应 (201)
 * @method static \Illuminate\Http\JsonResponse updated(mixed $data = null, ?string $message = null) 更新成功响应 (200)
 * @method static \Illuminate\Http\JsonResponse deleted(?string $message = null) 删除成功响应 (200)
 * @method static \Illuminate\Http\JsonResponse notFound(?string $message = null) 未找到响应 (404)
 * @method static \Illuminate\Http\JsonResponse unauthorized(?string $message = null) 未授权响应 (401)
 * @method static \Illuminate\Http\JsonResponse forbidden(?string $message = null) 禁止访问响应 (403)
 * @method static \Illuminate\Http\JsonResponse validationError(mixed $errors, ?string $message = null) 验证失败响应 (422)
 */
class Response
{
}

namespace Illuminate\Contracts\Routing;

/**
 * ResponseFactory Interface with Macro Methods
 * 
 * @mixin \Illuminate\Routing\ResponseFactory
 * 
 * @method \Illuminate\Http\JsonResponse success(mixed $data = null, ?string $message = null, int $code = 200) 成功响应
 * @method \Illuminate\Http\JsonResponse error(?string $message = null, int $code = 400, mixed $errors = null) 错误响应
 * @method \Illuminate\Http\JsonResponse paginated(\Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Http\Resources\Json\ResourceCollection $paginator, ?string $message = null) 分页响应
 * @method \Illuminate\Http\JsonResponse created(mixed $data = null, ?string $message = null) 创建成功响应 (201)
 * @method \Illuminate\Http\JsonResponse updated(mixed $data = null, ?string $message = null) 更新成功响应 (200)
 * @method \Illuminate\Http\JsonResponse deleted(?string $message = null) 删除成功响应 (200)
 * @method \Illuminate\Http\JsonResponse notFound(?string $message = null) 未找到响应 (404)
 * @method \Illuminate\Http\JsonResponse unauthorized(?string $message = null) 未授权响应 (401)
 * @method \Illuminate\Http\JsonResponse forbidden(?string $message = null) 禁止访问响应 (403)
 * @method \Illuminate\Http\JsonResponse validationError(mixed $errors, ?string $message = null) 验证失败响应 (422)
 */
interface ResponseFactory
{
}

namespace Illuminate\Routing;

/**
 * ResponseFactory Class with Macro Methods
 * 
 * @mixin \Illuminate\Routing\ResponseFactory
 * 
 * @method \Illuminate\Http\JsonResponse success(mixed $data = null, ?string $message = null, int $code = 200) 成功响应
 * @method \Illuminate\Http\JsonResponse error(?string $message = null, int $code = 400, mixed $errors = null) 错误响应
 * @method \Illuminate\Http\JsonResponse paginated(\Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Http\Resources\Json\ResourceCollection $paginator, ?string $message = null) 分页响应
 * @method \Illuminate\Http\JsonResponse created(mixed $data = null, ?string $message = null) 创建成功响应 (201)
 * @method \Illuminate\Http\JsonResponse updated(mixed $data = null, ?string $message = null) 更新成功响应 (200)
 * @method \Illuminate\Http\JsonResponse deleted(?string $message = null) 删除成功响应 (200)
 * @method \Illuminate\Http\JsonResponse notFound(?string $message = null) 未找到响应 (404)
 * @method \Illuminate\Http\JsonResponse unauthorized(?string $message = null) 未授权响应 (401)
 * @method \Illuminate\Http\JsonResponse forbidden(?string $message = null) 禁止访问响应 (403)
 * @method \Illuminate\Http\JsonResponse validationError(mixed $errors, ?string $message = null) 验证失败响应 (422)
 */
class ResponseFactory
{
}
