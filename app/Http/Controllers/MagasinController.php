<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MagasinController extends Controller
{
    public function index()
    {
        $magasins = Magasin::where('status', '1')->get();
        return view('communities.magasins.warehouse', compact('magasins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:magasins,name,',
            'location' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'manager_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        

        $magasin = Magasin::create([
            'name' => $request->name,
            'location' => $request->location,
            'contact' => $request->contact,
            'manager_id' => $request->manager_id,
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/magasins'), $imageName);
            $magasin->image = $imageName;
        }
        $magasin->save();

        return redirect()->back()->with('success', 'Catégorie créée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $magasin = Magasin::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:magasins,name,' . $magasin->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'location' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'manager_id' => 'required',
        ]);


        $magasin->update([
            'name' => $request->name,
            'location' => $request->location,
            'contact' => $request->contact,
            'manager_id' => $request->manager_id,
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/magasins'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($magasin->image && file_exists(public_path('images/magasins/' . $magasin->image))) {
                unlink(public_path('images/magasins/' . $magasin->image));
            }

            $magasin->image = $imageName;
        }
        $magasin->save();

        return redirect()->back()->with('success', 'Magasin mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $magasin = magasin::findOrFail($id);
        try {
            $magasin->update(['status' => $magasin->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut du magasin mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}
