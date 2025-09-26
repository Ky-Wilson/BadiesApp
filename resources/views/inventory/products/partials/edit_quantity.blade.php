<!-- Modal Edit product -->
@foreach($products as $product)
<div class="modal fade" id="edit-product-{{ $product->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Mettre à jour la quantité de {{ $product->name }}</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('inventory.products.update_quantity', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Quantité actuelle</label>
                        <input type="text" class="form-control" value="{{ $product->quantity }}" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <p><i>Note : Cette nouvelle valeur va s'ajouter à l'ancienne.</i></p>
                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->name) }}" required>
                    </div>
                   
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Valider</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
