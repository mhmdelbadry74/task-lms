<?php

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all categories in the admin panel', function () {
    $category = Category::factory()->create(['name' => 'Visible Category Name']);

    $this->actingAs(makeFilamentAdmin())
        ->get(CategoryResource::getUrl('index'))
        ->assertOk()
        ->assertSee('Visible Category Name');
});

it('allows an admin to open the create category page', function () {
    $this->actingAs(makeFilamentAdmin())
        ->get(CategoryResource::getUrl('create'))
        ->assertOk();
});

it('creates a category with valid data', function () {
    $category = Category::query()->create([
        'name' => 'Admin Created Category',
        'slug' => 'admin-created-category',
    ]);

    expect($category->exists)->toBeTrue()
        ->and($category->name)->toBe('Admin Created Category');
});

it('updates a category and persists changes', function () {
    $category = Category::factory()->create(['name' => 'Before']);

    $category->update(['name' => 'After']);

    expect($category->fresh()->name)->toBe('After');
});

it('allows an admin to open the edit category page', function () {
    $category = Category::factory()->create();

    $this->actingAs(makeFilamentAdmin())
        ->get(CategoryResource::getUrl('edit', ['record' => $category]))
        ->assertOk();
});
