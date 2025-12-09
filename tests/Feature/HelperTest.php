<?php

use App\Models\Category;
use App\Models\MasterCoa;
use App\Models\Transaction;

function getCategory(): Category
{
  return Category::create([
    "name" => "test"
  ]);
}

function getMasterCoa(): MasterCoa
{
  $category = getCategory();

  return MasterCoa::create([
    "code" => "123",
    "name" => "test",
    "category_id" => $category->id,
  ]);
}

function getTransaction(): Transaction
{
  $masterCoa = getMasterCoa();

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
