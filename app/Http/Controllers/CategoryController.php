<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display all active categories.
     */
    public function index()
    {
        $categories = Category::where('is_active', true)
                              ->latest()
                              ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a category.
     */
    public function create()
    {
        //
    }

    /**
     * Store a new category.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display a category.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the edit category form.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update a category.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Delete a category.
     */
    public function destroy(string $id)
    {
        //
    }
}
