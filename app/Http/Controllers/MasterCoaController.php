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
        $masterCoas = MasterCoa::with("category")->get();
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
            "code" => "required|size:3",
            "category_id" => "required|exists:categories,id",
            "name" => "required|string",
        ])));

        return redirect()
            ->route("mastercoas.index")
            ->with(
                "success",
                "Berhasil membuat Chart of Account baru dengan code {$masterCoa->code}"
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $code)
    {
        $masterCoa = MasterCoa::with("category")->find($code);

        if (!$masterCoa) {
            abort(404);
        }

        return Inertia::render("mastercoa/Show", compact("masterCoa"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $code)
    {
        $masterCoa = MasterCoa::find($code);

        if (!$masterCoa) {
            abort(404);
        }

        $categories = Category::all();

        return Inertia::render("mastercoa/Edit", compact("masterCoa", "categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $code)
    {
        $masterCoa = MasterCoa::find($code);

        $masterCoa->update($request->validate([
            "category_id" => "required|exists:categories,id",
            "name" => "required|string",
        ]));

        return redirect()
            ->route("mastercoas.index")
            ->with(
                "success",
                "Berhasil mengubah Chart of Account baru dengan code {$masterCoa->code}"
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $code)
    {
        $masterCoa = MasterCoa::find($code);
        $masterCoa->delete();

        return redirect()
            ->route("mastercoas.index")
            ->with(
                "success",
                "Berhasil menghapus Chart of Account baru dengan code {$masterCoa->code}"
            );
    }
}
