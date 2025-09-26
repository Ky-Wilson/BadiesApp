<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function storeCategorie(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:0,1',
        ]);
        

        $category = Category::create([
            'name' => $request->name,
            'magasin_id' => $request->magasin_id ?? Auth::user()->magasin->id,
            'status' => $request->status,
        ]);
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/categories'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($category->image && file_exists(public_path('images/categories/' . $category->image))) {
                unlink(public_path('images/categories/' . $category->image));
            }

            $category->image = $imageName;
        }
        $category->save();

        return redirect()->back()->with('success', 'Catégorie créée avec succès.');
    }

    public function updateCategorie(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:0,1',
        ]);


        $category->update([
            'name' => $request->name,
            'magasin_id' => $request->magasin_id ?? Auth::user()->magasin->id,
            'status' => $request->status,
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/categories'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($category->image && file_exists(public_path('images/categories/' . $category->image))) {
                unlink(public_path('images/categories/' . $category->image));
            }

            $category->image = $imageName;
        }
        $category->save();

        return redirect()->back()->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroyCategorie($id)
    {
        $category = Category::findOrFail($id);
        try {
            $category->update(['status' => $category->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut de la catégorie mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}
