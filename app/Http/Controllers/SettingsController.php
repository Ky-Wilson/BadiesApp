<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function update(Request $request){

        $settings = Settings::find(1);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/img'), $imageName);
            
            // Supprime l'ancien logo si existant
            if ($settings->logo && file_exists(public_path('assets/img' . $settings->logo))) {
                unlink(public_path('assets/img/' . $settings->logo));
            }

            $settings->logo = $imageName;
        }
        $settings->no_telephone = $request->input('no_telephone');
        $settings->no_telephone2 = $request->input('no_telephone2') ?? null;
        $settings->email = $request->input('email');
        $settings->email2 = $request->input('email2');

        $settings->horaires = $request->input('horaires');
        $settings->adresse = $request->input('adresse');
        $settings->adresse2 = $request->input('adresse2');
        $settings->message = $request->input('message');
        $settings->entreprise = $request->input('entreprise');

        $settings->save();

        return redirect()->back()->with('success', 'Donnée mise à jour avec succès.');
    }
}
