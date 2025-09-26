<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ProductsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            // Ignorer la première ligne (entête) et les lignes invalides
            if ($index === 0 || count($row) < 18) {
                continue;
            }

            // Vérification et conversion des valeurs numériques
            $price = is_numeric($row[2] ?? null) ? floatval($row[2]) : 0;
            $wholesale_price = is_numeric($row[3] ?? null) ? floatval($row[3]) : 0;
            $quantity = is_numeric($row[4] ?? null) ? intval($row[4]) : 0;
            $seuil_alert = is_numeric($row[14] ?? null) ? intval($row[14]) : 0;

            // Validation des dates
            $date_fabrication = $this->validateDate($row[15] ?? null);
            $date_expiration = $this->validateDate($row[16] ?? null);

            // Génération du code produit unique
            $productCount = Product::count() + 1;
            $generatedCode = strtoupper(substr($row[0] ?? 'XX', 0, 2)) . sprintf('%04d', $productCount);

            // Recherche du produit existant par code, barcode ou name
            $product = Product::where('code', $row[17] ?? $generatedCode)->first();

            // Données du produit à insérer ou mettre à jour
            $productData = [
                'code' => $product ? $product->code : ($row[17] ?? $generatedCode), // Garder le code existant sinon utiliser le généré
                'name' => $row[0] ?? 'Produit Sans Nom',
                'barcode' => $row[1] ?? null,
                'price' => $price,
                'wholesale_price' => $wholesale_price,
                'quantity' => $quantity,
                'type' => $row[5] ?? 'En Détails',
                'unit_id' => is_numeric($row[6] ?? null) ? intval($row[6]) : null,
                'category_id' => is_numeric($row[7] ?? null) ? intval($row[7]) : null,
                'brand_id' => is_numeric($row[8] ?? null) ? intval($row[8]) : null,
                'magasin_id' => is_numeric($row[9] ?? null) ? intval($row[9]) : null,
                'fournisseur_id' => is_numeric($row[10] ?? null) ? intval($row[10]) : null,
                'user_id' => is_numeric($row[11] ?? null) ? intval($row[11]) : null,
                'description' => $row[12] ?? null,
                'image' => $row[13] ?? null,
                'seuil_alert' => $seuil_alert,
                'date_fabrication' => $date_fabrication,
                'date_expiration' => $date_expiration,
                'status' => '1',
            ];

            // Mise à jour si le produit existe, sinon création
            if ($product) {
                $product->update($productData);
            } else {
                Product::create($productData);
            }
        }
    }
    private function validateDate($date)
    {
        if (!$date || !strtotime($date)) {
            return null;
        }
        try {
            return Carbon::parse($date);
        } catch (\Exception $e) {
            return null;
        }
    }
}
