<!-- Modal Edit Category -->
@foreach($brands as $brand)
<div class="modal fade" id="edit-brand-{{ $brand->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier la marque</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('inventory.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" value="{{ $brand->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $brand->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$brand->status ? 'selected' : '' }}>Inactive</option>
                        </select>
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
