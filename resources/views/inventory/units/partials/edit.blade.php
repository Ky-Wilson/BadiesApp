<!-- Modal Edit Unité -->
@foreach($units as $unit)
<div class="modal fade" id="edit-unit-{{ $unit->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier l'unité de produit</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('inventory.units.update', $unit->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" value="{{ $unit->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Abbréviation</label>
                        <input type="text" name="short_name" class="form-control" value="{{ $unit->short_name }}">
                    </div>
                   
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Modifier la marque</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
