<?php

use App\Models\Category;
use App\Models\MasterCoa;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\assertArrayHasKey;
use function PHPUnit\Framework\assertEquals;

function getMasterCoa(): MasterCoa
{
    $category = Category::create([
        "name" => "test"
    ]);

    return MasterCoa::create([
        "code" => "123",
        "name" => "test",
        "category_id" => $category->id,
    ]);
}

it("should success show master coa list page", function () {
    $category = Category::create([
        "name" => "test"
    ]);

    DB::table("master_coas")->insert([
        ["code" => "123", "name" => "test1", "category_id" => $category->id],
        ["code" => "124", "name" => "test2", "category_id" => $category->id],
        ["code" => "125", "name" => "test3", "category_id" => $category->id],
    ]);

    $response = $this
        ->get(route("mastercoas.index"))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("mastercoa/Index"));

    assertArrayHasKey("masterCoas", $response->inertiaProps());
    assertEquals(3, count($response->inertiaProps()["masterCoas"]));
    assertEquals("123", $response->inertiaProps()["masterCoas"][0]["code"]);
    assertEquals("test", $response->inertiaProps()["masterCoas"][0]["category"]["name"]);
});

it("should success show master coa create page", function () {
    Category::create([
        "name" => "test"
    ]);

    $response = $this
        ->get(route("mastercoas.create"))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("mastercoa/Create"));

    assertArrayHasKey("categories", $response->inertiaProps());
    assertEquals(1, count($response->inertiaProps()["categories"]));
    assertEquals("test", $response->inertiaProps()["categories"][0]["name"]);
});

it("should success show master coa edit page", function () {
    $masterCoa = getMasterCoa();

    $response = $this
        ->get(route("mastercoas.edit", $masterCoa->code))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("mastercoa/Edit"));

    assertArrayHasKey("categories", $response->inertiaProps());
    assertEquals(1, count($response->inertiaProps()["categories"]));
    assertEquals("test", $response->inertiaProps()["categories"][0]["name"]);

    assertArrayHasKey("masterCoa", $response->inertiaProps());
    assertEquals($masterCoa->code, $response->inertiaProps()["masterCoa"]["code"]);
    assertEquals($masterCoa->name, $response->inertiaProps()["masterCoa"]["name"]);
    assertEquals($masterCoa->category_id, $response->inertiaProps()["masterCoa"]["category_id"]);
});

it("should fail show master coa edit page", function () {
    $this
        ->get(route("mastercoas.edit", "123"))
        ->assertStatus(404);
});

it("should success show master coa detail page", function () {
    $masterCoa = getMasterCoa();

    $response = $this
        ->get(route("mastercoas.show", $masterCoa->code))
        ->assertStatus(200)
        ->assertInertia(fn($page) => $page->component("mastercoa/Show"));

    assertArrayHasKey("masterCoa", $response->inertiaProps());
    assertEquals($masterCoa->code, $response->inertiaProps()["masterCoa"]["code"]);
    assertEquals($masterCoa->name, $response->inertiaProps()["masterCoa"]["name"]);
    assertEquals($masterCoa->category->id, $response->inertiaProps()["masterCoa"]["category"]["id"]);
    assertEquals($masterCoa->category->name, $response->inertiaProps()["masterCoa"]["category"]["name"]);
});

it("should fail show master coa detail page", function () {
    $this
        ->get(route("mastercoas.show", "123"))
        ->assertStatus(404);
});

it("should success create master coa", function () {
    $category = Category::create([
        "name" => "test"
    ]);

    $body = [
        "code" => "123",
        "name" => "test",
        "category_id" => $category->id,
    ];

    $this
        ->post(route("mastercoas.store"), $body)
        ->assertRedirect(route("mastercoas.index"))
        ->assertSessionHas("success");

    $this->assertDatabaseHas("master_coas", $body);
});

it("should success update master coa", function () {
    $masterCoa = getMasterCoa();

    $body = [
        "name" => "testupdate",
        "category_id" => $masterCoa->category_id,
    ];

    $this
        ->put(route("mastercoas.update", $masterCoa->code), $body)
        ->assertRedirect(route("mastercoas.index"))
        ->assertSessionHas("success");

    $this->assertDatabaseHas("master_coas", [
        "code" => $masterCoa->code,
        "name" => $body["name"],
        "category_id" => $body["category_id"],
    ]);
});

it("should success delete master coa", function () {
    $masterCoa = getMasterCoa();

    $this
        ->delete(route('mastercoas.destroy', $masterCoa->code))
        ->assertRedirect(route('mastercoas.index'))
        ->assertSessionHas("success");

    $this->assertDatabaseMissing("master_coas", [
        "code" => $masterCoa->code,
    ]);
});
