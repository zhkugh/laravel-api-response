<?php

namespace PHPSTORM_META {

    override(
        \Illuminate\Support\Facades\Response::success(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::error(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::paginated(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::created(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::updated(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::deleted(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::notFound(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::unauthorized(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::forbidden(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \Illuminate\Support\Facades\Response::validationError(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    // 为 response() 辅助函数提供类型提示
    override(
        \response(),
        map([
            '' => \Illuminate\Routing\ResponseFactory::class,
        ])
    );

    // 为 response() 辅助函数的宏方法提供类型提示
    override(
        \response()->success(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->error(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->paginated(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->created(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->updated(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->deleted(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->notFound(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->unauthorized(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->forbidden(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );

    override(
        \response()->validationError(0),
        map([
            '' => \Illuminate\Http\JsonResponse::class,
        ])
    );
}
