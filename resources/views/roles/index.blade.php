@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Liste des rôles</h4>
            <h6>Gérer toutes les rôles</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li>
            <a href="javascript:void(0);" onclick="location.reload();" data-bs-toggle="tooltip" title="Refresh">
                <i data-feather="rotate-ccw"></i>
            </a>
        </li>
    </ul>
    <div class="page-btn">
        <a href="{{ route('users.index') }}" class="btn btn-added">
            <i data-feather="eye" class="action-eye me-2"></i>Liste des utilisateurs
        </a>
    </div>
    <div class="page-btn">
        <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-role">
            <i data-feather="plus-circle" class="me-2"></i>Créer un rôle
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        @if($roles->count() > 0)
            <div class="table-responsive product-list">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Slug</th>
                            <th>Crée le</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>{{ $loop->index+1 }}</td>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->slug }}</td>
                                <td>{{ $role->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $role->status ? 'badge-linesuccess' : 'badge-linedanger' }}">
                                        {{ $role->status ? 'Active' : 'Bloqué' }}
                                    </span>
                                </td>
                                <td class="action-table-data">
                                    <div class="edit-delete-action">
                                        <a class="me-2 edit-icon  p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-role-{{ $role->id }}">
                                            <i data-feather="edit" class="feather-edit"></i>
                                        </a>
                                        <a class="p-2" href="#" onclick="confirmDeletion(event, {{ $role->id }})">
                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                        </a>
                                        <form id="delete-role-{{ $role->id }}" action="{{ route('roles.destroy', $role->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('roles.partials.edit', ['role' => $role])
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-danger">Aucun role trouvé.</p>
        @endif
    </div>
</div>

@include('roles.partials.add')

<script>
    function confirmDeletion(event, roleId) {
        event.preventDefault();
        Swal.fire({
            title: "Êtes-vous sûr ?",
            text: "Cette action est irréversible !",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Oui, supprimer !",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-role-${roleId}`).submit();
            }
        });
    }
</script>
@endsection
