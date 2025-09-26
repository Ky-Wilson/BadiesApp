            @extends('layouts.app')
            @section('content')

            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Liste des catégories</h4>
                        <h6>Gérer toutes les catégories</h6>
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
                    <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-category">
                        <i data-feather="plus-circle" class="me-2"></i>Créer une catégorie
                    </a>
                </div>
            </div>

            <div class="card table-list-card">
                <div class="card-body">
                    @if($categories->count() > 0)
                        <div class="table-responsive product-list">
                            <table class="table datanew">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Nom</th>
                                        <th>Magasin</th>
                                        <th>Slug</th>
                                        <th>Crée le</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $category)
                                        <tr>
                                            <td>
                                                @if($category->image)
                                                    <img src="{{ asset('images/categories/'. $category->image) }}" alt="image-{{ $category->name }}" class="img-thumbnail" width="50">
                                                @else
                                                    <img src="{{ asset('assets/img/default.jpg') }}" alt="image défaut" class="img-thumbnail" width="50">
                                                @endif
                                            </td>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->magasin->name ?? null}}</td>
                                            <td>{{ $category->slug }}</td>
                                            <td>{{ $category->created_at->translatedFormat('d M Y') }}</td>
                                            <td>
                                                <span class="badge {{ $category->status ? 'badge-linesuccess' : 'badge-linedanger' }}">
                                                    {{ $category->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="action-table-data">
                                                <div class="edit-delete-action">
                                                    <a class="me-2 edit-icon  p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-category-{{ $category->id }}">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <a class="p-2" href="#" onclick="confirmDeletion(event, {{ $category->id }})">
                                                        <i data-feather="trash-2" class="feather-trash-2"></i>
                                                    </a>
                                                    <form id="delete-category-{{ $category->id }}" action="{{ route('inventory.categories.destroy', $category->id) }}" method="POST" class="d-none">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @include('inventory.categories.partials.edit', ['category' => $category])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-danger">Aucune catégorie trouvée.</p>
                    @endif
                </div>
            </div>

            @include('inventory.categories.partials.add')

            <script>
                function confirmDeletion(event, categoryId) {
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
                            document.getElementById(`delete-category-${categoryId}`).submit();
                        }
                    });
                }
            </script>
            @endsection
