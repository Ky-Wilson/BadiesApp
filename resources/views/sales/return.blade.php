@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>
            <h4>Liste des retours de commande</h4>
            <h6>Gérer tous les retours de commande</h6>
        </div>
        @if(Auth::user()->role->name !== 'Gestionnaire')
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-retour">
                <i data-feather="plus-circle" class="me-2"></i> Nouveau retour
            </button>
        </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($sales->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Réf</th>
                        <th>Date</th>
                        <th>Montant Payé</th>
                        <th>Status</th>
                        <th>Créé par</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales->unique('reference') as $sale)
                    <tr>
                        <td>{{ $sale->reference }}</td>
                        <td>{{ $sale->created_at->translatedFormat('d M Y') }}</td>
                        <td>{{ number_format($sale->montant_total, 0, ' ') }} FCFA</td>
                        <td>
                            <span class="badge {{ $sale->status == 'terminé' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </td>
                        <td>{{ $sale->user->nom . ' ' . $sale->user->prenom }}</td>
                        <td>
                            <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#print-receipt-{{ $sale->id }}">
                                <i data-feather="eye"></i> Voir
                            </a>
                            @if(Auth::user()->role->name == 'Gestionnaire')
                                @if($sale->status != 'terminé')
                                <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('confirm-return').submit();" class="btn btn-success btn-sm approve-return-btn">
                                    <i data-feather="check" class="icon-sm"></i> Approuver
                                </a>
                                @endif
                                @if($sale->status != 'annulé')
                                <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('cancel-return').submit();" class="btn btn-danger btn-sm cancel-return-btn">
                                    <i data-feather="x" class="icon-sm"></i> Annuler
                                </a>
                                @endif
                                <form id="confirm-return" action="{{ route('sales.approve.return', $sale->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('POST')
                                </form>
                                <form id="cancel-return" action="{{ route('sales.cancel.return', $sale->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('POST')
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-center text-danger">Aucun retour enregistré</p>
        @endif
    </div>
</div>

@foreach($sales as $sale)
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
                            <hr class="my-2" style="color: black">
                            <div class="my-4">
                                <h3 class="font-bold mb-2">Désignations:</h3>
                                @foreach($sale->details as $item)
                                <div class="border-bottom py-1">
                                    <div class="d-flex justify-content-between">
                                        <span>{{ $item->product->name ?? ' '}}</span>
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
@endforeach
<!-- Modal de retour -->
<div class="modal fade" id="add-retour">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Enregistrer un retour</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-retour">
                    @csrf
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="mb-3">
                        <label for="search">Rechercher une commande</label>
                        <input type="text" id="search" class="form-control" placeholder="Entrer la référence">
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Montant payé</th>
                                    <th>Montant total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="commande-list"></tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script>
    $(document).ready(function () {
        let debounceTimer;
        $('#search').on('keyup', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchSales, 500);
        });

        function fetchSales() {
            let query = $('#search').val().trim();
            if (query.length < 3) {
                $('#commande-list').empty();
                return;
            }

            $.ajax({
                url: "{{ route('sales.search.sales') }}",
                type: 'GET',
                data: { query },
                dataType: 'json',
                success: function (response) {
                    $('#commande-list').empty();
                    if (!response.length) {
                        $('#commande-list').append('<tr><td colspan="6" class="text-center">Aucune vente trouvée</td></tr>');
                        return;
                    }

                    let salesMap = {};
                    response.forEach(sale => {
                        if (!salesMap[sale.reference]) {
                            salesMap[sale.reference] = { ...sale, totalQuantity: 0 };
                        }
                        sale.details.forEach(detail => {
                            salesMap[sale.reference].totalQuantity += detail.quantity;
                        });
                    });

                    Object.values(salesMap).forEach(sale => {
                        $('#commande-list').append(`
                            <tr>
                                <td>${sale.reference || 'N/A'}</td>
                                <td>${sale.details[0]?.product?.name || 'N/A'}</td>
                                <td>${sale.totalQuantity || 0}</td>
                                <td>${sale.montant_paiement || 0} FCFA</td>
                                <td>${sale.montant_total || 0} FCFA</td>
                                <td>
                                    <button class="btn btn-danger btn-sm return-btn" data-sale-id="${sale.id}">Retourner</button>
                                </td>
                            </tr>
                        `);
                    });
                },
                error: function (xhr) {
                    Swal.fire("Erreur", "Une erreur s'est produite lors de la recherche.", "error");
                }
            });
        }

        $(document).on('click', '.return-btn', function () {
            let saleId = $(this).data('sale-id');
            $.ajax({
                url: "{{ route('sales.retour') }}",
                type: "POST",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                data: { sale_id: saleId },
                _token: $('input[name="_token"]').val()
                success: function () {
                    Swal.fire({
                        title: "Succès",
                        text: "Retour enregistré avec succès !",
                        icon: "success",
                        confirmButtonText: "OK"
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    let errorMsg = xhr.responseJSON?.error || "Une erreur est survenue";
                    Swal.fire("Erreur", errorMsg, "error");
                }
            });
        });
    });
</script>

@endsection