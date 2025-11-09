<?php

namespace App\Providers;

use App\Application\Queries\TodoFilterListQueryInterface;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Infrastructure\Queries\TodoFilterListQuery;
use App\Infrastructure\Repositories\TodoRepository;
use App\Infrastructure\Repositories\UserRepository;
use Carbon\FactoryImmutable;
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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
