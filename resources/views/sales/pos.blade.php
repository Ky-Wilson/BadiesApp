<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords"
        content="logiciel de gestion de stock ">
    <meta name="author" content="Romeo kouassi">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="Romeo kouassi, {{ $settings->entreprise }}">
    <title>{{ $settings->entreprise }} || TABLEAU DE BORD</title>

    <script src="{{asset('assets/js/theme-script.js')}}" type="text/javascript"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">

    <!-- animation CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

    <!-- Bootstrap Tagsinput CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toatr.css')}}" >
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.theme.default.min.css') }}">
    
    <style>
        #scanner-container {
            width: 100%;
            max-width: 400px;
            height: 300px;
            /*border: 2px solid #000;*/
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
            background-image: url('../assets/img/bg.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            opacity: 0.7; /* Ajustez l'opacité selon vos besoins */
            z-index: -1;
        }
        .btn.btn-orange {
            background-color: #E04F16 !important;
            border: 1px solid #E04F16 !important;
            color: #ffffff;
            box-shadow: 0 4px 20px rgba(224, 79, 22, 0.15);
        }


    </style>

</head>

<body>
    <div class="main-wrapper">
        <!-- Header -->
        @include('partials.header')
        <!-- /Header -->
    
        <div class="page-wrapper pos-pg-wrapper ms-0">
            <div class="content pos-design p-10">
                <div class="row align-items-start pos-wrapper">
                    <h3 class="mb-3">Gestion des Ventes</h3>
                    <div class="col-lg-8 ps-0">
                        <div class="container">
                            <div class="input-blocks d-flex">
                                <input type="text" id="search" class="form-control me-2" placeholder="Rechercher un produit" style="height: 50px">
                            </div>
                            <table class="table mt-3">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Type</th>
                                        <th>Qté Disp</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="product-list"></tbody>
                            </table>
                            <h3>Panier</h3>
                            <table class="table mb-10">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Quantité</th>
                                        <th>Montant</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cart"></tbody>
                            </table>
                            <div class="d-flex justify-content-between mt-3 mb-3">
                                <span class="btn btn-secondary">Montant Total : <span id="total-price">0 FCFA</span></span>

                                <div>
                                    <button class="btn btn-orange btn-pause">
                                        <i data-feather="pause"></i> Mettre en pause
                                    </button>
                                    <button class="btn btn-success btn-payer" data-bs-toggle="modal" data-bs-target="#payment-modal-form">
                                        <i data-feather="credit-card"></i> Payer
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <!-- Dans la section des ventes en pause du HTML -->
                        <div class="card table-list-card">
                            <h3>Ventes en pause</h3>
                            <div class="card-body">
                                @if($sales_pause->isNotEmpty())
                                    <div class="table-responsive sale-list">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Total</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($sales_pause as $sale)
                                                    <tr data-id="{{ $sale->id }}">
                                                        <td>{{ $sale->created_at->translatedFormat('d M Y') }}</td>
                                                        <td>{{ number_format($sale->montant_total, 0, ' ', ' ') }} FCFA</td>
                                                        <td>
                                                            <button class="btn btn-info edit-icon">
                                                                <i data-feather="rotate-ccw"></i> Reprendre
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-center text-danger">Pas de vente en pause</p>
                                @endif
                            </div>
                        </div>
                        <div class="card table-list-card">
                            <h3>Ventes validées</h3>
                            <div class="card-body">
                                @if($sales->isNotEmpty())
                                    <div class="table-responsive sale-list">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Total</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($sales as $sale)
                                                    <tr>
                                                        <td>{{ $sale->created_at->translatedFormat('d M Y') }}</td>
                                                        <td>{{ number_format($sale->montant_total, 0, ' ', ' ') }} FCFA</td>
                                                        <td>
                                                            <a class="me-2 edit-icon p-2" data-bs-toggle="modal" data-bs-target="#print-receipt-{{ $sale->id }}">
                                                                <i data-feather="printer" class="feather-rotate-ccw"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @foreach($sales as $sale)
                                        @include('sales.partials.receipt-modal', ['sale' => $sale])
                                    @endforeach
                                @else
                                    <p class="text-center text-danger">Pas encore de vente</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        @include('sales.partials.payment-modal')
    </div>
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script>
    $(document).ready(function () {
    let cart = [];

    // Recherche en temps réel des produits
    $('#search').on('keyup', function () {
        let query = $(this).val().trim();
        if (query.length > 2) {
            $.ajax({
                url: "{{ route('sales.search.products') }}",
                type: 'GET',
                data: { query },
                dataType: 'json',
                success: function (products) {
                    $('#product-list').empty();
                    products.forEach(product => {
                        $('#product-list').append(`
                            <tr>
                                <td>${product.name}</td>
                                <td>${product.price} FCFA</td>
                                <td>${product.type}</td>
                                <td>
                                    <input type='number' value='${product.quantity}' min='1' max='${product.quantity}' class='product-qty' data-id='${product.id}' disabled>
                                </td>
                                <td>
                                    <button class="btn btn-success add-to-cart" 
                                        data-id="${product.id}" 
                                        data-name="${product.name}" 
                                        data-price="${product.price}" 
                                        data-quantity="${product.quantity}">
                                        Ajouter
                                    </button>
                                </td>
                            </tr>
                        `);
                    });
                }
            });
        }
    });

    // Ajouter au panier
    $(document).on('click', '.add-to-cart', function () {
        let productId = $(this).data('id');
        let productName = $(this).data('name');
        let productPrice = $(this).data('price');
        let stockAvailable = $(this).data('quantity');
        addToCart(productId, productName, productPrice, stockAvailable);
    });

    function addToCart(id, name, price, stock) {
        let existingRow = $(`#cart tr[data-id='${id}']`);
        if (existingRow.length > 0) {
            let qtyInput = existingRow.find('.cart-qty');
            let newQty = parseInt(qtyInput.val()) + 1;
            if (newQty > stock) {
                Swal.fire("Erreur", "Stock insuffisant", "error");
                return;
            }
            qtyInput.val(newQty);
        } else {
            $('#cart').append(`
                <tr data-id="${id}">
                    <td data-name="${name}">${name}</td>
                    <td>${price} FCFA</td>
                    <td>
                        <input type="number" class="cart-qty" value="1" min="1" max="${stock}" data-price="${price}" style="width: 50px;">
                    </td>
                    <td class="total-price">${price} FCFA</td>
                    <td><button class="btn btn-danger remove-from-cart" data-id="${id}">X</button></td>
                </tr>
            `);
        }
        updateCartData();
        updateTotal();
    }

    function updateCartData() {
        cart = [];
        $('#cart tr').each(function () {
            let id = $(this).data('id');
            let qty = parseInt($(this).find('.cart-qty').val());
            let price = parseFloat($(this).find('.cart-qty').data('price'));
            let name = $(this).find('td:first').data('name');
            cart.push({ product_id: id, quantity: qty, price, name });
        });
    }

    function updateTotal() {
        let total = 0;
        $('#cart tr').each(function () {
            let qty = parseInt($(this).find('.cart-qty').val()) || 0;
            let price = parseFloat($(this).find('.cart-qty').data('price')) || 0;
            let subtotal = qty * price;
            total += subtotal;
            $(this).find('.total-price').text(subtotal.toFixed(2) + " FCFA");
        });
        $('#total-price').text(total.toFixed(2) + " FCFA");
        $('#amount-payable').val(total.toFixed(2));
        
        // Active ou désactive les boutons selon si le panier est vide
        if (total > 0) {
            $('.btn-pause').prop('disabled', false);
            $('.btn-payer').prop('disabled', false);
        } else {
            $('.btn-pause').prop('disabled', true);
            $('.btn-payer').prop('disabled', true);
        }
    }

    $(document).on('change', '.cart-qty', function () {
        let maxStock = parseInt($(this).attr('max'));
        if (parseInt($(this).val()) > maxStock) {
            Swal.fire("Erreur", "Quantité dépassant le stock disponible", "error");
            $(this).val(maxStock);
        }
        updateCartData();
        updateTotal();
    });

    $(document).on('click', '.remove-from-cart', function () {
        $(this).closest('tr').remove();
        updateCartData();
        updateTotal();
    });

    const barcodeInput = $('#search');
    let scanTimeout;
    
    // Focus automatique sur le champ de scan au chargement et après chaque scan
    
	/*
	function focusOnBarcodeInput() {
        barcodeInput.focus();
    }
	*/
    
    // Focus initial
    //focusOnBarcodeInput();
    
    // Capture des codes-barres scannés
    barcodeInput.on('keypress', function(event) {
        if (event.key === "Enter") {
            event.preventDefault();
            const barcode = barcodeInput.val().trim();
            
            if (barcode !== "") {
                // Afficher un indicateur de chargement
                showLoading(true);
                
                $.ajax({
                    url: "{{ route('sales.search.barcode') }}",
                    type: 'GET',
                    data: { barcode: barcode },
                    dataType: 'json',
                    success: function(product) {
                        showLoading(false);
                        
                        // Produit trouvé - l'ajouter au panier
                        addToCart(product.id, product.name, product.price, 1);
                        
                        // Animation de confirmation visuelle
                        showScanSuccess(product);
                    },
                    error: function(xhr) {
                        showLoading(false);
                        
                        // Gestion des différents cas d'erreur
                        if (xhr.status === 404) {
                            Swal.fire({
                                title: "Produit introuvable",
                                text: "Le code-barres scanné ne correspond à aucun produit.",
                                icon: "warning",
                                timer: 2000
                            });
                        } else if (xhr.status === 400) {
                            const response = JSON.parse(xhr.responseText);
                            Swal.fire({
                                title: "Attention",
                                text: response.message || "Erreur de scannage",
                                icon: "warning",
                                timer: 2000
                            });
                        } else {
                            Swal.fire({
                                title: "Erreur",
                                text: "Problème de connexion au serveur",
                                icon: "error"
                            });
                        }
                    },
                    complete: function() {
                        // Vider le champ et refocus après traitement
                        barcodeInput.val("");
                        
                        // Délai court pour permettre aux alertes de s'afficher avant de refocaliser
                        clearTimeout(scanTimeout);
                        scanTimeout = setTimeout(focusOnBarcodeInput, 300);
                    }
                });
            }
        }
    });
    
    
    // Fonctions d'interface utilisateur
    function showLoading(isLoading) {
        if (isLoading) {
            // Afficher un indicateur de chargement près du champ de scan
            $('#scan-indicator').html('<i class="fas fa-spinner fa-spin"></i>');
        } else {
            $('#scan-indicator').empty();
        }
    }
    
    function showScanSuccess(product) {
        // Flash de confirmation visuelle
        const flashElement = $('<div class="scan-flash"></div>')
            .append(`<img src="${product.image || '{{ asset("assets/img/default.jpg") }}'}" alt="${product.name}">`)
            .append(`<span>${product.name}</span>`)
            .appendTo('body');
            
        setTimeout(() => flashElement.remove(), 800);
    }

    // Mettre une vente en pause
    $('.btn-pause').on('click', function() {
        updateCartData();
        if (cart.length === 0) {
            Swal.fire("Erreur", "Panier vide. Impossible de mettre en pause.", "warning");
            return;
        }

        Swal.fire({
            title: "Mettre en pause",
            text: "Voulez-vous mettre cette vente en pause?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Oui",
            cancelButtonText: "Non"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('sales.pause') }}",
                    type: "POST",
                    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                    data: {
                        montant_total: parseFloat($('#total-price').text()),
                        products: cart
                    },
                    success: function(response) {
                        Swal.fire("Succès", "Vente mise en pause avec succès!", "success")
                            .then(() => {
                                location.reload();
                            });
                    },
                    error: function() {
                        Swal.fire("Erreur", "Problème lors de la mise en pause", "error");
                    }
                });
            }
        });
    });

    // Reprendre une vente en pause
    $(document).on('click', '.edit-icon', function() {
        let saleRow = $(this).closest('tr');
        let saleId = saleRow.data('id') || saleRow.find('td:first').text();
        
        $.ajax({
            url: "{{ route('sales.resume') }}",
            type: "GET",
            data: { sale_id: saleId },
            dataType: 'json',
            success: function(response) {
                $('#cart').empty();
                cart = [];
                console.log(response.items);
                response.items.forEach(item => {
                    $('#cart').append(`
                        <tr data-id="${item.product_id}">
                            <td data-name="${item.product_name}">${item.product_name}</td>
                            <td>${item.price} FCFA</td>
                            <td>
                                <input type="number" class="cart-qty" value="${item.quantity}" min="1" max="${item.stock}" data-price="${item.price}" style="width: 50px;">
                            </td>
                            <td class="total-price">${(item.price * item.quantity).toFixed(2)} FCFA</td>
                            <td><button class="btn btn-danger remove-from-cart" data-id="${item.product_id}">X</button></td>
                        </tr>
                    `);
                });
                
                updateCartData();
                updateTotal();
                Swal.fire("Succès", "Vente reprise avec succès!", "success");
                
                // Supprimer la vente en pause
                $.ajax({
                    url: "{{ route('sales.delete.pause') }}",
                    type: "POST",
                    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                    data: { sale_id: saleId },
                    success: function() {
                        saleRow.remove();
                    }
                });
            },
            error: function() {
                Swal.fire("Erreur", "Impossible de reprendre cette vente", "error");
            }
        });
    });

    // Mise à jour du total lorsque le modal de paiement s'ouvre
    $('#payment-modal-form').on('show.bs.modal', function () {
        updateTotal();
    });

    // Calcul automatique du montant à rendre
    $('#amount-received').on('input', function() {
        let total = parseFloat($('#amount-payable').val()) || 0;
        let received = parseFloat($(this).val()) || 0;
        let change = received - total;
        
        $('#amount-change').val(change >= 0 ? change.toFixed(2) : '0.00');
        
        // Activer/désactiver le bouton de validation selon si le montant est suffisant
        if (received >= total && total > 0) {
            $('#submit-payment').prop('disabled', false);
        } else {
            $('#submit-payment').prop('disabled', true);
        }
    });

    // Traitement du paiement
    $('#payment-form').on('submit', function (event) {
        event.preventDefault();
        updateCartData();

        let total = parseFloat($('#amount-payable').val());
        let received = parseFloat($('#amount-received').val());

        if (received < total) {
            Swal.fire("Erreur", "Montant insuffisant !", "error");
            return;
        }

        $.ajax({
            url: $(this).attr("action"),
            type: "POST",
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            data: {
                montant_total: total,
                montant_paiement: received,
                payment_method: $("#payment-method").val(),
                products: cart
            },
            success: function (response) {
                Swal.fire("Succès", "Paiement enregistré avec succès !", "success")
                    .then(() => {
                        generateReceipt(total, received, cart);
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    });
            },
            error: function() {
                Swal.fire("Erreur", "Problème lors du traitement du paiement", "error");
            }
        });
    });

    function generateReceipt(total, received, cart) {
        let itemsHtml = cart.map(item => `
            <div class="item">
                <div class="row">
                    <span class="left">${item.name}</span>
                    <span class="right">${item.quantity}X</span>
                </div>
                <div class="row">
                    <span class="left">PU: ${item.price.toLocaleString()} FCFA</span>
                    <span class="right">${(item.quantity * item.price).toLocaleString()} FCFA</span>
                </div>
            </div>
        `).join('');

        let receiptWindow = window.open('', '', 'width=400,height=600');
        receiptWindow.document.write(`
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Reçu ${Math.floor(Math.random() * 100000)}</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        font-size: 12px;
                        width: 90mm;
                        margin: auto;
                        padding: 15px;
                        border: 1px solid #000;
                        text-align: center;
                        background: #f8f8f8;
                    }
                    
                    h2, h3, p {
                        margin: 5px 0;
                    }
                    .divider {
                        border-bottom: 2px dashed #000;
                        margin: 10px 0;
                    }
                    .row {
                        display: flex;
                        justify-content: space-between;
                        font-size: 12px;
                    }
                    .left {
                        text-align: left;
                    }
                    .right {
                        text-align: right;
                    }
                    .total-section {
                        font-weight: bold;
                        font-size: 1em;
                    }
                    .btn-print {
                        margin-top: 15px;
                        padding: 8px;
                        background: #000;
                        color: #fff;
                        text-align: center;
                        border: none;
                        cursor: pointer;
                        width: 100%;
                    }
                    .item {
                        margin-bottom: 5px;
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>{{ $settings->entreprise }}</h2>
                    <p>Tel: +225 {{ $settings->no_telephone . ' / '. $settings->no_telephone2 }}</p>
                    <p>{{ $settings->adresse }}</p>
                </div>
                <div class="divider"></div>
                <p><strong>Reçu de vente</strong></p>
                <p>${new Date().toLocaleString()}</p>
                <div class="divider"></div>
                <p><strong>N° Facture:</strong> ${Math.floor(Math.random() * 100000)}</p>
                <p><strong>Caissier(re):</strong> {{ Auth::user()->nom }} {{ Auth::user()->prenom }}</p>
                <div class="divider"></div>
                <h3>Désignations:</h3>
                <div>${itemsHtml}</div>
                <div class="divider"></div>
                <p class="total-section">TOTAL: ${total.toFixed(2)} FCFA</p>
                <p>Montant reçu: ${received.toFixed(2)} FCFA</p>
                <p>Rendu: ${(received - total).toFixed(2)} FCFA</p>
                <p>Moyen de paiement: ${$("#payment-method option:selected").text()}</p>
                <div class="divider"></div>
                <p>{{ $settings->message }}</p>
                <p>Merci et à bientôt!</p>
                <button class="btn-print" onclick="window.print(); window.close();">Imprimer</button>
            </body>
            </html>
        `);
        receiptWindow.document.close();
    }

    // Initialisation: désactiver les boutons si panier vide
    updateTotal();
});
</script>


<!-- Feather Icon JS -->
<script src="{{asset('assets/js/feather.min.js')}}" type="text/javascript"></script>

<script src="{{asset('assets/js/jquery.dataTables.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/js/dataTables.bootstrap5.min.js')}}" type="text/javascript"></script>

<!-- Slimscroll JS -->
<script src="{{asset('assets/js/jquery.slimscroll.min.js')}}" type="text/javascript"></script>

<!-- Bootstrap Core JS -->
<script src="{{asset('assets/plugins/select2/js/select2.min.js')}}" type="text/javascript"></script>

<script src="{{asset('assets/plugins/summernote/summernote-bs4.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/js/bootstrap.bundle.min.js')}}" type="text/javascript"></script>
<!-- Chart JS -->
<script src="{{asset('assets/plugins/apexchart/apexcharts.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/plugins/apexchart/chart-data.js')}}" type="text/javascript"></script>

<script src="{{asset('assets/js/moment.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/js/bootstrap-datetimepicker.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')}}" type="text/javascript"></script>

<!-- Sweetalert 2 -->
<script src="{{asset('assets/plugins/sweetalert/sweetalert2.all.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/plugins/sweetalert/sweetalerts.min.js')}}" type="text/javascript"></script>

<!-- toastr  -->
<script src="{{asset('assets/plugins/toastr/toastr.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/plugins/toastr/toastr.min.js')}}" type="text/javascript"></script>

<!-- Custom JS -->

<script src="{{asset('assets/js/script.js')}}" type="text/javascript"></script>

<script src="{{asset('assets/plugins/owlcarousel/owl.carousel.min.js')}}" type="text/javascript"></script>

<script src="{{asset('assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')}}" data-cf-settings="c90320d9420f87347508a3f0-|49" defer=""></script>


<script>
    @if (Session::has('message'))
        var type = "{{ Session::get('alert-type', 'info') }}"
        switch (type) {
            case 'info':

                toastr.options.timeOut = 10000;
                toastr.info("{{ Session::get('message') }}");
                var audio = new Audio('audio.mp3');
                audio.play();
                break;
            case 'success':

                toastr.options.timeOut = 10000;
                toastr.success("{{ Session::get('message') }}");
                var audio = new Audio('audio.mp3');
                audio.play();

                break;
            case 'warning':

                toastr.options.timeOut = 10000;
                toastr.warning("{{ Session::get('message') }}");
                var audio = new Audio('audio.mp3');
                audio.play();

                break;
            case 'error':

                toastr.options.timeOut = 10000;
                toastr.error("{{ Session::get('message') }}");
                var audio = new Audio('audio.mp3');
                audio.play();

                break;
        }
    @endif
</script>
<script>
@if (session('success'))
    Swal.fire({
        title: "Succès",
        text: "{{ session('success') }}",
        icon: "success"
    });
@endif
@if (session('warning'))
Swal.fire({
        title: "Désolé",
        html: "{{ session('warning') }}",
        icon: "warning"
    });
@endif
@if (session('error'))
    Swal.fire({
            title: "Erreur",
            text: "{{ session('error') }}",
            icon: "error"
    });
@endif
@if ($errors->any())
    Swal.fire({
            title: "Erreurs",
            text: "{{ $errors->first() }}",
            icon: "error"
    });
@endif
</script>
</body>

</html>
