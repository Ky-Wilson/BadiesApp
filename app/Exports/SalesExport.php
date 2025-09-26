<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Sale::with(['user', 'magasin', 'saleDetails.product']);

        if ($this->request->filled('start_date') && $this->request->filled('end_date')) {
            $query->whereBetween('created_at', [$this->request->start_date, $this->request->end_date]);
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        $sales = $query->get();

        return $sales->map(function ($sale) {
            // Récupérer le nom du premier produit (ou tous les produits séparés par des virgules)
            $productNames = $sale->saleDetails->pluck('product.name')->implode(', ');
            $productStock = $sale->saleDetails->pluck('product.quantity')->implode(', ');
            
            return [
                'reference' => $sale->reference,
                'product_name' => $productNames,
                'montant_total' => $sale->montant_total,
                'montant_paiement' => $sale->montant_paiement,
                'montant_due' => $sale->montant_due,
                'quantity' => $productStock,
                'user_name' => $sale->user ? $sale->user->nom : '',
                'magasin_name' => $sale->magasin ? $sale->magasin->name : '',
                'status' => $sale->status,
                'payment_status' => $sale->payment_status,
                'created_at' => $sale->created_at->format('d M Y'),
            ];
        });
    }

    public function headings(): array
    {
        return ["Ref", "Articles commandés", "Montant total", "Montant reçu", "Monnaie rendue", "stock disponible",  "Caissière", "Magasin","Status", "Statut de paiement", "Ajouté le"];
    }
}