<?php

namespace Zhkugh\LaravelApiResponse;

/**
 * HTTP 状态码常量
 */
class HttpStatusCode
{
    // 2xx Success
    public const OK = 200;

    public const CREATED = 201;

    public const ACCEPTED = 202;

    public const NO_CONTENT = 204;

    // 4xx Client Error
    public const BAD_REQUEST = 400;

    public const UNAUTHORIZED = 401;

    public const FORBIDDEN = 403;

    public const NOT_FOUND = 404;

    public const METHOD_NOT_ALLOWED = 405;

    public const UNPROCESSABLE_ENTITY = 422;

    public const TOO_MANY_REQUESTS = 429;

    // 5xx Server Error
    public const INTERNAL_SERVER_ERROR = 500;

    public const SERVICE_UNAVAILABLE = 503;
}
