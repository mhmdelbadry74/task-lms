<?php

use App\Filament\Resources\Levels\LevelResource;
use App\Models\Level;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all levels in the admin panel', function () {
    $level = Level::factory()->create(['name' => 'Visible Level Name']);

    $this->actingAs(makeFilamentAdmin())
        ->get(LevelResource::getUrl('index'))
        ->assertOk()
        ->assertSee('Visible Level Name');
});

it('allows an admin to open the create level page', function () {
    $this->actingAs(makeFilamentAdmin())
        ->get(LevelResource::getUrl('create'))
        ->assertOk();
});

it('creates a level with valid data', function () {
    $level = Level::query()->create([
        'name' => 'Admin Created Level',
        'color' => 'green',
    ]);

    expect($level->exists)->toBeTrue()
        ->and($level->name)->toBe('Admin Created Level');
});

it('updates a level and persists changes', function () {
    $level = Level::factory()->create(['name' => 'Before']);

    $level->update(['name' => 'After']);

    expect($level->fresh()->name)->toBe('After');
});

it('allows an admin to open the edit level page', function () {
    $level = Level::factory()->create();

    $this->actingAs(makeFilamentAdmin())
        ->get(LevelResource::getUrl('edit', ['record' => $level]))
        ->assertOk();
});
