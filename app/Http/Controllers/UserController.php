<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    public function index(){
        $magasins = Magasin::where('status', '1')->get();
        $roles = Role::get();
        $users =  User::with('magasin', 'role')->where('status', '1')->get();
        return view('users.index', compact('users', 'roles', 'magasins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20|unique:users,telephone',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'role_id' => 'required|exists:roles,id',
            'magasin_id' => 'nullable|exists:magasins,id',
        ]);
    
        // Génération du code unique
        $userCount = User::count() + 1;
        $code = strtoupper(substr($request->nom, 0, 1)) . 
                strtoupper(substr($request->prenom, 0, 1)) . 
                substr($request->telephone, 0, 2) . 
                sprintf('%04d', $userCount);
    
        // Création de l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'magasin_id' => $request->magasin_id ?? null,
            'role_id' => $request->role_id,
            'password' => bcrypt($request->password),
        ]);
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/img/profiles'), $imageName);
            $user->avatar = $imageName;
        }
        $user->code = $code;
        $user->save();

        return redirect()->back()->with('success', 'Utilisateur créée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20|unique:users,telephone,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'role_id' => 'required|exists:roles,id',
            'magasin_id' => 'nullable|exists:magasins,id',
        ]);

        // Mise à jour des informations de l'utilisateur
        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'magasin_id' => $request->magasin_id ?? null,
            'role_id' => $request->role_id,
            'password' => $request->filled('password') ? bcrypt($request->password) : $user->password,
        ]);

        // Gestion de l'avatar
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/img/profiles'), $imageName);
            
            // Supprime l'ancien avatar si existant
            if ($user->avatar && file_exists(public_path('assets/img/profiles/' . $user->avatar))) {
                unlink(public_path('assets/img/profiles/' . $user->avatar));
            }

            $user->avatar = $imageName;
        }

        $user->save();

        return redirect()->back()->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function updateCategorie(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'role_id' => 'required|exists:roles,id',
            'magasin_id' => 'required|exists:magasins,id',
        ]);
        $user->update([
            'name' => $request->nom,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'magasin_id' => $request->magasin_id,
            'role_id' => $request->role_id,
        ]);
        
        $destination = 'assets/img/profiles/'.$user->image;
        if($request->hasFile('image'))
        {
            if (File::exists($destination)) {
                File::delete($destination);
            }
            
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = time().'.'.$extension;
            $user->image = $imageName;
            $file->move('assets/img/profiles', $imageName);
        }
        if($request->password){
            $user->password = $request->password;
        }
        $user->save();

        return redirect()->back()->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        try {
            $user->update(['status' => $user->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Utilisateur mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
    public function debloque($id)
    {
        $user = User::findOrFail($id);
        try {
            $user->update(['status' => $user->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Utilisateur débloqué.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
    public function deleteAccount(){
        $magasins = Magasin::where('status', '1')->get();
        $roles = Role::get();
        $users =  User::with('magasin', 'role')->where('status', '0')->get();
        return view('users.locked', compact('users', 'roles', 'magasins'));
    }
}
