<!-- Modal Create role -->
<div class="modal fade" id="add-role">
    <div class="modal-dialog modal-dialog-xl modal-dialog-centered" style="width: 100%">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Créer un rôle</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('roles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-12">
                            <label class="form-label">Nom</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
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