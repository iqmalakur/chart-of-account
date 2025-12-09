<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MasterCoa;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MasterCoaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $masterCoas = MasterCoa::all();
        return Inertia::render("mastercoa/Index", compact("masterCoas"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return Inertia::render("mastercoa/Create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $masterCoa = MasterCoa::create($request->validate(([
            "code" => "required|integer|size:3",
            "category_id" => "required|exists:categories,id",
            "name" => "required|string",
        ])));

        return redirect()
            ->route("mastercoa.index")
            ->with(
                "success",
                "Berhasil membuat Chart of Account baru dengan id {$masterCoa->id}"
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(MasterCoa $masterCoa)
    {
        return Inertia::render("mastercoa/Show", compact("masterCoa"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MasterCoa $masterCoa)
    {
        $categories = Category::all();
        return Inertia::render("mastercoa/Edit", compact("masterCoa", "categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MasterCoa $masterCoa)
    {
        $masterCoa->update($request->validate([
            "category_id" => "required|exists:categories,id",
            "name" => "required|string",
        ]));

        return redirect()
            ->route("mastercoa.index")
            ->with(
                "success",
                "Berhasil mengubah Chart of Account baru dengan id {$masterCoa->id}"
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MasterCoa $masterCoa)
    {
        $masterCoa->delete();
        return redirect()
            ->route("mastercoa.index")
            ->with(
                "success",
                "Berhasil menghapus Chart of Account baru dengan id {$masterCoa->id}"
            );
    }
}
