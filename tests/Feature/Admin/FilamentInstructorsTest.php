<?php

use App\Filament\Resources\Instructors\InstructorResource;
use App\Models\Instructor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all instructors in the admin panel', function () {
    $instructor = Instructor::factory()->create(['name' => 'Visible Instructor Name']);

    $this->actingAs(makeFilamentAdmin())
        ->get(InstructorResource::getUrl('index'))
        ->assertOk()
        ->assertSee('Visible Instructor Name');
});

it('allows an admin to open the create instructor page', function () {
    $this->actingAs(makeFilamentAdmin())
        ->get(InstructorResource::getUrl('create'))
        ->assertOk();
});

it('creates an instructor with valid data', function () {
    $instructor = Instructor::query()->create([
        'name' => 'Admin Created Instructor',
        'avatar' => null,
        'bio' => 'Bio for testing.',
        'website' => null,
    ]);

    expect($instructor->exists)->toBeTrue()
        ->and($instructor->name)->toBe('Admin Created Instructor');
});

it('updates an instructor and persists changes', function () {
    $instructor = Instructor::factory()->create(['name' => 'Before']);

    $instructor->update(['name' => 'After']);

    expect($instructor->fresh()->name)->toBe('After');
});

it('allows an admin to open the edit instructor page', function () {
    $instructor = Instructor::factory()->create();

    $this->actingAs(makeFilamentAdmin())
        ->get(InstructorResource::getUrl('edit', ['record' => $instructor]))
        ->assertOk();
});
