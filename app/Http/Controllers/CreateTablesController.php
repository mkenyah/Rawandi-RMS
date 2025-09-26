<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;

class CreateTablesController extends Controller
{
    // ----------------------------
    // LIST TABLES (DataTables frontend pagination)
    // ----------------------------
    public function index()
    {
        $tables = Table::all(); // ⚡ return all, DataTables handles pagination
        return view('admin.show_tables', compact('tables'));
    }

    // ----------------------------
    // CREATE TABLE
    // ----------------------------
    public function create()
    {
        return view('admin.create_tables');
    }

    // ----------------------------
    // STORE TABLE
    // ----------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|integer|unique:tables,table_number',
            'capacity'     => 'required|integer|min:1',
            'status'       => 'required|in:available,reserved,occupied'
        ]);

        Table::create($validated);

        return redirect()
            ->route('tables.create')
            ->with('success', 'Table added successfully!');
    }

    // ----------------------------
    // EDIT TABLE
    // ----------------------------
    public function edit($id)
    {
        $table = Table::findOrFail($id);
        return view('admin.edit_tables', compact('table'));
    }

    // ----------------------------
    // UPDATE TABLE
    // ----------------------------
    public function update(Request $request, $id)
    {
        $table = Table::findOrFail($id);

        $validated = $request->validate([
            'table_number' => ['required', 'integer', "unique:tables,table_number,{$id}"],
            'capacity'     => ['required', 'integer', 'min:1'],
            'status'       => ['required', 'in:available,reserved,occupied'],
        ]);

        $table->update($validated);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Table updated successfully.');
    }

    // ----------------------------
    // DELETE TABLE
    // ----------------------------
    public function destroy($id)
    {
        $table = Table::findOrFail($id);
        $table->delete();

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Table deleted successfully.');
    }
}
