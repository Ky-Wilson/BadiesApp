<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de paiement</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .header { text-align: center; font-size: 18px; font-weight: bold; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table, .table th, .table td { border: 1px solid black; padding: 8px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">Reçu de paiement</div>
    <p><strong>Référence :</strong> {{ $sale->reference }}</p>
    <p><strong>Date :</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Montant total :</strong> {{ number_format($sale->montant_total, 2) }} FCFA</p>
    <p><strong>Montant payé :</strong> {{ number_format($sale->montant_paiement, 2) }} FCFA</p>
    <p><strong>Statut :</strong> {{ ucfirst($sale->payment_status) }}</p>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->details as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->product->name }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ number_format($detail->price, 2) }} FCFA</td>
                    <td>{{ number_format($detail->quantity * $detail->price, 2) }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total Payable :</strong> {{ number_format($sale->montant_total, 2) }} FCFA</p>
</body>
</html>
