<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return Inertia::render("category/Index", compact("categories"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render("category/Create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = Category::create($request->validate([
            "name" => "required|min:3",
        ]));

        return redirect()
            ->route("categories.index")
            ->with("success", "Berhasil membuat kategori baru dengan id {$category->id}");
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return Inertia::render("category/Show", compact("category"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return Inertia::render("category/Edit", compact("category"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            "name" => "required|min:3",
        ]));

        return redirect()
            ->route("categories.index")
            ->with("success", "Berhasil mengubah kategori dengan id {$category->id}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];

            if ($errorCode == 1451) {
                // 1451 = Cannot delete or update a parent row
                return redirect()
                    ->route("categories.index")
                    ->with('error', 'Data tidak dapat dihapus karena masih dipakai oleh data lain.');
            }

            throw $e;
        }

        return redirect()
            ->route("categories.index")
            ->with("success", "Berhasil menghapus kategori dengan id {$category->id}");
    }
}
