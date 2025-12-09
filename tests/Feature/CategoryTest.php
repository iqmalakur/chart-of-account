<?php

use App\Models\Category;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\assertArrayHasKey;
use function PHPUnit\Framework\assertEquals;

function getCategory(): Category
{
    return Category::create([
        "name" => "test",
    ]);
}

it("should success show category list page", function () {
    DB::table("categories")->insert([
        ["name" => "test1"],
        ["name" => "test2"],
        ["name" => "test3"],
    ]);

    $response = $this
        ->get(route("categories.index"))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("category/Index"));

    assertArrayHasKey("categories", $response->inertiaProps());
    assertEquals(3, count($response->inertiaProps()["categories"]));
    assertEquals("test1", $response->inertiaProps()["categories"][0]["name"]);
});

it("should success show category create page", function () {
    $this
        ->get(route("categories.create"))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("category/Create"));
});

it("should success show category edit page", function () {
    $category = getCategory();

    $response = $this
        ->get(route("categories.edit", $category))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("category/Edit"));

    assertArrayHasKey("category", $response->inertiaProps());
    assertEquals($category->id, $response->inertiaProps()["category"]["id"]);
});

it("should fail show category edit page", function () {
    $this
        ->get(route("categories.edit", 0))
        ->assertStatus(404);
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
