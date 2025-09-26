<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::where('status', '1')->get();
        return view('inventory.brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:0,1',
        ]);
        

        $brand = Brand::create([
            'name' => $request->name,
            'status' => $request->status,
        ]);
      
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/brands'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($brand->logo && file_exists(public_path('images/brands/' . $brand->logo))) {
                unlink(public_path('images/brands/' . $brand->logo));
            }

            $brand->logo = $imageName;
        }
        $brand->save();

        return redirect()->back()->with('success', 'Catégorie créée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $brand = brand::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:0,1',
        ]);


        $brand->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/brands'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($brand->logo && file_exists(public_path('images/brands/' . $brand->logo))) {
                unlink(public_path('images/brands/' . $brand->logo));
            }

            $brand->logo = $imageName;
        }
        $brand->save();

        return redirect()->back()->with('success', 'Marque mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $brand = brand::findOrFail($id);
        try {
            $brand->update(['status' => $brand->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut de la marque mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}
