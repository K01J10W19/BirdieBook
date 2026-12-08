<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->dropMigrationTableAfterMigrating();
    }

    /**
     * Drop Laravel's migration bookkeeping table when a migration run finishes,
     * so the database holds only the application's own tables.
     *
     * Without that table, "migrate" and "migrate:rollback" cannot tell which
     * migrations have run, so schema changes are applied with "migrate:fresh".
     */
    protected function dropMigrationTableAfterMigrating(): void
    {
        Event::listen(function (MigrationsEnded $event): void {
            $repository = $this->app->make(Migrator::class)->getRepository();

            if ($repository->repositoryExists()) {
                $repository->deleteRepository();
            }
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
