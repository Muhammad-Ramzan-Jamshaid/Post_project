<?php

namespace App\Providers;

use App\Repositories\CollageRepository;
use App\Repositories\Interfaces\CollageRepositoryInterface;
use App\Repositories\Interfaces\PostRespositoryInterface;
use App\Repositories\Interfaces\StudentRepositoryInterface;
use App\Repositories\PostRepository;
use App\Repositories\StudentRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
        $this->app->bind(CollageRepositoryInterface::class, CollageRepository::class);
        $this->app->bind(PostRespositoryInterface::class,   PostRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

    }
}
