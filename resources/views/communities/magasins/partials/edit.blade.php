<!-- Modal Edit magasin -->
@foreach($magasins as $magasin)
<div class="modal fade" id="edit-magasin-{{ $magasin->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Modifier le magasin</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('communities.magasins.update', $magasin->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" value="{{ $magasin->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Emplacement</label>
                        <input type="text" name="location" class="form-control" value="{{ $magasin->location }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact</label>
                        <input type="text" name="contact" class="form-control" value="{{ $magasin->contact }}" required>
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
                                <option value="{{ $user->id }}" {{ $magasin->manager_id == $user->id ? 'selected' : '' }}>{{ $user->nom. ' '.$user->prenom }}</option>
                            @endforeach
                        </select>
                        @error('manager_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    <div class="modal-footer-btn">
                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-submit">Modifier le magasin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
