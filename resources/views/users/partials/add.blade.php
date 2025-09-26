<!-- Modal Create user -->
<div class="modal fade" id="add-user">
    <div class="modal-dialog modal-dialog-xl modal-dialog-centered" style="width: 100%">
        <div class="modal-content">
            <div class="modal-header border-0 custom-modal-header">
                <h4>Créer un utilisateur</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="profile-set mt-3 mb-3">
                        <div class="profile-top">
                            <div class="profile-content">
                                <div class="profile-contentimg">
                                   
                                    <img style="width: 110px; height: 100px" src="{{ asset('assets/img/avatar/default.jpeg') }}" alt="Avatar par défaut" id="blahUserAdd">
                          
                                    <div class="profileupload">
                                        <input type="file" id="imgInpUserAdd" name="avatar">
                                        <a href="javascript:void(0);"><img src="{{ asset('assets/img/icons/edit-set.svg') }}" alt="img"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                        </div>
                        <div class="mb- col-md-6">
                            <label class="form-label">Prénom(s)</label>
                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">E-mail</label>
                            <input type="text" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Mot de passe</label>
                            <input type="text" name="password" class="form-control" value="{{ old('password') }}" required>
                        </div>
                        
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Rôle</label>
                            <select class="form-control" name="role_id">
                                <option value="">Choisir</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @error('role_id')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        @if(Auth::user()->role->name == 'Administrateur')
                        <div class="mb-3 col-md-6">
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
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Magasin</label>
                            <input type="text" name="magasin_id" class="form-control" value="{{ Auth::user()->magasin->name ?? '' }}" disabled>
                        </div>
                        @endif
    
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