<?php

use App\Models\User;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature', 'Unit');

function makeFilamentAdmin(): User
{
    return User::factory()->admin()->create();
}
