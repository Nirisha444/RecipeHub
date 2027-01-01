<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    /**
     * Display all recipes with search and category filtering.
     */
    public function index(Request $request)
    {
        // Start with all recipes.
        $query = Recipe::with(['user', 'category']);

        // Search recipes by title.
        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter recipes by category.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Retrieve matching recipes.
        $recipes = $query->latest()->get();

        // Retrieve active categories for the filter dropdown.
        $categories = Category::where('is_active', true)
                              ->orderBy('name')
                              ->get();

        return view('recipes.index', compact('recipes', 'categories'));
    }

    /**
     * Show the form for creating a recipe.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)
                              ->orderBy('name')
                              ->get();

        return view('recipes.create', compact('categories'));
    }

    /**
     * Store a new recipe.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'prep_time' => 'nullable|integer|min:0',
            'cook_time' => 'nullable|integer|min:0',
            'servings' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title'])
            . '-' . uniqid();

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('recipes', 'public');
        }

        unset($validated['image']);

        $recipe = Recipe::create($validated);

        return redirect()->route('recipes.show', $recipe->id)
            ->with('success', 'Recipe published successfully!');
    }

    /**
     * Display a single recipe.
     */
    public function show(string $id)
    {
        $recipe = Recipe::with(['user', 'category'])
                        ->findOrFail($id);

        return view('recipes.show', compact('recipe'));
    }

    /**
     * Show the form for editing a recipe.
     */
    public function edit(string $id)
    {
        $recipe = Recipe::findOrFail($id);

        // Only the owner or an admin can edit.
        abort_unless(
            auth()->id() === $recipe->user_id ||
            auth()->user()->role === 'admin',
            403
        );

        $categories = Category::where('is_active', true)
                              ->orderBy('name')
                              ->get();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    /**
     * Update an existing recipe.
     */
    public function update(Request $request, string $id)
    {
        $recipe = Recipe::findOrFail($id);

        // Check ownership.
        abort_unless(
            auth()->id() === $recipe->user_id ||
            auth()->user()->role === 'admin',
            403
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'prep_time' => 'nullable|integer|min:0',
            'cook_time' => 'nullable|integer|min:0',
            'servings' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title'])
            . '-' . $recipe->id;

        if ($request->hasFile('image')) {

            // Delete the previous image.
            if ($recipe->image_path) {
                Storage::disk('public')->delete($recipe->image_path);
            }

            // Store the new image.
            $validated['image_path'] = $request->file('image')
                ->store('recipes', 'public');
        }

        unset($validated['image']);

        $recipe->update($validated);

        return redirect()->route('recipes.show', $recipe->id)
            ->with('success', 'Recipe updated successfully!');
    }

    /**
     * Delete a recipe.
     */
    public function destroy(string $id)
    {
        $recipe = Recipe::findOrFail($id);

        // Check ownership.
        abort_unless(
            auth()->id() === $recipe->user_id ||
            auth()->user()->role === 'admin',
            403
        );

        // Delete the recipe image.
        if ($recipe->image_path) {
            Storage::disk('public')->delete($recipe->image_path);
        }

        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('success', 'Recipe deleted successfully!');
    }
}
