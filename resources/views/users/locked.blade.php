@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Liste des utilisateurs bloqués</h4>
            <h6>Gérer toutes les utilisateurs bloqués</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li>
            <a href="javascript:void(0);" onclick="location.reload();" data-bs-toggle="tooltip" title="Refresh">
                <i data-feather="rotate-ccw"></i>
            </a>
        </li>
    </ul>
    <!--
    <div class="page-btn">
        <a href="{{ route('roles.index') }}" class="btn btn-added">
            <i data-feather="eye" class="action-eye me-2"></i> les rôles
        </a>
    </div>
    -->
    <div class="page-btn">
        <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-user">
            <i data-feather="plus-circle" class="me-2"></i>Créer un utilisateur
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        @if($users->count() > 0)
            <div class="table-responsive product-list">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Code Agent</th>
                            <th>Avatar</th>
                            <th>Téléphone</th>
                            <th>E-mail</th>
                            <th>Rôle</th>
                            <th>Magasin</th>
                            <th>Crée le</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td><b>{{ $user->code }}</b> </td>
                                <td>
                                    <div class="productimgname">
                                        <a href="javascript:void(0);" class="product-img stock-img">
                                            @if($user->avatar)
                                                <img src="{{ asset('assets/img/profiles/'. $user->avatar) }}" alt="image-{{ $user->name }}">
                                            @else
                                                <img src="{{ asset('assets/img/default.jpg') }}" alt="image défaut">
                                            @endif
                                            
                                        </a>
                                        <a href="javascript:void(0);">{{ Str::limit($user->nom . ' '. $user->prenom, 15, '...') }}</a>
                                    </div>	
                                </td>
                                <td>{{ $user->telephone }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->name ?? null}}</td>
                                <td>{{ $user->magasin->name ?? null}}</td>
                                <td>{{ $user->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $user->status ? 'badge-linesuccess' : 'badge-linedanger' }}">
                                        {{ $user->status ? 'Active' : 'Bloqué' }}
                                    </span>
                                </td>
                                <td class="action-table-data">
                                    <div class="edit-delete-action">
                                        <a class="me-2 edit-icon  p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-user-{{ $user->id }}">
                                            <i data-feather="edit" class="feather-edit"></i>
                                        </a>
                                        <a class="p-2" href="#" onclick="confirmDeletion(event, {{ $user->id }})">
                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                        </a>
                                        <form id="delete-user-{{ $user->id }}" action="{{ route('users.debloque', $user->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('POST')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('users.partials.edit', ['user' => $user])
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-danger">Aucun utilisateur bloqué.</p>
        @endif
    </div>
</div>

@include('users.partials.add')

<script>
    function confirmDeletion(event, userId) {
        event.preventDefault();
        Swal.fire({
            title: "Êtes-vous sûr ?",
            text: "Cette action est irréversible !",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Oui, debloqué !",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-user-${userId}`).submit();
            }
        });
    }
</script>
@endsection
