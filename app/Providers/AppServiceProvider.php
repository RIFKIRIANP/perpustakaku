<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai gaya Bootstrap 5
        Paginator::useBootstrapFive();

        // Authorization (Gate): hanya admin yang boleh menghapus data
        Gate::define('hapus-data', fn (User $user) => $user->isAdmin());
    }
}
