<?php

namespace App\Http\Controllers;

use App\Models\Drink;
use Illuminate\Http\Request;

class DrinkController extends Controller
{
    public function create()
    {
        return view('admin.create_drinks');
    }

    public function index()
{
    $drinks = Drink::all();
    return view('admin.show_drinks', compact('drinks'));
}


    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        Drink::create($request->only('name', 'description', 'quantity', 'price'));

        return redirect()->back()->with('success', 'Drink added successfully.');
    }

    public function edit($id)
    {
        $drink = Drink::findOrFail($id);
        return view('admin.edit_drinks', compact('drink'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        $drink = Drink::findOrFail($id);
        $drink->update($request->only('name', 'description', 'quantity', 'price'));

        return redirect()->route('drinks.index')->with('success', 'Drink updated successfully.');
    }

    public function destroy($id)
    {
        $drink = Drink::findOrFail($id);
        $drink->delete();

        return redirect()->route('drinks.index')->with('success', 'Drink deleted successfully.');
    }
}
