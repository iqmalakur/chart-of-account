<?php

use App\Models\Category;
use App\Models\MasterCoa;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\assertArrayHasKey;
use function PHPUnit\Framework\assertEquals;

function getTransactionCategory(): Category
{
  return Category::create([
    "name" => "test"
  ]);
}

function getTransactionMasterCoa(): MasterCoa
{
  $category = getTransactionCategory();

  return MasterCoa::create([
    "code" => "123",
    "name" => "test",
    "category_id" => $category->id,
  ]);
}

function getTransaction(): Transaction
{
  $masterCoa = getTransactionMasterCoa();

  return Transaction::create([
    "coa_code" => $masterCoa->code,
    "coa_name_snapshot" => $masterCoa->name,
    "category_name_snapshot" => $masterCoa->category->name,
    "description" => "test",
    "debit" => 1000,
    "credit" => 0,
    "date" => "2022-01-01",
  ]);
}

it('should success show transaction list page', function () {
  $masterCoa = getTransactionMasterCoa();

  DB::table('transactions')->insert([
    [
      "coa_code" => $masterCoa->code,
      "coa_name_snapshot" => $masterCoa->name,
      "category_name_snapshot" => $masterCoa->category->name,
      "description" => "test1",
      "debit" => 2000,
      "credit" => 0,
      "date" => "2022-01-01",
    ],
    [
      "coa_code" => $masterCoa->code,
      "coa_name_snapshot" => $masterCoa->name,
      "category_name_snapshot" => $masterCoa->category->name,
      "description" => "test2",
      "debit" => 1000,
      "credit" => 0,
      "date" => "2022-02-01",
    ],
    [
      "coa_code" => $masterCoa->code,
      "coa_name_snapshot" => $masterCoa->name,
      "category_name_snapshot" => $masterCoa->category->name,
      "description" => "test3",
      "debit" => 0,
      "credit" => 5000,
      "date" => "2022-03-01",
    ],
  ]);

  $response = $this
    ->get(route("transactions.index"))
    ->assertStatus(200)
    ->assertInertia(fn($page) => $page->component("transaction/Index"));

  assertArrayHasKey("transactions", $response->inertiaProps());
  assertEquals(3, count($response->inertiaProps()["transactions"]));
  assertEquals("test1", $response->inertiaProps()["transactions"][0]["description"]);
  assertEquals("test2", $response->inertiaProps()["transactions"][1]["description"]);
  assertEquals("test3", $response->inertiaProps()["transactions"][2]["description"]);
});

it('should success show transaction create page', function () {
  getTransactionMasterCoa();

  $response = $this
    ->get(route("transactions.create"))
    ->assertStatus(200)
    ->assertInertia(fn($page) => $page->component("transaction/Create"));

  assertArrayHasKey("masterCoas", $response->inertiaProps());
  assertEquals(1, count($response->inertiaProps()["masterCoas"]));
  assertEquals("123", $response->inertiaProps()["masterCoas"][0]["code"]);
  assertEquals("test", $response->inertiaProps()["masterCoas"][0]["category"]["name"]);
});

it('should success show transaction detail page', function () {
  $transaction = getTransaction();

  $response = $this
    ->get(route("transactions.show", $transaction->id))
    ->assertStatus(200)
    ->assertInertia(fn($page) => $page->component("transaction/Show"));

  assertArrayHasKey("transaction", $response->inertiaProps());
  assertEquals($transaction->id, $response->inertiaProps()["transaction"]["id"]);
  assertEquals($transaction->coa_code, $response->inertiaProps()["transaction"]["coa_code"]);
  assertEquals($transaction->coa_name_snapshot, $response->inertiaProps()["transaction"]["coa_name_snapshot"]);
  assertEquals($transaction->category_name_snapshot, $response->inertiaProps()["transaction"]["category_name_snapshot"]);
  assertEquals($transaction->description, $response->inertiaProps()["transaction"]["description"]);
  assertEquals($transaction->debit, $response->inertiaProps()["transaction"]["debit"]);
  assertEquals($transaction->credit, $response->inertiaProps()["transaction"]["credit"]);
  assertEquals($transaction->date, $response->inertiaProps()["transaction"]["date"]);
});

it('should fail show transaction detail page', function () {
  $this
    ->get(route("transactions.show", 0))
    ->assertStatus(404);
});

it('should success create new transaction', function () {
  $masterCoa = getTransactionMasterCoa();

  $body = [
    "coa_code" => $masterCoa->code,
    "description" => "test",
    "debit" => 2000,
    "credit" => 0,
  ];

  $this
    ->post(route("transactions.store"), $body)
    ->assertStatus(302)
    ->assertRedirect(route("transactions.index"))
    ->assertSessionHas('success');

  $this->assertDatabaseHas("transactions", [
    "coa_code" => $masterCoa->code,
    "coa_name_snapshot" => $masterCoa->name,
    "category_name_snapshot" => $masterCoa->category->name,
    "description" => "test",
    "debit" => 2000,
    "credit" => 0,
  ]);
});
