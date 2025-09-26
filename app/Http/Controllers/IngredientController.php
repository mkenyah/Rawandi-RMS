<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    // ✅ Show create ingredient form
    public function create()
    {
        return view('admin.create_ingridients');
    }

    // ✅ Store ingredient
    public function store(Request $request)
    {
        $request->validate([
            'ingredient_name' => 'required|string|max:255',
            'quantity'        => 'required|numeric|min:0',
            'cost'            => 'required|numeric|min:0',
        ]);

        Ingredient::create($request->only('ingredient_name', 'quantity', 'cost'));

        return redirect()->back()->with('success', 'Ingredient added successfully.');
    }

    // ✅ Show edit form
    public function edit($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        return view('admin.edit_ingridients', compact('ingredient'));
    }

    // ✅ Update ingredient
    public function update(Request $request, $id)
    {
        $request->validate([
            'ingredient_name' => 'required|string|max:255',
            'quantity'        => 'required|numeric|min:0',
            'cost'            => 'required|numeric|min:0',
        ]);

        $ingredient = Ingredient::findOrFail($id);
        $ingredient->update($request->only('ingredient_name', 'quantity', 'cost'));

        // Redirect to table (list of categories/ingredients)
        return redirect()->route('ingredients.index')->with('success', 'Ingredient updated successfully.');
    }

    // ✅ Delete ingredient
    public function destroy($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $ingredient->delete();

        return redirect()->route('ingredients.index')->with('success', 'Ingredient deleted successfully.');
    }

    // ✅ Show ingredients table
    public function index()
    {
        $ingredients = Ingredient::paginate(10);
        return view('admin.show_ingridients', compact('ingredients'));
    }
}
