<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;

class ChefMenuController extends Controller
{
    //
    public function index()
    {
        $menuItems = MenuItem::all();
        return view('chef.chef_menuItem', compact('menuItems'));
    }
}
