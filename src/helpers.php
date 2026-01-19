<?php

if (! function_exists('api_response')) {
    /**
     * 获取响应实例的辅助函数
     *
     * @return \Illuminate\Contracts\Routing\ResponseFactory&\Illuminate\Http\Response
     */
    function api_response()
    {
        return response();
    }
}

if (false) {
    /**
     * IDE Helper: Response Factory with Macro Methods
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
    interface ResponseFactoryWithMacros
    {
    }
}
