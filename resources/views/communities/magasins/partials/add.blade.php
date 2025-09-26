<!-- Modal Create magasin -->
<div class="modal fade" id="add-magasin">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Créer un magasin</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('communities.magasins.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Emplacement</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact</label>
                        <input type="text" name="contact" class="form-control" value="{{ old('contact') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Manager</label>
                        <select class="form-control" name="manager_id">
                            <option value="">Choisir</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('manager_id') == $user->id ? 'selected' : '' }}>{{ $user->nom. ' '.$user->prenom }}</option>
                            @endforeach
                        </select>
                        @error('manager_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Créer le magasin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>