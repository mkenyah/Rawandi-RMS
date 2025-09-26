<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;

class MenuItemController extends Controller
{
    // ✅ Show all menu items (with pagination)
  public function index()
{
    $items = MenuItem::paginate(10);
    return view('admin.show_menu_items', compact('items'));
}


    // ✅ Show the create menu item form
    public function create()
    {
        return view('admin.create_menu_items');
    }

    // ✅ Store menu item
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
        ]);

        MenuItem::create($request->only('name', 'description', 'price'));

        return redirect()->route('menu_items.index')->with('success', 'Menu item added successfully.');
    }

    // ✅ Show edit form
    public function edit($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        return view('admin.edit_menu_items', compact('menuItem'));
    }

    // ✅ Update menu item
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
        ]);

        $menuItem = MenuItem::findOrFail($id);
        $menuItem->update($request->only('name', 'description', 'price'));

        return redirect()->route('menu_items.index')->with('success', 'Menu item updated successfully.');
    }

    // ✅ Delete menu item
    public function destroy($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();

        return redirect()->route('menu_items.index')->with('success', 'Menu item deleted successfully.');
    }
}
