<!-- Add Purchase -->
<div class="modal fade" id="add-commande">
    <div class="modal-dialog purchase modal-dialog-centered stock-adjust-modal">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Enregistrer un commande</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="commande-form" method="POST" data-url="{{ route('purchases.store') }}">
                            @csrf
                            <div class="row">
                                @if(Auth::user()->role->name == 'Administrateur')
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Magasin</label>
                                            <select class="form-control" name="magasin_id">
                                                <option value="">Choisir</option>
                                                @foreach($magasins as $magasin)
                                                    <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>{{ $magasin->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('magasin_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                @endif
                                @if(Auth::user()->role->name !== 'Administrateur')
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Magasin</label>
                                            <input type="text" name="magasin_id" class="form-control" value="{{ Auth::user()->magasin->name ?? '' }}" disabled>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3 add-product">
                                        <label class="form-label">Fournisseur</label>
                                        <select class="form-control" name="fournisseur_id">
                                            <option value="">Choisir</option>
                                            @foreach($fournisseurs as $fournisseur)
                                                <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('fournisseur_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input-blocks">
                                        <label> Produit(s)</label>
                                        <input type="text" id="search" placeholder="Entrer le nom du produit ici">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="modal-body-table">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Nom</th>
                                                        <th>Prix</th>
                                                        <th>Quantité</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="product-list"></tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-12">
                                    <div class="modal-body-table">
                                        <div class="table-responsive">
                                            <table class="table">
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
                                        </div>

                                        <div class="d-flex justify-content-between mt-3">
                                            <span class="btn btn-secondary">Montant Total : <span id="total-price">0 FCFA</span></span>
                                            
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="input-blocks summer-description-box">
                                    <label>Notes</label>
                                    <textarea class="form-control h-100" rows="5" name="notes">{{ old('notes') }}</textarea>
                                    <p class="mt-1">Maximum 60 caractères</p>
                                    @error('notes')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="modal-footer-btn">
                                    <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-submit">Valider la commande</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Add Purchase -->
<script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
<script>
   $(document).ready(function () {
    let cart = [];
    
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
                                <td>
                                    <input type="number" value="1" min="1" max="${product.quantity}" class="product-qty" data-id="${product.id}">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-success add-to-cart" 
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
        let productPrice = parseFloat($(this).data('price'));
        let stockAvailable = parseInt($(this).data('quantity'));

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
                    <td>${name}</td>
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
            cart.push({ product_id: id, quantity: qty, price });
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
    }

    $(document).on('change', '.cart-qty', function () {
        updateCartData();
        updateTotal();
    });

    $(document).on('click', '.remove-from-cart', function () {
        $(this).closest('tr').remove();
        updateCartData();
        updateTotal();
    });

    $("#commande-form").on("submit", function (event) {
        event.preventDefault();
        updateCartData();

        let totalAmount = parseFloat($("#total-price").text()) || 0;
        if (isNaN(totalAmount) || totalAmount <= 0) {
            Swal.fire("Erreur", "Le montant total est invalide.", "error");
            return;
        }


        let formData = {
            montant_total: totalAmount,
            magasin_id: $("select[name='magasin_id']").val(),
            notes: $("textarea[name='notes']").val(),
            fournisseur_id: $("select[name='fournisseur_id']").val() || ' ',
            products: cart
        };

        $(".btn-submit").prop("disabled", true);

        $.ajax({
            url: $("#commande-form").data("url"),
            type: "POST",
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            data: JSON.stringify(formData),
            contentType: "application/json",
            success: function () {
                Swal.fire("Succès", "Paiement enregistré avec succès !", "success").then(() => {
                    setTimeout(() => { location.reload(); }, 2000);
                });
            },
            error: function (xhr) {
                $(".btn-submit").prop("disabled", false);
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = Object.values(errors).flat().map(msg => `• ${msg}`).join('<br>');
                    Swal.fire({ icon: "error", title: "Erreurs de validation", html: errorMessages });
                } else if (xhr.responseJSON?.error) {
                    Swal.fire({ icon: "error", title: "Erreur", text: xhr.responseJSON.error });
                } else {
                    Swal.fire("Erreur", "Une erreur est survenue lors du paiement", "error");
                }
            }
        });
    });
});

</script>

