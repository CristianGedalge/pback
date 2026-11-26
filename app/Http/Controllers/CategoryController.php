<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::withCount('products')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return response()->json($category->loadCount('products'), 201);
    }

    public function show(Category $category)
    {
        return $category->loadCount('products');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return $category->loadCount('products');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return response()->json(['message' => 'Esta categoría tiene productos. Reasígnalos o elimínalos primero.'], 409);
        }
        $category->delete();

        return response()->noContent();
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('categories')->ignore($category)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
