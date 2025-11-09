<?php

namespace App\Providers;

use App\Application\Export\ExportTodoInterface;
use App\Application\Queries\TodoFilterListQueryInterface;
use App\Application\UseCases\Todo\GetTodoList;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Http\Controllers\TodoExportController;
use App\Infrastructure\Export\CsvExportTodo;
use App\Infrastructure\Export\JsonExportTodo;
use App\Infrastructure\Queries\TodoFilterListQuery;
use App\Infrastructure\Repositories\TodoRepository;
use App\Infrastructure\Repositories\UserRepository;
use Carbon\FactoryImmutable;
use Illuminate\Foundation\Application;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;
use Psr\Clock\ClockInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ClockInterface::class, FactoryImmutable::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(TodoRepositoryInterface::class, TodoRepository::class);
        $this->app->bind(TodoFilterListQueryInterface::class, TodoFilterListQuery::class);

        $this->app->tag([
            JsonExportTodo::class,
            CsvExportTodo::class,
        ], 'export.todo');

        $this->app->bind(TodoExportController::class, function (Application $app) {
            return new TodoExportController(
                getTodoList: $app->make(GetTodoList::class),
                clock: $app->make(ClockInterface::class),
                exporters: $app->tagged('export.todo'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
