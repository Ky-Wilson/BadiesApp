<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Depense;
use App\Models\DepensesCategory;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class FinanceController extends Controller
{
    public function expenseList(){
        $user = Auth::user();
        $userRole = $user->role->name;

        if ($userRole === 'Administrateur') {
            // Récupération du magasin actif depuis la session
            $activeStoreId = session('active_store');
            
            if ($activeStoreId && $activeStoreId != 1) {
                // Filtrer les dépenses par le magasin sélectionné (conversion en entier)
                $depenses = Depense::where('magasin_id', (int)$activeStoreId)->get();
            } else {
                // Afficher toutes les dépenses si aucun magasin spécifique n'est sélectionné
                $depenses = Depense::all();
            }
        } elseif ($userRole === 'Gestionnaire') {
            // Le gestionnaire voit toutes les dépenses de tous les magasins
            $depenses = Depense::all();
        } else {
            // Pour les autres rôles (Caissiere, etc.), filtrer par leur magasin
            $depenses = Depense::where('magasin_id', $user->magasin_id)->get();
        }
        
        $categories = DepensesCategory::get();
        $magasins = Magasin::where('status', '1')->get();
        return view('depenses.index' , compact('depenses', 'categories', 'magasins'));
    }
    
    public function expenseCategories()
    {
        $categories = DepensesCategory::where('status', '1')->get();

        return view('depenses.categories.index' , compact('categories'));
    }
    
    public function storeDepense(Request $request)
    {
        $request->validate([
            'raison' => 'required|string|max:255',
            'amount' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'nullable|exists:depenses_categories,id',
            'magasin_id' => 'nullable|exists:magasins,id', // Validation ajoutée
        ]);
        
        $user = Auth::user();
        $userRole = $user->role->name;
        
        // Déterminer le magasin_id selon le rôle et le contexte
        $magasinId = null;
        
        if ($userRole === 'Administrateur') {
            if ($request->filled('magasin_id')) {
                // Utiliser le magasin spécifié dans la requête
                $magasinId = (int)$request->magasin_id;
            } else {
                // Utiliser le magasin actif de la session
                $activeStoreId = session('active_store');
                if ($activeStoreId && $activeStoreId != 1) {
                    $magasinId = (int)$activeStoreId;
                } else {
                    // Fallback sur le magasin de l'utilisateur
                    $magasinId = $user->magasin_id;
                }
            }
        } else {
            // Pour les autres rôles, utiliser leur magasin assigné
            $magasinId = $user->magasin_id;
        }

        // Vérifier que magasinId n'est pas null
        if (!$magasinId) {
            return redirect()->back()->with('error', 'Impossible de déterminer le magasin pour cette dépense.');
        }

        $depense = Depense::create([
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'reason' => $request->raison,
            'user_id' => $user->id,
            'magasin_id' => $magasinId,
        ]);
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/depenses'), $imageName);
            $depense->image = $imageName;
            $depense->save();
        }

        return redirect()->back()->with('success', 'Dépense enregistrée avec succès.');
    }
    
    public function updateDepense(Request $request, $id)
    {
        $depense = Depense::findOrFail($id);
        $request->validate([
            'raison' => 'required|string|max:255',
            'amount' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'nullable|exists:depenses_categories,id',
            'magasin_id' => 'nullable|exists:magasins,id', // Validation ajoutée
        ]);
        
        $user = Auth::user();
        $userRole = $user->role->name;
        
        // Déterminer le magasin_id selon le rôle et le contexte
        $magasinId = null;
        
        if ($userRole === 'Administrateur') {
            if ($request->filled('magasin_id')) {
                // Utiliser le magasin spécifié dans la requête
                $magasinId = (int)$request->magasin_id;
            } else {
                // Utiliser le magasin actif de la session
                $activeStoreId = session('active_store');
                if ($activeStoreId && $activeStoreId != 1) {
                    $magasinId = (int)$activeStoreId;
                } else {
                    // Conserver le magasin actuel de la dépense si aucun autre n'est spécifié
                    $magasinId = $depense->magasin_id ?: $user->magasin_id;
                }
            }
        } else {
            // Pour les autres rôles, utiliser leur magasin assigné
            $magasinId = $user->magasin_id;
        }
        
        // Vérifier que magasinId n'est pas null
        if (!$magasinId) {
            return redirect()->back()->with('error', 'Impossible de déterminer le magasin pour cette dépense.');
        }
        
        $depense->update([
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'reason' => $request->raison,
            'magasin_id' => $magasinId,
            'user_id' => $user->id,
        ]);
        
        $destination = 'images/depenses/'.$depense->image;
        if($request->hasFile('image'))
        {
            if (File::exists($destination)) {
                File::delete($destination);
            }
            
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = time().'.'.$extension;
            $depense->image = $imageName;
            $file->move('images/depenses', $imageName);
        }
        $depense->save();

        return redirect()->back()->with('success', 'Dépenses mise à jour avec succès.');
    }

    public function storeDepenseCategorie(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:depenses_categories,name,',
            'status' => 'required|in:0,1',
        ]);
        

        $category = DepensesCategory::create([
            'name' => $request->name,
            'status' => $request->status,
        ]);
        

        return redirect()->back()->with('success', 'Catégorie créée avec succès.');
    }

    public function updateDepenseCategorie(Request $request, $id)
    {
        $category = DepensesCategory::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:depenses_categories,name,' . $category->id,
            'status' => 'required|in:0,1',
        ]);


        $category->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);
        

        return redirect()->back()->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroyDepenseCategorie($id)
    {
        $category = DepensesCategory::findOrFail($id);
        try {
            $category->update(['status' => $category->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Statut de la catégorie mis à jour.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la mise à jour du statut.');
        }
    }
}