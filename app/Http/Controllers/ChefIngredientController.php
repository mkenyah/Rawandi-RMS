<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient; // ✅ use correct model name

class ChefIngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::all(); // ✅ changed
        return view('chef.chef_ingridients', compact('ingredients'));
    }

    public function updateQuantities(Request $request)
    {
        foreach ($request->used as $id => $usedQty) {
            $ingredient = Ingredient::find($id); // ✅ changed
            if ($ingredient && $usedQty > 0) {
                $newQty = max($ingredient->quantity - $usedQty, 0); // prevent negative stock
                $ingredient->update(['quantity' => $newQty]);
            }
        }

        return redirect()->back()->with('success', 'Ingredients updated successfully!');
    }
}
