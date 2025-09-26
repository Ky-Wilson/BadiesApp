<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::where('status', '1')->get();

        return view('roles.index' , compact('roles'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,',
        ]);
        

        $role = Role::create([
            'name' => $request->name,
        ]);
        

        return redirect()->back()->with('success', 'Rôle créé avec succès.');
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
        ]);


        $role->update([
            'name' => $request->name,
        ]);
        
    
        return redirect()->back()->with('success', 'Rôle mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        try {
            $role->update(['status' => $role->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut du role mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}
