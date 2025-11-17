<?php
// app/Providers/AttendanceAIServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\AttendanceAIService;

class AttendanceAIServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(AttendanceAIService::class, function ($app) {
            return new AttendanceAIService();
        });

        $this->mergeConfigFrom(
            __DIR__.'/../../config/attendance-ai.php',
            'attendance-ai'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../../config/attendance-ai.php' => config_path('attendance-ai.php'),
        ], 'attendance-ai-config');

        $this->publishes([
            __DIR__.'/../../database/migrations' => database_path('migrations'),
        ], 'attendance-ai-migrations');

        $this->publishes([
            __DIR__.'/../../resources/views/attendance' => resource_path('views/attendance'),
        ], 'attendance-ai-views');
    }
}
