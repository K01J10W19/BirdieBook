<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('migrate:fresh rebuilds empty tables when the migrations table is missing', function () {
    // "db:wipe" disconnects mid-run, which would roll back the test transaction, so this test leaves it.
    DB::rollBack();
    Schema::dropIfExists('migrations');
    User::factory()->create();

    $this->artisan('migrate:fresh')->assertSuccessful();

    $this->assertDatabaseEmpty('users');
    expect(Schema::hasTable('migrations'))->toBeFalse();
});

test('migrate:fresh changes nothing when destructive commands are prohibited', function () {
    DB::prohibitDestructiveCommands();
    Schema::dropIfExists('migrations');
    $user = User::factory()->create();

    $this->artisan('migrate:fresh')->assertFailed();

    $this->assertModelExists($user);
    expect(Schema::hasTable('migrations'))->toBeFalse();
});
