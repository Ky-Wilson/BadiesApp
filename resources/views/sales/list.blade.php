@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Liste des ventes</h4>
            <h6>Gérer toutes les ventes
                @if(Auth::user()->role->name == 'Administrateur' && session('active_store_name'))
                    - {{ session('active_store_name') }}
                @endif
            </h6>
        </div>
    </div>
</div>
<div class="card">
    <div class="widget-content widget-content-area p-3">
        <form action="{{ route('sales.search') }}" method="GET">
            <div class="row p-1">
                <div class="col-md-3">
                    <label for="start_date">Date début :</label>
                    <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date">Date fin :</label>
                    <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-2">
                    <label for="status">Status :</label>
                    <select class="form-control" name="status">
                        <option value="">Tous</option>
                        <option value="terminé" {{ request('status') == 'terminé' ? 'selected' : '' }}>Terminé</option>
                        <option value="retourné" {{ request('status') == 'retourné' ? 'selected' : '' }}>Retourné</option>
                        <option value="en pause" {{ request('status') == 'en pause' ? 'selected' : '' }}>En pause</option>
                        <option value="annulé" {{ request('status') == 'annulé' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>
                <div class="col-md-4 p-2">
                    <button type="submit" class="btn btn-primary btn-md mt-2">Rechercher</button>
                    <button type="button" class="btn btn-success btn-md mt-2" onclick="exportFilteredSales()">Exporter Excel</button>


                    <button type="button" class="btn btn-info btn-md mt-2" onclick="generateFullReport()">
                        <i data-feather="file-text"></i> Rapport PDF
                    </button>
                </div>
            </div>
            <br>
            
        </form>
        
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        @if($sales->isNotEmpty())
            <div class="table-responsive sale-list">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Montant Payé</th>
                            <th>Montant Due</th>
                            <th>Status</th>
                            <th>Créé par</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr>
                                <td>{{ $sale->reference }}</td>
                                <td>{{ $sale->created_at->translatedFormat('d M Y') }}</td>
                                
                                <td>{{ number_format($sale->montant_total, 0, ' ', ' ') }} FCFA</td>
                                <td>{{ number_format($sale->montant_paiement, 0, ' ', ' ') }} FCFA</td>
                                <td>{{ number_format(abs($sale->montant_due), 0, ' ', ' ') }} FCFA</td>
                                <td>
                                    <span class="badge {{ $sale->status == 'terminé' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </td>
                                <td>{{ $sale->user->nom }} {{ $sale->user->prenom }}</td>
                                <td class="action-table-data">
                                    <a class="me-2 edit-icon p-2" data-bs-toggle="modal" data-bs-target="#print-receipt-{{ $sale->id }}">
                                        <i data-feather="printer" class="feather-rotate-ccw"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                 <!-- Pagination Personnalisée -->
                 @if ($sales->hasPages())
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-end">
                            {{-- Lien vers la page précédente --}}
                            <li class="page-item {{ $sales->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $sales->previousPageUrl() }}" tabindex="-1" aria-disabled="{{ $sales->onFirstPage() }}">retour</a>
                            </li>
            
                            {{-- Liens des pages --}}
                            @foreach ($sales->links()->elements[0] as $page => $url)
                                @if(is_string($page))
                                    <li class="page-item disabled"><a class="page-link">{{ $page }}</a></li>
                                @else
                                    <li class="page-item {{ $page == $sales->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
            
                            {{-- Lien vers la page suivante --}}
                            <li class="page-item {{ $sales->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $sales->nextPageUrl() }}">Suivant</a>
                            </li>
                        </ul>
                    </nav>
                @endif
            </div>

            @foreach($sales as $sale)
            <!-- Modal Print Receipt -->
            <div class="modal fade modal-default" id="print-receipt-{{ $sale->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="width: 90mm; margin: auto;">
                        <div class="modal-body" id="receipt-content-{{ $sale->id }}">
                            <div class="bg-white p-6 max-w-md mx-auto rounded-lg shadow-xl">
                                <div id="receipt-for-print-{{ $sale->id }}" class="bg-white p-4" style="width: 80mm; margin: auto;">
                                    <div class="text-center mb-4">
                                        <h2 class="text-2xl font-bold mb-1">{{ $settings->entreprise }}</h2>
                                        <p class="text-sm mb-0">Tel: {{ $settings->no_telephone . ' / '. $settings->no_telephone2 }}</p>
                                        <p class="text-sm">{{ $settings->adresse }}</p>
                                        <hr class="my-2" style="color: black">
                                        <p class="text-sm mb-0">Reçu de vente</p>
                                        <p class="text-sm">{{ $sale->created_at->translatedFormat('d/m/Y à H:i:s') }}</p>
                                        <hr class="my-2" style="color: black">
                                    </div>
            
                                    <div class="border-t border-b py-2 my-2">
                                        <div class="d-flex justify-content-between">
                                            <span>N° Facture:</span>
                                            <span>{{ $sale->reference }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Caissier:</span>
                                            <span>{{ $sale->user->nom }} {{ $sale->user->prenom }}</span>
                                        </div>
                                    </div>
                                    <hr class="my-2" style="color: black">
                                    <div class="my-4">
                                        <h3 class="font-bold mb-2">Désignations:</h3>
                                        @foreach($sale->details as $item)
                                        <div class="border-bottom py-1">
                                            <div class="d-flex justify-content-between">
                                                <span>{{ $item->product->name ?? ' '}}</span>
                                                <span>{{ $item->quantity }}X</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-sm">
                                                <span>PU: {{ number_format($item->price, 0, ' ', ' ') }} FCFA</span>
                                                <span>{{ number_format($item->quantity * $item->price, 0, ' ', ' ') }} FCFA</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
            
                                    <div class="border-top pt-2">
                                        <div class="d-flex justify-content-between font-bold">
                                            <span>TOTAL:</span>
                                            <span>{{ number_format($sale->montant_total, 0, ' ', ' ') }} FCFA</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Montant reçu:</span>
                                            <span>{{ number_format($sale->montant_paiement, 0, ' ', ' ') }} FCFA</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Rendue:</span>
                                            <span>{{ number_format(abs($sale->montant_due), 0, ' ', ' ') }} FCFA</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Moyen paiement:</span>
                                            <span>Espèce</span>
                                        </div>
                                    </div>
            
                                    <div class="text-center mt-4 text-sm">
                                        <p>{{ $settings->message }}</p>
                                        <p>À bientôt</p>
                                    </div>
                                </div>
            
                                <div class="d-flex justify-content-center gap-3 mt-4">
                                    <button onclick="captureReceipt({{ $sale->id }})" class="btn btn-primary">
                                        Imprimer le reçu
                                    </button>
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                                        Fermer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <p class="text-center text-danger">Pas encore de vente</p>
        @endif
    </div>
</div>

<!-- Modal Rapport Périodique -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reportModalLabel">Rapport Périodique des Ventes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="reportContent" class="bg-white p-4">
                    <div class="text-center mb-4">
                        <h2 class="h3 font-bold">{{ $settings->entreprise ?? 'Nom de l\'entreprise' }}</h2>
                        <p class="mb-1">Tel: {{ $settings->no_telephone ?? '' }}{{ isset($settings->no_telephone2) ? ' / ' . $settings->no_telephone2 : '' }}</p>
                        <p class="mb-3">{{ $settings->adresse ?? '' }}</p>
                        <hr>
                        <h3 class="h4">RAPPORT DES VENTES</h3>
                        <p class="mb-0">
                            @if(request('start_date') && request('end_date'))
                                Du {{ \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d/m/Y') }} 
                                au {{ \Carbon\Carbon::parse(request('end_date'))->translatedFormat('d/m/Y') }}
                            @elseif(request('start_date'))
                                À partir du {{ \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d/m/Y') }}
                            @elseif(request('end_date'))
                                Jusqu'au {{ \Carbon\Carbon::parse(request('end_date'))->translatedFormat('d/m/Y') }}
                            @else
                                Toutes les périodes
                            @endif
                        </p>
                        @if(request('status'))
                            <p class="mb-0">Status: {{ ucfirst(request('status')) }}</p>
                        @endif
                        @if(Auth::user()->role->name == 'Administrateur' && session('active_store_name'))
                            <p class="mb-0">Magasin: {{ session('active_store_name') }}</p>
                        @endif
                        <p class="text-muted">Généré le {{ now()->translatedFormat('d/m/Y à H:i:s') }}</p>
                        <hr>
                    </div>

                    @if($sales->isNotEmpty())
                        <!-- Résumé des statistiques -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ $sales->count() }}</h5>
                                        <p class="mb-0">Nombre de ventes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ number_format($sales->sum('montant_total'), 0, ' ', ' ') }} FCFA</h5>
                                        <p class="mb-0">Chiffre d'affaires</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ number_format($sales->sum('montant_paiement'), 0, ' ', ' ') }} FCFA</h5>
                                        <p class="mb-0">Total encaissé</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h5>{{ number_format($sales->sum('montant_due'), 0, ' ', ' ') }} FCFA</h5>
                                        <p class="mb-0">Total rendu</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tableau détaillé -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th>N°</th>
                                        <th>Référence</th>
                                        <th>Date</th>
                                        <th>Montant Total</th>
                                        <th>Montant Payé</th>
                                        <th>Rendu</th>
                                        <th>Status</th>
                                        <th>Caissier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalGeneral = 0; $totalPaye = 0; $totalRendu = 0; @endphp
                                    @foreach($sales as $index => $sale)
                                        @php 
                                            $totalGeneral += $sale->montant_total;
                                            $totalPaye += $sale->montant_paiement;
                                            $totalRendu += abs($sale->montant_due);
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $sale->reference }}</td>
                                            <td>{{ $sale->created_at->translatedFormat('d/m/Y H:i') }}</td>
                                            <td class="text-end">{{ number_format($sale->montant_total, 0, ' ', ' ') }}</td>
                                            <td class="text-end">{{ number_format($sale->montant_paiement, 0, ' ', ' ') }}</td>
                                            <td class="text-end">{{ number_format(abs($sale->montant_due), 0, ' ', ' ') }}</td>
                                            <td>
                                                <span class="badge {{ $sale->status == 'terminé' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ ucfirst($sale->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $sale->user->nom }} {{ $sale->user->prenom }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="3" class="text-end">TOTAUX :</th>
                                        <th class="text-end">{{ number_format($totalGeneral, 0, ' ', ' ') }} FCFA</th>
                                        <th class="text-end">{{ number_format($totalPaye, 0, ' ', ' ') }} FCFA</th>
                                        <th class="text-end">{{ number_format($totalRendu, 0, ' ', ' ') }} FCFA</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Analyse par statut -->
                        @if($sales->groupBy('status')->count() > 1)
                            <div class="mt-4">
                                <h5>Répartition par statut :</h5>
                                <div class="row">
                                    @foreach($sales->groupBy('status') as $status => $statusSales)
                                        <div class="col-md-6 mb-2">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ ucfirst($status) }}</h6>
                                                    <p class="mb-1">Nombre: {{ $statusSales->count() }}</p>
                                                    <p class="mb-0">Montant: {{ number_format($statusSales->sum('montant_total'), 0, ' ', ' ') }} FCFA</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center">
                            <p class="text-muted">Aucune vente trouvée pour cette période</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="printReport()">
                    <i data-feather="printer"></i> Imprimer
                </button>
                <button type="button" class="btn btn-success" onclick="downloadReportPDF()">
                    <i data-feather="download"></i> Télécharger PDF
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
function setActiveStore(storeId, storeName) {
    fetch("{{ route('set_active_store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ store_id: storeId, store_name: storeName })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            // Si nous sommes sur la page des ventes, forcer le rechargement
            const currentPath = window.location.pathname;
            if (currentPath.includes('/sales/list') || currentPath.includes('/sales/pos')) {
                window.location.href = window.location.href.split('?')[0]; // Supprimer les paramètres GET
            } else {
                location.reload(); // Rafraîchir la page pour afficher le nouveau magasin actif
            }
        }
    })
    .catch(error => console.error("Erreur lors de la mise à jour du magasin actif :", error));
}

function captureReceipt(saleId) {
    const { jsPDF } = window.jspdf;
    const receiptElement = document.getElementById(`receipt-for-print-${saleId}`);

    if (!receiptElement) {
        console.error("Élément du reçu non trouvé !");
        return;
    }

    // Configuration
    const pageWidth = 80; // Largeur fixe en mm (pour imprimantes thermiques)
    const maxPageHeight = 297; // Hauteur max d'une page en mm (A4 ou ajustable)
    const padding = 2; // Marge interne en mm
    const scale = 2; // Réduire l'échelle pour éviter des images trop lourdes

    // Capturer le reçu avec html2canvas
    html2canvas(receiptElement, { scale: scale }).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const imgWidth = canvas.width;
        const imgHeight = canvas.height;
        const pageWidthPx = pageWidth * scale; // Largeur en pixels
        const pageHeightPx = maxPageHeight * scale; // Hauteur max en pixels
        const imgHeightMm = (imgHeight / imgWidth) * pageWidth; // Hauteur proportionnelle en mm

        const pdf = new jsPDF("p", "mm", [pageWidth, maxPageHeight]);

        // Si le reçu est court, ajouter une seule page
        if (imgHeightMm <= maxPageHeight) {
            pdf.addImage(imgData, "PNG", padding, padding, pageWidth - 2 * padding, imgHeightMm - 2 * padding);
            const pdfBlob = pdf.output("blob");
            const pdfUrl = URL.createObjectURL(pdfBlob);
            const printWindow = window.open(pdfUrl);

            if (printWindow) {
                printWindow.onload = function () {
                    printWindow.print();
                };
            } else {
                console.error("Erreur lors de l'ouverture de la fenêtre d'impression !");
            }
            return;
        }

        // Pagination pour reçus longs
        let remainingHeightMm = imgHeightMm;
        let currentY = 0;
        let pageIndex = 0;

        // Diviser le contenu en sections logiques
        const elements = receiptElement.querySelectorAll(".border-bottom, .border-top, .border-t, .border-b, hr, h3, p");
        let breakpoints = [];
        let currentHeight = 0;

        // Calculer les hauteurs des éléments pour trouver des points de coupure
        elements.forEach((el, index) => {
            const rect = el.getBoundingClientRect();
            const heightMm = (rect.height / imgWidth) * pageWidth; // Convertir en mm
            currentHeight += heightMm;
            if (currentHeight > maxPageHeight && index > 0) {
                breakpoints.push(currentHeight - heightMm);
                currentHeight = heightMm;
            }
        });

        while (remainingHeightMm > 0) {
            if (pageIndex > 0) {
                pdf.addPage();
            }

            // Calculer la hauteur à afficher sur cette page
            const heightToRender = Math.min(maxPageHeight, remainingHeightMm);
            const canvasSegment = document.createElement("canvas");
            canvasSegment.width = imgWidth;
            canvasSegment.height = (heightToRender / imgHeightMm) * imgHeight;

            // Dessiner le segment de l'image
            const ctx = canvasSegment.getContext("2d");
            ctx.drawImage(
                canvas,
                0,
                (currentY / imgHeightMm) * imgHeight,
                imgWidth,
                canvasSegment.height,
                0,
                0,
                imgWidth,
                canvasSegment.height
            );

            const segmentImgData = canvasSegment.toDataURL("image/png");
            pdf.addImage(segmentImgData, "PNG", padding, padding, pageWidth - 2 * padding, heightToRender - 2 * padding);

            remainingHeightMm -= maxPageHeight;
            currentY += maxPageHeight;
            pageIndex++;

            // Ajuster pour éviter de couper un élément
            if (breakpoints.length > 0 && currentY >= breakpoints[0]) {
                currentY = breakpoints.shift(); // Passer au prochain point de coupure
            }
        }

        // Générer et ouvrir le PDF
        const pdfBlob = pdf.output("blob");
        const pdfUrl = URL.createObjectURL(pdfBlob);
        const printWindow = window.open(pdfUrl);

        if (printWindow) {
            printWindow.onload = function () {
                printWindow.print();
            };
        } else {
            console.error("Erreur lors de l'ouverture de la fenêtre d'impression !");
        }
    }).catch(error => {
        console.error("Erreur lors de la génération du PDF :", error);
    });
}

// Fonction pour imprimer le rapport
function printReport() {
    const reportContent = document.getElementById('reportContent').innerHTML;
    const printWindow = window.open('', '_blank');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Rapport des Ventes</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                @media print {
                    body { font-size: 12px; }
                    .card { border: 1px solid #ddd !important; box-shadow: none !important; }
                    .table { font-size: 11px; }
                    .badge { color: #000 !important; }
                }
                body { font-family: Arial, sans-serif; margin: 20px; }
                .table th, .table td { padding: 8px; }
                .card { margin-bottom: 15px; }
                h2, h3, h4, h5 { color: #333; }
            </style>
        </head>
        <body>
            ${reportContent}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}

// Fonction pour télécharger le rapport en PDF
function downloadReportPDF() {
    const { jsPDF } = window.jspdf;
    const reportElement = document.getElementById('reportContent');
    
    if (!reportElement) {
        console.error("Élément du rapport non trouvé !");
        return;
    }

    // Configuration pour le PDF A4
    const pdf = new jsPDF('p', 'mm', 'a4');
    const pageWidth = 210;
    const pageHeight = 297;
    const margin = 10;
    const contentWidth = pageWidth - 2 * margin;
    
    html2canvas(reportElement, { 
        scale: 2,
        useCORS: true,
        allowTaint: true,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const imgWidth = contentWidth;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        
        let heightLeft = imgHeight;
        let position = margin;
        
        // Première page
        pdf.addImage(imgData, 'PNG', margin, position, imgWidth, imgHeight);
        heightLeft -= (pageHeight - 2 * margin);
        
        // Pages supplémentaires si nécessaire
        while (heightLeft >= 0) {
            pdf.addPage();
            position = heightLeft - imgHeight + margin;
            pdf.addImage(imgData, 'PNG', margin, position, imgWidth, imgHeight);
            heightLeft -= (pageHeight - 2 * margin);
        }
        
        // Générer le nom du fichier
        const now = new Date();
        const dateStr = now.toISOString().split('T')[0];
        const timeStr = now.toTimeString().split(' ')[0].replace(/:/g, '-');
        
        let fileName = 'rapport-ventes-' + dateStr + '-' + timeStr + '.pdf';
        
        // Ajouter la période dans le nom du fichier si spécifiée
        const startDate = "{{ request('start_date') }}";
        const endDate = "{{ request('end_date') }}";
        if (startDate && endDate) {
            fileName = `rapport-ventes-${startDate}-au-${endDate}.pdf`;
        } else if (startDate) {
            fileName = `rapport-ventes-depuis-${startDate}.pdf`;
        } else if (endDate) {
            fileName = `rapport-ventes-jusqu-${endDate}.pdf`;
        }
        
        // Télécharger le PDF
        pdf.save(fileName);
    }).catch(error => {
        console.error("Erreur lors de la génération du PDF :", error);
        alert("Erreur lors de la génération du PDF. Veuillez réessayer.");
    });
}

// Fonction pour générer un rapport Excel (optionnel)
function downloadReportExcel() {
    const params = new URLSearchParams();
    params.append('start_date', "{{ request('start_date') }}");
    params.append('end_date', "{{ request('end_date') }}");
    params.append('status', "{{ request('status') }}");
    params.append('format', 'report');
    
    const url = "{{ route('sales.export') }}?" + params.toString();
    window.open(url, '_blank');
}



// Solution alternative qui fonctionne avec votre contrôleur actuel
// Cette version utilise les données déjà présentes sur la page et fait des requêtes intelligentes

// Fonction pour exporter toutes les données filtrées
function exportFilteredSales() {
    // Récupérer les valeurs des filtres
    const startDate = document.querySelector('input[name="start_date"]').value;
    const endDate = document.querySelector('input[name="end_date"]').value;
    const status = document.querySelector('select[name="status"]').value;
    
    // Construire l'URL avec les paramètres
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (status) params.append('status', status);
    
    // Rediriger vers l'export (votre route existante)
    const exportUrl = "{{ route('sales.export') }}?" + params.toString();
    window.location.href = exportUrl;
}

// Fonction pour récupérer toutes les données via scraping des pages
async function getAllSalesData(startDate, endDate, status) {
    const allSales = [];
    let currentPage = 1;
    let hasMorePages = true;
    
    // Construire l'URL de base
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (status) params.append('status', status);
    
    while (hasMorePages) {
        params.set('page', currentPage);
        const url = "{{ route('sales.search') }}?" + params.toString();
        
        try {
            const response = await fetch(url);
            const html = await response.text();
            
            // Parser le HTML pour extraire les données
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extraire les lignes du tableau
            const rows = doc.querySelectorAll('.sale-list tbody tr');
            
            if (rows.length === 0) {
                hasMorePages = false;
                break;
            }
            
            // Extraire les données de chaque ligne
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 7) {
                    const sale = {
                        reference: cells[0].textContent.trim(),
                        date: cells[1].textContent.trim(),
                        montant_total: cells[2].textContent.replace(/[^\d]/g, ''),
                        montant_paiement: cells[3].textContent.replace(/[^\d]/g, ''),
                        montant_due: cells[4].textContent.replace(/[^\d]/g, ''),
                        status: cells[5].textContent.trim(),
                        user: cells[6].textContent.trim(),
                        created_at: new Date().toISOString() // Approximation
                    };
                    allSales.push(sale);
                }
            });
            
            // Vérifier s'il y a une page suivante
            const nextLink = doc.querySelector('.pagination .page-item:not(.disabled):last-child a');
            if (!nextLink || nextLink.textContent.trim() !== 'Suivant') {
                hasMorePages = false;
            } else {
                currentPage++;
            }
            
        } catch (error) {
            console.error('Erreur lors du chargement de la page:', error);
            hasMorePages = false;
        }
    }
    
    return allSales;
}

// Fonction pour générer le rapport PDF avec toutes les données filtrées
async function generateFullReport() {
    const startDate = document.querySelector('input[name="start_date"]').value;
    const endDate = document.querySelector('input[name="end_date"]').value;
    const status = document.querySelector('select[name="status"]').value;
    
    // Afficher un loader
    const modal = document.getElementById('reportModal');
    const modalBody = modal.querySelector('.modal-body');
    
    // Afficher le modal s'il n'est pas déjà ouvert
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    modalBody.innerHTML = `
        <div class="text-center p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-3">Récupération de toutes les données en cours...</p>
            <div class="progress mt-3">
                <div class="progress-bar" role="progressbar" style="width: 0%" id="loadingProgress"></div>
            </div>
        </div>
    `;
    
    try {
        // Récupérer toutes les données
        const sales = await getAllSalesDataWithProgress(startDate, endDate, status);
        
        if (sales.length > 0) {
            generateReportContent(sales, startDate, endDate, status);
        } else {
            modalBody.innerHTML = `
                <div class="text-center p-4">
                    <h5>Aucune donnée trouvée</h5>
                    <p>Aucune vente ne correspond aux critères sélectionnés.</p>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            `;
        }
    } catch (error) {
        console.error('Erreur:', error);
        modalBody.innerHTML = `
            <div class="alert alert-danger text-center">
                <h5>Erreur</h5>
                <p>Impossible de générer le rapport: ${error.message}</p>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        `;
    }
}

// Version avec indicateur de progression
async function getAllSalesDataWithProgress(startDate, endDate, status) {
    const allSales = [];
    let currentPage = 1;
    let hasMorePages = true;
    let totalPages = 1; // Sera mis à jour après la première requête
    
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (status) params.append('status', status);
    
    while (hasMorePages) {
        params.set('page', currentPage);
        const url = "{{ route('sales.search') }}?" + params.toString();
        
        // Mettre à jour la progression
        const progressBar = document.getElementById('loadingProgress');
        if (progressBar) {
            const progress = Math.min(((currentPage - 1) / totalPages) * 100, 90);
            progressBar.style.width = progress + '%';
        }
        
        try {
            const response = await fetch(url);
            const html = await response.text();
            
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extraire le nombre total de pages à la première itération
            if (currentPage === 1) {
                const paginationLinks = doc.querySelectorAll('.pagination .page-item a');
                if (paginationLinks.length > 0) {
                    const numbers = Array.from(paginationLinks)
                        .map(link => parseInt(link.textContent))
                        .filter(num => !isNaN(num));
                    if (numbers.length > 0) {
                        totalPages = Math.max(...numbers);
                    }
                }
            }
            
            // Extraire les lignes du tableau
            const rows = doc.querySelectorAll('.sale-list tbody tr');
            
            if (rows.length === 0) {
                hasMorePages = false;
                break;
            }
            
            // Extraire les données de chaque ligne
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 7) {
                    // Extraire les montants numériques
                    const montantTotal = parseFloat(cells[2].textContent.replace(/[^\d]/g, '')) || 0;
                    const montantPaiement = parseFloat(cells[3].textContent.replace(/[^\d]/g, '')) || 0;
                    const montantDue = parseFloat(cells[4].textContent.replace(/[^\d]/g, '')) || 0;
                    
                    // Nettoyer le statut
                    const statusBadge = cells[5].querySelector('.badge');
                    const cleanStatus = statusBadge ? statusBadge.textContent.trim().toLowerCase() : cells[5].textContent.trim().toLowerCase();
                    
                    const sale = {
                        reference: cells[0].textContent.trim(),
                        date: cells[1].textContent.trim(),
                        montant_total: montantTotal,
                        montant_paiement: montantPaiement,
                        montant_due: montantDue,
                        status: cleanStatus,
                        user: {
                            nom: cells[6].textContent.trim().split(' ')[0] || '',
                            prenom: cells[6].textContent.trim().split(' ').slice(1).join(' ') || ''
                        },
                        created_at: new Date().toISOString()
                    };
                    allSales.push(sale);
                }
            });
            
            // Vérifier s'il y a une page suivante
            const nextLink = doc.querySelector('.pagination .page-item:not(.disabled):last-child a');
            if (!nextLink || !nextLink.getAttribute('href') || nextLink.textContent.trim() !== 'Suivant') {
                hasMorePages = false;
            } else {
                currentPage++;
            }
            
        } catch (error) {
            console.error('Erreur lors du chargement de la page:', error);
            hasMorePages = false;
        }
        
        // Petit délai pour éviter de surcharger le serveur
        await new Promise(resolve => setTimeout(resolve, 100));
    }
    
    // Finaliser la progression
    const progressBar = document.getElementById('loadingProgress');
    if (progressBar) {
        progressBar.style.width = '100%';
    }
    
    return allSales;
}

// Fonction pour générer le contenu du rapport avec toutes les données
function generateReportContent(sales, startDate, endDate, status) {
    const modal = document.getElementById('reportModal');
    const modalBody = modal.querySelector('.modal-body');
    
    // Calculer les totaux
    let totalGeneral = 0;
    let totalPaye = 0;
    let totalRendu = 0;
    
    sales.forEach(sale => {
        totalGeneral += parseFloat(sale.montant_total) || 0;
        totalPaye += parseFloat(sale.montant_paiement) || 0;
        totalRendu += Math.abs(parseFloat(sale.montant_due)) || 0;
    });
    
    // Générer le contenu du rapport
    const reportContent = `
        <div id="reportContent" class="bg-white p-4">
            <div class="text-center mb-4">
                <h2 class="h3 font-bold">{{ $settings->entreprise ?? 'Nom de l\'entreprise' }}</h2>
                <p class="mb-1">Tel: {{ $settings->no_telephone ?? '' }}{{ isset($settings->no_telephone2) ? ' / ' . $settings->no_telephone2 : '' }}</p>
                <p class="mb-3">{{ $settings->adresse ?? '' }}</p>
                <hr>
                <h3 class="h4">RAPPORT COMPLET DES VENTES</h3>
                <p class="mb-0">
                    ${startDate && endDate ? 
                        `Du ${formatDate(startDate)} au ${formatDate(endDate)}` : 
                        startDate ? `À partir du ${formatDate(startDate)}` : 
                        endDate ? `Jusqu'au ${formatDate(endDate)}` : 
                        'Toutes les périodes'
                    }
                </p>
                ${status ? `<p class="mb-0">Status: ${status.charAt(0).toUpperCase() + status.slice(1)}</p>` : ''}
                @if(Auth::user()->role->name == 'Administrateur' && session('active_store_name'))
                    <p class="mb-0">Magasin: {{ session('active_store_name') }}</p>
                @endif
                <p class="text-muted">Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}</p>
                <p class="text-info"><strong>Rapport complet incluant toutes les pages</strong></p>
                <hr>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5>${sales.length}</h5>
                            <p class="mb-0">Nombre total de ventes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5>${formatNumber(totalGeneral)} FCFA</h5>
                            <p class="mb-0">Chiffre d'affaires total</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5>${formatNumber(totalPaye)} FCFA</h5>
                            <p class="mb-0">Total encaissé</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h5>${formatNumber(totalRendu)} FCFA</h5>
                            <p class="mb-0">Total rendu</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>N°</th>
                            <th>Référence</th>
                            <th>Date</th>
                            <th>Montant Total</th>
                            <th>Montant Payé</th>
                            <th>Rendu</th>
                            <th>Status</th>
                            <th>Caissier</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${sales.map((sale, index) => `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${sale.reference}</td>
                                <td>${sale.date}</td>
                                <td class="text-end">${formatNumber(sale.montant_total)}</td>
                                <td class="text-end">${formatNumber(sale.montant_paiement)}</td>
                                <td class="text-end">${formatNumber(Math.abs(sale.montant_due))}</td>
                                <td>
                                    <span class="badge ${sale.status.includes('terminé') ? 'bg-success' : 'bg-danger'}">
                                        ${sale.status.charAt(0).toUpperCase() + sale.status.slice(1)}
                                    </span>
                                </td>
                                <td>${sale.user.nom} ${sale.user.prenom}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                    <tfoot class="table-dark">
                        <tr>
                            <th colspan="3" class="text-end">TOTAUX :</th>
                            <th class="text-end">${formatNumber(totalGeneral)} FCFA</th>
                            <th class="text-end">${formatNumber(totalPaye)} FCFA</th>
                            <th class="text-end">${formatNumber(totalRendu)} FCFA</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Analyse par statut -->
            ${generateStatusAnalysis(sales)}
        </div>
    `;
    
    modalBody.innerHTML = reportContent;
}

// Fonction pour générer l'analyse par statut
function generateStatusAnalysis(sales) {
    const statusGroups = {};
    
    sales.forEach(sale => {
        const status = sale.status;
        if (!statusGroups[status]) {
            statusGroups[status] = {
                count: 0,
                total: 0
            };
        }
        statusGroups[status].count++;
        statusGroups[status].total += parseFloat(sale.montant_total) || 0;
    });
    
    if (Object.keys(statusGroups).length <= 1) {
        return '';
    }
    
    const statusCards = Object.entries(statusGroups).map(([status, data]) => `
        <div class="col-md-6 mb-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">${status.charAt(0).toUpperCase() + status.slice(1)}</h6>
                    <p class="mb-1">Nombre: ${data.count}</p>
                    <p class="mb-0">Montant: ${formatNumber(data.total)} FCFA</p>
                </div>
            </div>
        </div>
    `).join('');
    
    return `
        <div class="mt-4">
            <h5>Répartition par statut :</h5>
            <div class="row">
                ${statusCards}
            </div>
        </div>
    `;
}

// Fonctions utilitaires
function formatNumber(number) {
    return new Intl.NumberFormat('fr-FR').format(number);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR') + ' ' + date.toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'});
}

// Fonction améliorée pour l'impression du rapport
function printReport() {
    const reportContent = document.getElementById('reportContent');
    if (!reportContent) {
        alert('Veuillez d\'abord générer le rapport complet');
        return;
    }
    
    const printWindow = window.open('', '_blank');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Rapport Complet des Ventes</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                @media print {
                    body { font-size: 12px; }
                    .card { border: 1px solid #ddd !important; box-shadow: none !important; }
                    .table { font-size: 10px; }
                    .badge { color: #000 !important; border: 1px solid #000; }
                    .bg-primary { background-color: #0d6efd !important; }
                    .bg-success { background-color: #198754 !important; }
                    .bg-info { background-color: #0dcaf0 !important; }
                    .bg-warning { background-color: #ffc107 !important; }
                    .text-white { color: white !important; }
                    @page { margin: 1cm; }
                }
                body { font-family: Arial, sans-serif; margin: 20px; }
                .table th, .table td { padding: 6px; border: 1px solid #ddd; }
                .card { margin-bottom: 15px; page-break-inside: avoid; }
                h2, h3, h4, h5 { color: #333; }
                .table-responsive { overflow: visible; }
                .table { page-break-inside: auto; }
                .table tr { page-break-inside: avoid; }
            </style>
        </head>
        <body>
            ${reportContent.innerHTML}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}











// Initialiser les icônes Feather après le chargement du DOM
document.addEventListener('DOMContentLoaded', function() {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
});
</script>
  
@endsection