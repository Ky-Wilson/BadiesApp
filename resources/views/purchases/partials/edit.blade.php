<!-- Modal Edit purchase -->
@foreach($purchases as $purchase)
<div class="modal fade" id="edit-purchase-{{ $purchase->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier la commande</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('purchases.update', $purchase->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom du produit</label>
                        <input class="form-control" type="text" name="product_name" value="{{ old('product_name', $purchase->product_name) }}" placeholder="Nom du produit" required>
                        @error('product_name') <div>{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix unitaire</label>
                        <input class="form-control" type="number" name="price" value="{{ old('price', $purchase->price) }}" placeholder="Prix" required>
                        @error('price') <div>{{ $message }}</div> @enderror

                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input class="form-control" type="number" name="quantity" value="{{ old('quantity', $purchase->quantity) }}" placeholder="Quantité" required>
                        @error('quantity') <div>{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status de paiement</label>
                        <select class="form-control" name="payment_status" required>
                            <option value="payé" {{ old('payment_status', $purchase->payment_status) == 'payé' ? 'selected' : '' }}>Payé</option>
                            <option value="non payé" {{ old('payment_status', $purchase->payment_status) == 'non payé' ? 'selected' : '' }}>Non payé</option>
                        </select>
                        @error('payment_status') <div>{{ $message }}</div> @enderror
                    </div>
                    
                    
                    @if(Auth::user()->role->name == 'Administrateur')
                    <div class="mb-3">
                        <label class="form-label">Magasin</label>
                        <select class="form-control" name="magasin_id">
                            <option value="">Choisir</option>
                            @foreach($magasins as $magasin)
                                <option value="{{ $magasin->id }}" {{ $purchase->magasin_id == $magasin->id ? 'selected' : '' }}>{{ $magasin->name }}</option>
                            @endforeach
                        </select>
                        @error('magasin_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    @endif
                    @if(Auth::user()->role->name !== 'Administrateur')
                    <div class="mb-3">
                        <label class="form-label">Magasin</label>
                        <input type="text" name="magasin_id" class="form-control" value="{{ Auth::user()->magasin->name ?? '' }}" disabled>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Fournisseur</label>
                        <select class="form-control" name="fournisseur_id">
                            <option value="">Choisir</option>
                            @foreach($fournisseurs as $fournisseur)
                                <option value="{{ $fournisseur->id }}" {{ $purchase->fournisseur_id == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->name }}</option>
                            @endforeach
                        </select>
                        @error('fournisseur_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
