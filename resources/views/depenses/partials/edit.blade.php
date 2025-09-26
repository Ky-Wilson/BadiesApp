<!-- Modal Edit depense -->
@foreach($depenses as $depense)
<div class="modal fade" id="edit-depense-{{ $depense->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier la Categorie</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('finance.expenses.update', $depense->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Catégorie</label>
                        <select class="form-control" name="category_id">
                            <option value="">Choisir</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    <div class="mb-3">
                        <div class="input-blocks add-product">
                            <label class="form-label">Montant de dépense</label>
                            <input type="number" class="form-control" name="amount" value="{{ old('amount') }}">
                            @error('amount')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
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
                        <label>Raison</label>
                        <textarea class="form-control h-100" rows="5" name="raison">{{ old('raison') }}</textarea>
                        <p class="mt-1">Maximum 60 caractères</p>
                        @error('raison')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Recu</label>
                        <input type="file" name="image" class="form-control">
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
