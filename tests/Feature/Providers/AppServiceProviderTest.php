<?php

use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Migrations\Migrator;

test('the migrations table is dropped once a migration run finishes', function () {
    $repository = app(Migrator::class)->getRepository();
    $repository->createRepository();

    event(new MigrationsEnded('up'));

    expect($repository->repositoryExists())->toBeFalse();
});
