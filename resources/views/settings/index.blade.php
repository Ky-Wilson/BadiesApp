@extends('layouts.app')
@section('content')

<div class="row layout-top-spacing">
    <div class="col-md-10 mx-auto">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="card mb-2 p-2">
                <div class="card-header align-self-end mt-3 mb-3">
                    <button type="button" class="btn btn-secondary">Retour</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
                <div class="row mb-3">
                    <div class="col-md-2">
                        <img id="logo_preview" src="{{asset('assets/img/'. $settings->logo)}}" class="card-img-top mb-1" alt="logo">
                        <input class="form-control" type="file" name="logo">
                    </div>
                    <div class="col-md-10 p-2 align-self-center">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-2">
                                    <label for="entreprise" class="form-label">Nom de l'entreprise</label>
                                    <input type="text" name="entreprise" id="entreprise" class="form-control" value="{{ old('entreprise') ?? $settings->entreprise }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer le Nom de l'entreprise.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="no_telephone" class="form-label">Telephone</label>
                                    <input type="text" name="no_telephone" id="no_telephone" class="form-control" value="{{ old('no_telephone') ?? $settings->no_telephone }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer le Numero de telephone.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="no_telephone2" class="form-label">Telephone 2</label>
                                    <input type="text" name="no_telephone2" id="no_telephone2" class="form-control" value="{{ old('no_telephone2') ?? $settings->no_telephone2 ?? null }}">
                                    <div class="invalid-feedback">
                                        Veuillez entrer le Numero de telephone 2.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ $settings->email }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer le E-mail.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label for="email2">Email 2</label>
                                    <input type="email2" class="form-control" id="email2" name="email2" value="{{ $settings->email2 }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="horaires">Horaires</label>
                                    <input type="text" class="form-control" id="horaires" name="horaires" value="{{ $settings->horaires }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer les horaires.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="adresse">Adresse</label>
                                    <input type="text" class="form-control" id="adresse" name="adresse" value="{{ $settings->adresse }}">
                                    <div class="invalid-feedback">
                                        Veuillez entrer l'adresse.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="adresse2">Adresse 2</label>
                                    <input type="text" class="form-control" id="adresse2" name="adresse2" value="{{ $settings->adresse2 }}">
                                    <div class="invalid-feedback">
                                        Veuillez entrer l'adresse.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <input type="text" class="form-control" id="message" name="message" value="{{ $settings->message }}">
                                </div>
                            </div>
                           
                        </div>
                       
                    </div>
                </div>
                <div class="card-footer align-self-end mt-3">
                    <button type="button" class="btn btn-secondary">Retour</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection