<!-- Modal Edit Category -->
@foreach($categories as $category)
<div class="modal fade" id="edit-category-{{ $category->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier la Categorie</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('inventory.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    @if(Auth::user()->role->name == 'Administrateur')
                    <div class="mb-3">
                        <label class="form-label">Magasin</label>
                        <select class="form-control" name="magasin_id">
                            <option value="">Choisir</option>
                            @foreach($magasins as $magasin)
                                <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>{{ $magasin->name }}</option>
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
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $category->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$category->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Modifier Catégorie</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
