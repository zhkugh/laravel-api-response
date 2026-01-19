<?php

namespace Zhkugh\LaravelApiResponse;

use Illuminate\Support\ServiceProvider;

class ResponseMacroServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/api-response.php',
            'api-response'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 注册响应宏
        ResponseMacro::register();

        // 注册自定义异常处理器（如果配置中存在）
        $this->registerCustomExceptionHandlers();

        // 发布配置文件
        $this->publishes([
            __DIR__.'/../config/api-response.php' => config_path('api-response.php'),
        ], 'api-response-config');
    }

    /**
     * 注册自定义异常处理器
     */
    protected function registerCustomExceptionHandlers(): void
    {
        $customHandlers = config('api-response.custom_handlers', []);

        if (! empty($customHandlers) && is_array($customHandlers)) {
            ExceptionHandler::registerCustomHandlers($customHandlers);
        }
    }
}
