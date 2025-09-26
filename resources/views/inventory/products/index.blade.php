@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Liste des produits</h4>
            <h6>Gérer tous les produits</h6>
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
        <a href="{{ route('inventory.add-product') }}" class="btn btn-added"><i data-feather="plus-circle" class="me-2"></i>Ajouter un produit</a>
    </div>
    <div class="page-btn import">
        <a href="#" class="btn btn-added color" data-bs-toggle="modal" data-bs-target="#import-product"><i data-feather="download" class="me-2"></i>Importer Produit</a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        @if($products->count() > 0)
            <div class="table-top">
                <div class="search-set">
                    <div class="search-input">
                        <a href="javascript:void(0);" class="btn btn-searchset">
                            <i data-feather="search" class="feather-search"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="table-responsive product-list">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th class="no-sort">
                                <label class="checkboxs">
                                    <input type="checkbox" id="select-all">
                                    <span class="checkmarks"></span>
                                </label>
                            </th>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Magasin</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Créé par</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <label class="checkboxs">
                                        <input type="checkbox">
                                        <span class="checkmarks"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="productimgname">
                                        <a href="javascript:void(0);" class="product-img stock-img">
                                            <img src="{{ $product->image ? asset('images/products/' . $product->image) : asset('assets/img/default.jpg') }}" alt="image-{{ $product->name }}">
                                        </a>
                                        <a href="javascript:void(0);">{{ Str::limit($product->name, 15, '...') }}</a>
                                    </div>  
                                </td>
                                <td>{{ optional($product->category)->name ?? '-' }}</td>
                                <td>{{ Str::limit(optional($product->magasin)->name ?? '-',15, '...') }}</td>
                                <td>{{ number_format($product->price, 0, ' ', ' ') }} FCFA</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ optional($product->user)->nom . ' ' . optional($product->user)->prenom ?? '-' }}</td>
                                <td class="action-table-data">
                                    <div class="edit-delete-action">
                                        <a class="me-2 edit-icon  p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-product-{{ $product->id }}">
                                            <i data-feather="plus-square" class="feather-trash-2"></i>
                                        </a>
                                        <a class="me-2 edit-icon  p-2" href="{{ route('inventory.products.details', $product->id) }}">
                                            <i data-feather="eye" class="feather-eye"></i>
                                        </a>
                                        <a class="me-2 p-2" href="{{ route('inventory.products.edit', $product->id) }}">
                                            <i data-feather="edit" class="feather-edit"></i>
                                        </a>
                                        <a class="confirm-text p-2" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('delete-product').submit();">
                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                        </a>
                                        <form id="delete-product" action="{{ route('inventory.products.delete', $product->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
            
                            @include('inventory.products.partials.edit_quantity', ['product' => $product])
                        @endforeach
                    </tbody>
                </table>
            
                <!-- Pagination Personnalisée -->
                @if ($products->hasPages())
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-end">
                            {{-- Lien vers la page précédente --}}
                            <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $products->previousPageUrl() }}" tabindex="-1" aria-disabled="{{ $products->onFirstPage() }}">Previous</a>
                            </li>
            
                            {{-- Liens des pages --}}
                            @foreach ($products->links()->elements[0] as $page => $url)
                                @if(is_string($page))
                                    <li class="page-item disabled"><a class="page-link">{{ $page }}</a></li>
                                @else
                                    <li class="page-item {{ $page == $products->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
            
                            {{-- Lien vers la page suivante --}}
                            <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $products->nextPageUrl() }}">Next</a>
                            </li>
                        </ul>
                    </nav>
                @endif
            </div>
            
        @else
            <p class="text-center text-danger">Pas de produit(s) en magasin</p>
        @endif
    </div>
</div>


<!-- Import Product -->
<div class="modal fade" id="import-product">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Importer des Produits</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form action="{{ route('inventory.import') }}" method="POST" enctype="multipart/form-data">
                           @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    
                                    <div class="input-blocks image-upload-down">
                                        <label>Télécharger le fichier CSV</label>
                                        <div class="image-upload download">
                                            <input type="file" id="fileInput" name="csv_file" accept=".csv">
                                            <div class="image-uploads" onclick="document.getElementById('fileInput').click();">
                                                <img src="{{ asset('assets/img/download-img.png') }}" alt="img">
                                                <h4 id="fileName">Glissez et déposez un <span>fichier à téléverser</span></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="modal-footer-btn">
                                    <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-submit">Soumettre</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Import Product -->

<script>
document.getElementById('fileInput').addEventListener('change', function(event) {
    let fileName = event.target.files.length > 0 ? event.target.files[0].name : "Glissez et déposez un fichier à téléverser";
    document.getElementById('fileName').innerHTML = fileName;
});
</script>
@endsection
