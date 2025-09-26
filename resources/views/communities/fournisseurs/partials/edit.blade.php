<!-- Modal Edit fournisseur -->
@foreach($fournisseurs as $fournisseur)
<div class="modal fade" id="edit-fournisseur-{{ $fournisseur->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier la Categorie</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('communities.fournisseurs.update', $fournisseur->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" value="{{ $fournisseur->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ $fournisseur->email }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $fournisseur->phone }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adresse</label>
                        <input type="text" name="address" class="form-control" value="{{ $fournisseur->address }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control">
                    </div>
                    @if(Auth::user()->role->name == 'Administrateur')
                    <div class="mb-3">
                        <label class="form-label">Magasin</label>
                        <select class="form-control" name="magasin_id">
                            <option value="">Choisir</option>
                            @foreach($magasins as $magasin)
                            <option value="{{ $magasin->id }}" {{ $fournisseur->magasin_id == $magasin->id ? 'selected' : '' }}>{{ $magasin->name }}</option>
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
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Modifier le fournisseur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
