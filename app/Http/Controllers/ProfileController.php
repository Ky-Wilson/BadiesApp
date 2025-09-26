<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    
    // Affiche le profil de l'utilisateur
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    // Affiche les réglages de l'utilisateur
    public function settings()
    {
        $settings = Settings::get();
        return view('settings.index', compact('settings'));
    }

    public function updatePersonalInfo(Request $request)
    {
        //dd($request->all());
        $user = Auth::user();

        // Validation
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Mise à jour des données
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->telephone = $request->telephone;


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

        return redirect()->back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Vérification du mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        // Mise à jour du mot de passe
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Mot de passe mis à jour avec succès.');
    }
}
