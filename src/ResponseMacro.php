<?php

namespace Zhkugh\LaravelApiResponse;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Response;
use Zhkugh\LaravelApiResponse\HttpStatusCode;

class ResponseMacro
{
    /**
     * 注册所有响应宏
     */
    public static function register(): void
    {
        static::registerSuccessMacro();
        static::registerErrorMacro();
        static::registerPaginatedMacro();
        static::registerCreatedMacro();
        static::registerUpdatedMacro();
        static::registerDeletedMacro();
        static::registerNotFoundMacro();
        static::registerUnauthorizedMacro();
        static::registerForbiddenMacro();
        static::registerValidationErrorMacro();
    }

    /**
     * 注册成功响应宏
     */
    protected static function registerSuccessMacro(): void
    {
        Response::macro('success', function (mixed $data = null, ?string $message = null, int $code = HttpStatusCode::OK): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.success', '操作成功');
            }

            return Response::json([
                'success' => true,
                'code' => $code,
                'message' => $message,
                'data' => $data,
            ], $code);
        });
    }

    /**
     * 注册失败响应宏
     */
    protected static function registerErrorMacro(): void
    {
        Response::macro('error', function (?string $message = null, int $code = HttpStatusCode::BAD_REQUEST, mixed $errors = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.error', '操作失败');
            }

            $response = [
                'success' => false,
                'code' => $code,
                'message' => $message,
            ];

            if ($errors !== null) {
                $response['errors'] = $errors;
            }

            return Response::json($response, $code);
        });
    }

    /**
     * 注册分页响应宏
     */
    protected static function registerPaginatedMacro(): void
    {
        Response::macro('paginated', function (LengthAwarePaginator|ResourceCollection $paginator, ?string $message = null): JsonResponse {
            if ($paginator instanceof ResourceCollection) {
                $paginator = $paginator->resource;
            }

            if ($message === null) {
                $message = config('api-response.messages.paginated', '获取成功');
            }

            return Response::json([
                'success' => true,
                'code' => HttpStatusCode::OK,
                'message' => $message,
                'data' => $paginator->items(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'from' => $paginator->firstItem(),
                    'to' => $paginator->lastItem(),
                ],
            ]);
        });
    }

    /**
     * 注册创建成功响应宏
     */
    protected static function registerCreatedMacro(): void
    {
        Response::macro('created', function (mixed $data = null, ?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.created', '创建成功');
            }

            return Response::success($data, $message, HttpStatusCode::CREATED);
        });
    }

    /**
     * 注册更新成功响应宏
     */
    protected static function registerUpdatedMacro(): void
    {
        Response::macro('updated', function (mixed $data = null, ?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.updated', '更新成功');
            }

            return Response::success($data, $message, HttpStatusCode::OK);
        });
    }

    /**
     * 注册删除成功响应宏
     */
    protected static function registerDeletedMacro(): void
    {
        Response::macro('deleted', function (?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.deleted', '删除成功');
            }

            return Response::success(null, $message, HttpStatusCode::OK);
        });
    }

    /**
     * 注册未找到响应宏
     */
    protected static function registerNotFoundMacro(): void
    {
        Response::macro('notFound', function (?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.not_found', '资源未找到');
            }

            return Response::error($message, HttpStatusCode::NOT_FOUND);
        });
    }

    /**
     * 注册未授权响应宏
     */
    protected static function registerUnauthorizedMacro(): void
    {
        Response::macro('unauthorized', function (?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.unauthorized', '未授权访问');
            }

            return Response::error($message, HttpStatusCode::UNAUTHORIZED);
        });
    }

    /**
     * 注册禁止访问响应宏
     */
    protected static function registerForbiddenMacro(): void
    {
        Response::macro('forbidden', function (?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.forbidden', '禁止访问');
            }

            return Response::error($message, HttpStatusCode::FORBIDDEN);
        });
    }

    /**
     * 注册验证失败响应宏
     */
    protected static function registerValidationErrorMacro(): void
    {
        Response::macro('validationError', function (mixed $errors, ?string $message = null): JsonResponse {
            if ($message === null) {
                $message = config('api-response.messages.validation_error', '验证失败');
            }

            return Response::error($message, HttpStatusCode::UNPROCESSABLE_ENTITY, $errors);
        });
    }
}
