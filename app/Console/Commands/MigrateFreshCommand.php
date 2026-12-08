<?php

namespace App\Console\Commands;

use Illuminate\Database\Console\Migrations\FreshCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Throwable;

/**
 * Replaces the framework's "migrate:fresh" command.
 *
 * The framework only wipes the database when the migrations table exists, but
 * this application drops that table after every migration run. Without it, the
 * migrations would run against the existing tables and fail.
 */
#[AsCommand(name: 'migrate:fresh')]
class MigrateFreshCommand extends FreshCommand
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! $this->isProhibited(quiet: true)) {
            $this->ensureMigrationTableExists();
        }

        return parent::handle();
    }

    /**
     * Create the migrations table when it is missing, so the parent command
     * drops every existing table before migrating.
     *
     * A database that cannot be reached is left for the "migrate" command,
     * which reports it or offers to create it.
     */
    protected function ensureMigrationTableExists(): void
    {
        $this->migrator->usingConnection($this->input->getOption('database'), function (): void {
            try {
                $repositoryExists = $this->migrator->repositoryExists();
            } catch (Throwable) {
                return;
            }

            if (! $repositoryExists) {
                $this->migrator->getRepository()->createRepository();
            }
        });
    }
}
