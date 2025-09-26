@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Liste des fournisseurs</h4>
            <h6>Gérer toutes les fournisseurs</h6>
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
        <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-fournisseur">
            <i data-feather="plus-circle" class="me-2"></i>Créer un fournisseur
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        @if($fournisseurs->count() > 0)
            <div class="table-responsive product-list">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Nom</th>
                            <th>Magasin</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Crée le</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fournisseurs as $fournisseur)
                            <tr>
                                <td>
                                    @if($fournisseur->photo)
                                        <img src="{{ asset('images/fournisseurs/'. $fournisseur->photo) }}" alt="image-{{ $fournisseur->name }}" class="img-thumbnail" width="50">
                                    @else
                                        <img src="{{ asset('assets/img/default.jpg') }}" alt="image défaut" class="img-thumbnail" width="50">
                                    @endif
                                </td>
                                <td>{{ $fournisseur->name }}</td>
                                <td>{{ $fournisseur->magasin->name ?? null}}</td>
                                <td>{{ $fournisseur->phone }}</td>
                                <td>{{ $fournisseur->address }}</td>
                                <td>{{ $fournisseur->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $fournisseur->status ? 'badge-linesuccess' : 'badge-linedanger' }}">
                                        {{ $fournisseur->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="action-table-data">
                                    <div class="edit-delete-action">
                                        <a class="me-2 edit-icon  p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-fournisseur-{{ $fournisseur->id }}">
                                            <i data-feather="edit" class="feather-edit"></i>
                                        </a>
                                        <a class="p-2" href="#" onclick="confirmDeletion(event, {{ $fournisseur->id }})">
                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                        </a>
                                        <form id="delete-fournisseur-{{ $fournisseur->id }}" action="{{ route('communities.fournisseurs.destroy', $fournisseur->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('communities.fournisseurs.partials.edit', ['fournisseur' => $fournisseur])
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-danger">Aucun fournisseur trouvé.</p>
        @endif
    </div>
</div>

@include('communities.fournisseurs.partials.add')

<script>
    function confirmDeletion(event, fournisseurId) {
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
                document.getElementById(`delete-fournisseur-${fournisseurId}`).submit();
            }
        });
    }
</script>
@endsection
