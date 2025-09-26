<!-- Modal Print Receipt -->
<div class="modal fade modal-default" id="print-receipt-{{ $sale->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="width: 90mm; margin: auto;">
            <div class="modal-body" id="receipt-content-{{ $sale->id }}">
                <div class="bg-white p-6 max-w-md mx-auto rounded-lg shadow-xl">
                    <div id="receipt-for-print-{{ $sale->id }}" class="bg-white p-4" style="width: 80mm; margin: auto;">
                        <div class="text-center mb-4">
                            <h2 class="text-2xl font-bold mb-1">{{ $settings->entreprise }}</h2>
                            <p class="text-sm mb-0">Tel: {{ $settings->no_telephone . ' / '. $settings->no_telephone2 }}</p>
                            <p class="text-sm">{{ $settings->adresse }}</p>
                            <hr class="my-2" style="color: black">
                            <p class="text-sm mb-0">Reçu de vente</p>
                            <p class="text-sm">{{ $sale->created_at->translatedFormat('d/m/Y à H:i:s') }}</p>
                            <hr class="my-2" style="color: black">
                        </div>

                        <div class="border-t border-b py-2 my-2">
                            <div class="d-flex justify-content-between">
                                <span>N° Facture:</span>
                                <span>{{ $sale->reference }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Caissier:</span>
                                <span>{{ $sale->user->nom }} {{ $sale->user->prenom }}</span>
                            </div>
                        </div>
                        <hr class="my-2" style="color: rgb(172, 170, 170)">
                        <div class="my-4">
                            <h3 class="font-bold mb-2">Désignations:</h3>
                            @foreach($sale->details as $item)
                            <div class="border-bottom py-1">
                                <div class="d-flex justify-content-between">
                                    <span>{{ $item->product->name }}</span>
                                    <span>{{ $item->quantity }}X</span>
                                </div>
                                <div class="d-flex justify-content-between text-sm">
                                    <span>PU: {{ number_format($item->price, 0, ' ', ' ') }} FCFA</span>
                                    <span>{{ number_format($item->quantity * $item->price, 0, ' ', ' ') }} FCFA</span>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-top pt-2">
                            <div class="d-flex justify-content-between font-bold">
                                <span>TOTAL:</span>
                                <span>{{ number_format($sale->montant_total, 0, ' ', ' ') }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Montant reçu:</span>
                                <span>{{ number_format($sale->montant_paiement, 0, ' ', ' ') }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Rendue:</span>
                                <span>{{ number_format(abs($sale->montant_due), 0, ' ', ' ') }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Moyen paiement:</span>
                                <span>Espèce</span>
                            </div>
                        </div>

                        <div class="text-center mt-4 text-sm">
                            <p>{{ $settings->message }}</p>
                            <p>À bientôt</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button onclick="captureReceipt({{ $sale->id }})" class="btn btn-primary">
                            Imprimer le reçu
                        </button>
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>