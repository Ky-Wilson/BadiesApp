<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::all();
        return view('inventory.units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:units,name,',
            'short_name' => 'required|string|max:255|unique:units,short_name,',
        ]);
        

        $unit = Unit::create([
            'name' => $request->name,
            'short_name' => $request->short_name,
        ]);

        return redirect()->back()->with('success', 'Unité créée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:units,name,' . $unit->id,
            'short_name' => 'required|string|max:255|unique:units,short_name,' . $unit->id,
        ]);


        $unit->update([
            'name' => $request->name,
            'short_name' => $request->short_name,
        ]);

        return redirect()->back()->with('success', 'Unité mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $unit = unit::findOrFail($id);
        try {
            $unit->update(['status' => $unit->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut de unité mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}
