<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoriesController extends Controller
{
    // ✅ Show create form
    public function create()
    {
        return view('admin.create_categories');
    }

      public function index()
    {
        $categories = Category::all();
        return view('admin.show_categories', compact('categories'));
    }

    // ✅ Store new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    // ✅ Show edit form
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_categories', compact('category'));
    }

    // ✅ Update category
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

       return redirect()
        ->route('categories.index')
        ->with('success', 'Category updated successfully!');
    }

    // ✅ Delete category
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}
