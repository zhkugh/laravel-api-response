<?php

namespace Zhkugh\LaravelApiResponse;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Throwable;

class ExceptionHandler
{
    /**
     * 自定义异常处理器
     *
     * @var array<string, callable>
     */
    protected static array $customHandlers = [];

    /**
     * 处理异常并返回统一的响应格式
     */
    public static function render(Throwable $e, Request $request): ?\Illuminate\Http\JsonResponse
    {
        // 只处理 API 请求
        if (! static::isApiRequest($request)) {
            return null;
        }

        // 检查自定义处理器（优先级最高）
        if (static::hasCustomHandler($e)) {
            $result = static::executeCustomHandler($e, $request);
            if ($result !== null) {
                return $result;
            }
        }

        // 处理 Laravel 内置异常
        return static::handleLaravelExceptions($e, $request);
    }

    /**
     * 判断是否为 API 请求
     */
    protected static function isApiRequest(Request $request): bool
    {
        if ($request->expectsJson()) {
            return true;
        }

        $apiPaths = config('api-response.api_paths', ['api/*']);

        foreach ($apiPaths as $path) {
            if ($request->is($path)) {
                return true;
            }
        }

        return false;
    }

    /**
     * 处理 Laravel 内置异常
     */
    protected static function handleLaravelExceptions(Throwable $e, Request $request): ?\Illuminate\Http\JsonResponse
    {
        // 验证异常
        if ($e instanceof ValidationException) {
            return response()->validationError($e->errors());
        }

        // HTTP 异常（按优先级处理）
        if ($e instanceof HttpException) {
            return static::handleHttpException($e);
        }

        // 404 异常
        if ($e instanceof NotFoundHttpException) {
            return response()->notFound();
        }

        // 401 未授权
        if ($e instanceof UnauthorizedHttpException) {
            return response()->unauthorized();
        }

        // 403 禁止访问
        if ($e instanceof AccessDeniedHttpException) {
            return response()->forbidden();
        }

        // 其他异常
        return static::handleGenericException($e);
    }

    /**
     * 处理 HTTP 异常
     */
    protected static function handleHttpException(HttpException $e): \Illuminate\Http\JsonResponse
    {
        $statusCode = $e->getStatusCode();
        $message = $e->getMessage() ?: static::getDefaultMessageForStatusCode($statusCode);

        return response()->error($message, $statusCode);
    }

    /**
     * 处理通用异常
     */
    protected static function handleGenericException(Throwable $e): \Illuminate\Http\JsonResponse
    {
        $code = static::normalizeHttpStatusCode($e->getCode());
        $message = static::getExceptionMessage($e);

        return response()->error($message, $code);
    }

    /**
     * 规范化 HTTP 状态码
     */
    protected static function normalizeHttpStatusCode(int $code): int
    {
        // HTTP 状态码范围：100-599
        if ($code >= 100 && $code < 600) {
            return $code;
        }

        return HttpStatusCode::INTERNAL_SERVER_ERROR;
    }

    /**
     * 获取异常消息
     */
    protected static function getExceptionMessage(Throwable $e): string
    {
        if (config('app.debug')) {
            return $e->getMessage() ?: '服务器错误';
        }

        return config('api-response.messages.server_error', '服务器错误');
    }

    /**
     * 根据状态码获取默认消息
     */
    protected static function getDefaultMessageForStatusCode(int $statusCode): string
    {
        $messages = [
            HttpStatusCode::BAD_REQUEST => config('api-response.messages.error', '操作失败'),
            HttpStatusCode::UNAUTHORIZED => config('api-response.messages.unauthorized', '未授权访问'),
            HttpStatusCode::FORBIDDEN => config('api-response.messages.forbidden', '禁止访问'),
            HttpStatusCode::NOT_FOUND => config('api-response.messages.not_found', '资源未找到'),
            HttpStatusCode::UNPROCESSABLE_ENTITY => config('api-response.messages.validation_error', '验证失败'),
            HttpStatusCode::INTERNAL_SERVER_ERROR => config('api-response.messages.server_error', '服务器错误'),
        ];

        return $messages[$statusCode] ?? config('api-response.messages.error', '操作失败');
    }

    /**
     * 注册自定义异常处理器
     *
     * @param  array<string, callable(Throwable, Request): ?\Illuminate\Http\JsonResponse>  $handlers
     */
    public static function registerCustomHandlers(array $handlers): void
    {
        foreach ($handlers as $exceptionClass => $handler) {
            if (is_string($exceptionClass) && class_exists($exceptionClass) && is_callable($handler)) {
                if (is_subclass_of($exceptionClass, Throwable::class)) {
                    static::$customHandlers[$exceptionClass] = $handler;
                }
            }
        }
    }

    /**
     * 检查是否有自定义处理器
     */
    protected static function hasCustomHandler(Throwable $e): bool
    {
        foreach (static::$customHandlers as $exceptionClass => $handler) {
            if ($e instanceof $exceptionClass) {
                return true;
            }
        }

        return false;
    }

    /**
     * 执行自定义处理器
     */
    protected static function executeCustomHandler(Throwable $e, Request $request): ?\Illuminate\Http\JsonResponse
    {
        foreach (static::$customHandlers as $exceptionClass => $handler) {
            if ($e instanceof $exceptionClass) {
                $result = $handler($e, $request);

                // 确保返回的是 JsonResponse 或 null
                if ($result instanceof \Illuminate\Http\JsonResponse || $result === null) {
                    return $result;
                }
            }
        }

        return null;
    }
}
