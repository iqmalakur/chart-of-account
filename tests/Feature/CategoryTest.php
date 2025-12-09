<?php

use App\Models\Category;

function getCategory(): Category
{
    return Category::create([
        "name" => "test",
    ]);
}

it("should success show categories list page", function () {
    $this
        ->get(route("categories.index"))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("category/Index"));
});

it("should success show create page", function () {
    $this
        ->get(route("categories.create"))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("category/Create"));
});

it("should success show edit page", function () {
    $category = getCategory();
    $this
        ->get(route("categories.edit", $category))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("category/Edit"));
});

it("should success create new category", function () {
    $body = ["name" => "testcreate"];

    $this
        ->post(route("categories.store"), $body)
        ->assertRedirect(route("categories.index"));

    $this->assertDatabaseHas("categories", $body);
});

it("should success update category", function () {
    $category = getCategory();
    $body = ["name" => "testupdate"];

    $this
        ->put(route("categories.update", $category), $body)
        ->assertRedirect(route("categories.index"));

    $this->assertDatabaseHas("categories", [
        "id" => $category->id,
        "name" => $body["name"],
    ]);
});

it("should success delete category", function () {
    $category = getCategory();

    $this
        ->delete(route('categories.destroy', $category->id))
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('categories', ["id" => $category->id]);
});
