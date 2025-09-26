<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Role;
use App\Models\User;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CommunitiesController extends Controller
{
    public function warehouse(){
        $magasins = Magasin::all();
        $role = Role::where('name', 'Gestionnaire')->first();
        $users = User::where('role_id', $role->id)->get();
        return view('communities.magasins.index', compact('magasins', 'users'));
    }
    public function storeMagasin(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255|unique:magasins,name',
            'location' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'manager_id' => 'required|exists:users,id',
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
            $file->move(public_path('images/products'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($magasin->image && file_exists(public_path('images/magasins/' . $magasin->image))) {
                unlink(public_path('images/magasins/' . $magasin->image));
            }

            $magasin->image = $imageName;
        }
        $magasin->save();

        return redirect()->back()->with('success', 'Magasin ajouté avec succès.');
    }

    public function updateMagasin(Request $request, $id)
    {
        $magasin = Magasin::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:magasins,name,' . $magasin->id,
            'location' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'manager_id' => 'required|exists:users,id',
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
            $file->move(public_path('images/products'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($magasin->image && file_exists(public_path('images/magasins/' . $magasin->image))) {
                unlink(public_path('images/magasins/' . $magasin->image));
            }

            $magasin->image = $imageName;
        }
        $magasin->save();

        return redirect()->back()->with('success', 'Magasin mis à jour.');
    }

    public function destroyMagasin($id)
    {
        $magasin = Magasin::findOrFail($id);
        try {
            $magasin->update(['status' => $magasin->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut du magasin mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }

    public function suppliers(){

        $user = Auth::user();
        $userRole = $user->role->name;

        $magasins = Magasin::where('status', '1')->get();
        $fournisseursQuery = Fournisseur::where('status', '1');
        if ($userRole !== 'Administrateur') {
            $fournisseursQuery->where('magasin_id', $user->magasin_id);
        }

        $fournisseurs = $fournisseursQuery->get();
        
        return view('communities.fournisseurs.index' , compact('fournisseurs', 'magasins'));
    }
    public function storeFournisseur(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:fournisseurs,name,',
            'email' => 'nullable|email|max:255|unique:fournisseurs,email,',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'phone' => 'required',
            'address' => 'nullable|string|max:100',
        ]);
        

        $fournisseur = Fournisseur::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'magasin_id' => $request->magasin_id ?? Auth::user()->magasin->id,
        ]);
       
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/fournisseurs'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($fournisseur->photo && file_exists(public_path('images/fournisseurs/' . $fournisseur->image))) {
                unlink(public_path('images/fournisseurs/' . $fournisseur->photo));
            }

            $fournisseur->photo = $imageName;
        }
        $fournisseur->save();

        return redirect()->back()->with('success', 'Fournisseur créée avec succès.');
    }

    public function updateFournisseur(Request $request, $id)
    {
        //dd($request->all());
        $fournisseur = Fournisseur::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:fournisseurs,name,' . $fournisseur->id,
            'email' => 'nullable|email|max:255|unique:fournisseurs,email,' . $fournisseur->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'phone' => 'required',
            'address' => 'nullable|string|max:100',
        ]);


        $fournisseur->update([
           'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'magasin_id' => $request->magasin_id ?? Auth::user()->magasin->id,
        ]);
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/fournisseurs'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($fournisseur->photo && file_exists(public_path('images/fournisseurs/' . $fournisseur->image))) {
                unlink(public_path('images/fournisseurs/' . $fournisseur->photo));
            }

            $fournisseur->photo = $imageName;
        }
        $fournisseur->save();

        return redirect()->back()->with('success', 'Fournisseur mise à jour avec succès.');
    }

    public function destroyFournisseur($id)
    {
        $fournisseur = Fournisseur::findOrFail($id);
        try {
            $fournisseur->update(['status' => $fournisseur->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut du fournisseur mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}
