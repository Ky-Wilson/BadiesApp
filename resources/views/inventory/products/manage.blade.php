@extends('layouts.app')
@section('content')
 <!-- Fontawesome CSS -->
 <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <style>
        #scanner-container {
            max-width: 400px;
            height: 300px;
            display: block;
        }
        #scanner {
            width: 100%;
            height: 100%;
        }
        body {
            position: relative;
            margin: 0;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('{{ asset('assets/img/bg.jpeg') }}') center/cover no-repeat fixed;
            opacity: 0.7;
            z-index: -1;
        }
    </style>

    <div class="page-wrapper pos-pg-wrapper ms-0">
        <div class="content pos-design p-10">
            <div class="row align-items-start pos-wrapper">
                <h3 class="mb-3">Gestion des Stocks</h3>
                <div class="col-lg-12 ps-0">
                    <div class="container">
                        <div class="input-blocks d-flex">
                            <input type="text" id="search" class="form-control me-2" placeholder="Rechercher un produit" style="height: 50px">
                        </div>
                        <table class="table mt-3">
                            <thead>
                                <tr>
                                    <th>
                                        <label class="checkboxs">
                                            <input type="checkbox" id="select-all">
                                            <span class="checkmarks"></span>
                                        </label>
                                    </th>
                                    <th>Produit</th>
                                    <th>Type</th>
                                    <th>Magasin</th>
                                    <th>Prix</th>
                                    <th>Quantité</th>
                                    <th>Créé par</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="product-list"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container for dynamically created modals -->
    <div id="modals-container"></div>

    <!-- Feather Icons JS -->
    <script src="{{ asset('assets/js/feather.min.js') }}"></script>
    <!-- Bootstrap JS (needed for modals) -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            // Initialize Feather Icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
            
            // Product search functionality
            $('#search').on('keyup', function () {
                let query = $(this).val().trim();
                if (query.length > 2) {
                    $.ajax({
                        url: "{{ route('sales.search.products') }}",
                        type: 'GET',
                        data: { query },
                        dataType: 'json',
                        success: function (products) {
                            let productList = $('#product-list');
                            let modalsContainer = $('#modals-container');
                            
                            // Clear previous content
                            productList.empty();
                            modalsContainer.empty();
                            
                            if (products.length === 0) {
                                productList.append('<tr><td colspan="8" class="text-center">Aucun produit trouvé</td></tr>');
                                return;
                            }
                            
                            products.forEach(product => {
                                // Append table row
                                productList.append(`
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
                                                    <img src="${product.image ? `{{ asset('images/products/') }}/${product.image}` : `{{ asset('assets/img/default.jpg') }}`}" alt="image-${product.name}">
                                                </a>
                                                <a href="javascript:void(0);">${product.name.length > 15 ? product.name.substring(0, 15) + '...' : product.name}</a>
                                            </div>
                                        </td>
                                        <td>${product.type || '-'}</td>
                                        <td>${product.magasin ? product.magasin.name : '-'}</td>
                                        <td>${new Intl.NumberFormat().format(product.price)} FCFA</td>
                                        <td>${product.quantity}</td>
                                        <td>${product.user ? product.user.nom + ' ' + product.user.prenom : '-'}</td>
                                        <td class="action-table-data">
                                            <div class="edit-delete-action">
                                                <a class="me-2 edit-icon p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-product-${product.id}">
                                                    <i data-feather="plus-square"></i>
                                                </a>
                                                <a class="me-2 edit-icon p-2" href="{{ route('inventory.products.details', '') }}/${product.id}">
                                                    <i data-feather="eye"></i>
                                                </a>
                                                <a class="me-2 p-2" href="{{ route('inventory.products.edit', '') }}/${product.id}">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <a class="confirm-text p-2" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('delete-product-${product.id}').submit();">
                                                    <i data-feather="trash-2"></i>
                                                </a>
                                                <form id="delete-product-${product.id}" action="{{ route('inventory.products.delete', '') }}/${product.id}" method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                `);
                                
                                // Append modal to separate container
                                modalsContainer.append(`
                                    <div class="modal fade" id="edit-product-${product.id}" tabindex="-1" aria-labelledby="editProductLabel-${product.id}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered custom-modal-two">
                                            <div class="modal-content">
                                                <div class="modal-header border-0 custom-modal-header">
                                                    <h4 id="editProductLabel-${product.id}">Mettre à jour la quantité de ${product.name}</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('inventory.products.update_quantity', '') }}/${product.id}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="mb-3">
                                                            <label class="form-label">Quantité actuelle</label>
                                                            <input type="text" class="form-control" value="${product.quantity}" readonly disabled>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Quantité</label>
                                                            <p><i>Note : Cette nouvelle valeur va s'ajouter à l'ancienne.</i></p>
                                                            <input type="number" name="quantity" class="form-control" value="0" required>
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
                                `);
                            });
                            
                            // Re-initialize Feather Icons for dynamically added content
                            if (typeof feather !== 'undefined') {
                                feather.replace();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching products:", error);
                            $('#product-list').html('<tr><td colspan="8" class="text-center">Erreur lors de la recherche. Veuillez réessayer.</td></tr>');
                        }
                    });
                } else if (query.length === 0) {
                    $('#product-list').empty();
                    $('#modals-container').empty();
                }
            });

            // Select all checkbox functionality
            $('#select-all').on('change', function() {
                $('#product-list input[type="checkbox"]').prop('checked', $(this).prop('checked'));
            });
        });
    </script>
@endsection