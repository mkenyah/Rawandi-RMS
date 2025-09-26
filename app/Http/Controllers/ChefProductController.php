<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ChefProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('chef.chef_products', compact('products'));
    }

    public function useProduct(Request $request, $id)
    {
        $request->validate([
            'quantity_used' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        if ($request->quantity_used > $product->stock_quantity) {
            return back()->with('error', 'Quantity used exceeds available stock!');
        }

        $product->stock_quantity -= $request->quantity_used;
        $product->save();

        return back()->with('success', 'Quantity used updated successfully!');
    }
}
