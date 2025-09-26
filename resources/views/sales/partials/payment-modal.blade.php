<div class="modal fade" id="payment-modal-form" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmation de Paiement</h5>
                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="payment-form" action="{{ route('sales.payment') }}" data-url="{{ route('sales.payment') }}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="mb-3">
                        <label for="amount-received">Montant Reçu</label>
                        <input type="number" class="form-control" id="amount-received" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount-payable">Montant à Payer</label>
                        <input type="number" class="form-control" id="amount-payable" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="payment-method">Type de Paiement</label>
                        <select class="form-control" id="payment-method" required>
                            <option value="espece">Espèce</option>
                            <option value="orange_money">Orange Money</option>
                            <option value="wave">Wave</option>
                            <option value="mtn_momo">MTN MoMo</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" id="submit-payment" class="btn btn-success" disabled>Valider</button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>