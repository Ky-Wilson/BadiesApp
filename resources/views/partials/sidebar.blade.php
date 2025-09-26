<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
                <ul class="menu">
                    @if(Auth::user()->role->name == 'Administrateur')
                    <li class="menu-item {{ request()->is('dashboard') ? 'submenu-open active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <i data-feather="grid"></i>
                            <span>Tableau de bord</span>
                        </a>
                    </li>
            
                    <li class="menu-group submenu-open">
                        <h6 class="menu-header">Inventaire</h6>
                        <ul>
                            <li class="{{ request()->routeIs('inventory.products') ? 'active' : '' }}">
                                <a href="{{ route('inventory.products') }}" class="menu-link">
                                    <i data-feather="box"></i>
                                    <span>Tous les produits</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('inventory.add-product') ? 'active' : '' }}">
                                <a href="{{ route('inventory.add-product') }}" class="menu-link">
                                    <i data-feather="plus-square"></i>
                                    <span>Ajouter un produit</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('inventory.expired-products') ? 'active' : '' }}">
                                <a href="{{ route('inventory.expired-products') }}" class="menu-link">
                                    <i data-feather="codesandbox"></i>
                                    <span>Produits Expirés</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('inventory.low-stocks') ? 'active' : '' }}">
                                <a href="{{ route('inventory.low-stocks') }}" class="menu-link">
                                    <i data-feather="trending-down"></i>
                                    <span>Alerts Stocks</span>
                                </a>
                            </li>
                            
                            <li class="{{ request()->routeIs('inventory.categories') ? 'active' : '' }}">
                                <a href="{{ route('inventory.categories') }}" class="menu-link">
                                    <i data-feather="codepen"></i>
                                    <span>Catégories</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('inventory.units') ? 'active' : '' }}">
                                <a href="{{ route('inventory.units') }}" class="menu-link">
                                    <i data-feather="speaker"></i>
                                    <span>Unités</span>
                                </a>
                            </li>
                            <!--
                            <li class="{{ request()->routeIs('inventory.brands') ? 'active' : '' }}">
                                <a href="{{ route('inventory.brands') }}" class="menu-link">
                                    <i data-feather="tag"></i>
                                    <span>Marques</span>
                                </a>
                            </li>
                            -->
                           
                           
                            <!--
                            <li class="{{ request()->routeIs('inventory.barcode') ? 'active' : '' }}">
                                <a href="{{ route('inventory.barcode') }}" class="menu-link">
                                    <i data-feather="align-justify"></i>
                                    <span>Imprimer Barcode</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('inventory.qrcode') ? 'active' : '' }}">
                                <a href="{{ route('inventory.qrcode') }}" class="menu-link">
                                    <i data-feather="maximize"></i>
                                    <span>Imprimer QR Code</span>
                                </a>
                            </li>
                            -->
                        </ul>
                    </li>
        
                   
                    <li class="menu-group submenu-open">
                        <h6 class="menu-header">Stock</h6>
                        <ul>
                            <li class="{{ request()->routeIs('stock.manage') ? 'active' : '' }}">
                                <a href="{{ route('stock.manage') }}" class="menu-link">
                                    <i data-feather="package"></i>
                                    <span>Gérer les Stocks</span>
                                </a>
                            </li>
                            <!--
                            <li class="{{ request()->routeIs('stock.adjustment') ? 'active' : '' }}">
                                <a href="{{ route('stock.adjustment') }}" class="menu-link">
                                    <i data-feather="clipboard"></i>
                                    <span>Mettre à jour les Stocks</span>
                                </a>
                            </li>
                           
                            <li class="{{ request()->routeIs('inventory.low-stocks') ? 'active' : '' }}">
                                <a href="{{ route('inventory.low-stocks') }}" class="menu-link">
                                    <i data-feather="trending-down"></i>
                                    <span>Faibles Stocks</span>
                                </a>
                            </li>
                           
                            <li class="{{ request()->routeIs('stock.transfer') ? 'active' : '' }}">
                                <a href="{{ route('stock.transfer') }}" class="menu-link">
                                    <i data-feather="truck"></i>
                                    <span>Transfert de stock</span>
                                </a>
                            </li>
                            -->
                        </ul>
                    </li>
                   
                    <!-- Sales Group -->
                    <li class="menu-group submenu-open">
                        <h6 class="menu-header">Ventes</h6>
                        <ul>
                            <li class="{{ request()->routeIs('sales.list') ? 'active' : '' }}">
                                <a href="{{ route('sales.list') }}" class="menu-link">
                                    <i data-feather="shopping-cart"></i>
                                    <span>Liste des Ventes</span>
                                </a>
                            </li>
                            <!--
                            <li class="{{ request()->routeIs('sales.invoice-report') ? 'active' : '' }}">
                                <a href="{{ route('sales.invoice-report') }}" class="menu-link">
                                    <i data-feather="file-text"></i>
                                    <span>Rapport des Factures</span>
                                </a>
                            </li>
                            -->
                            <li class="{{ request()->routeIs('sales.returns') ? 'active' : '' }}">
                                <a href="{{ route('sales.returns') }}" class="menu-link">
                                    <i data-feather="rotate-ccw"></i>
                                    <span>Retours</span>
                                </a>
                            </li>
                           
                            <li class="{{ request()->routeIs('sales.pos') ? 'active' : '' }}">
                                <a href="{{ route('sales.pos') }}" class="menu-link">
                                    <i data-feather="monitor"></i>
                                    <span>Point de Vente</span>
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                   
                    <!-- Achats -->
                   
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Commandes & Ravitaillements</h6>
                        <ul>
                            <li>
                                <a href="{{ route('purchases.list') }}" 
                                class="{{ request()->routeIs('purchases.list') ? 'active' : '' }}">
                                    <i data-feather="shopping-bag"></i><span>Commandes</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('ravitaillements.index') }}" 
                                class="{{ request()->routeIs('ravitaillements.index') ? 'active' : '' }}">
                                    <i data-feather="refresh-cw"></i><span>Ravitaillements</span>
                                </a>
                            </li>
                            <!--
                            <li>
                                <a href="{{ route('purchases.order-report') }}" 
                                class="{{ request()->routeIs('purchases.order-report') ? 'active' : '' }}">
                                    <i data-feather="file-minus"></i><span>Bon de commande</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('purchases.returns') }}" 
                                class="{{ request()->routeIs('purchases.returns') ? 'active' : '' }}">
                                    <i data-feather="refresh-cw"></i><span>Retour d'achat</span>
                                </a>
                            </li>
                            -->
                        </ul>
                    </li>
                   
                    <!-- Finance -->
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Finance & Comptabilité</h6>
                        <ul>
                            <li>
                                <a href="{{ route('finance.expenses') }}" 
                                class="{{ request()->routeIs('finance.expenses') ? 'active' : '' }}">
                                    <i data-feather="file-text"></i><span>Dépenses</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('finance.expense-categories') }}" 
                                class="{{ request()->routeIs('finance.expense-categories') ? 'active' : '' }}">
                                    <i data-feather="layers"></i><span>Catégories de dépenses</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Communautés -->
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Communautés</h6>
                        <ul>
                            <!--
                            <li>
                                <a href="{{ route('communities.customers') }}" 
                                class="{{ request()->routeIs('communities.customers') ? 'active' : '' }}">
                                    <i data-feather="user"></i><span>Clients</span>
                                </a>
                            </li>
                            -->
                            <li>
                                <a href="{{ route('communities.suppliers') }}" 
                                class="{{ request()->routeIs('communities.suppliers') ? 'active' : '' }}">
                                    <i data-feather="users"></i><span>Fournisseurs</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('communities.warehouse') }}" 
                                class="{{ request()->routeIs('communities.warehouse') ? 'active' : '' }}">
                                    <i data-feather="archive"></i><span>Magasins</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- 
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Rapport</h6>
                        <ul>
                            <li>
                                <a href="{{ route('reports.sales') }}" 
                                class="{{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                                    <i data-feather="bar-chart-2"></i><span>Voir les rapports</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    -->
                    <!-- Gestion des utilisateurs -->
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Gestion des utilisateurs</h6>
                        <ul>
                            <li>
                                <a href="{{ route('users.index') }}" 
                                class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                                    <i data-feather="user-check"></i><span>Utilisateurs et Rôles</span>
                                </a>
                            </li>
                            <!--
                            <li>
                                <a href="{{ route('users.roles-permissions') }}" 
                                class="{{ request()->routeIs('users.roles-permissions') ? 'active' : '' }}">
                                    <i data-feather="shield"></i><span>Roles & Autorisations</span>
                                </a>
                            </li>
                            -->
                            <li>
                                <a href="{{ route('users.delete-account') }}" 
                                class="{{ request()->routeIs('users.delete-account') ? 'active' : '' }}">
                                    <i data-feather="lock"></i><span>Comptes bloqués</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                   @endif
                   @if(Auth::user()->role->name == 'Caissiere')
                         <!-- Sales Group -->
                        <li class="menu-group submenu-open">
                            <h6 class="menu-header">Ventes</h6>
                            <ul>
                                <li class="{{ request()->routeIs('sales.pos') ? 'active' : '' }}">
                                    <a href="{{ route('sales.pos') }}" class="menu-link">
                                        <i data-feather="monitor"></i>
                                        <span>Point de Vente</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('sales.list') ? 'active' : '' }}">
                                    <a href="{{ route('sales.list') }}" class="menu-link">
                                        <i data-feather="shopping-cart"></i>
                                        <span>Liste des Ventes</span>
                                    </a>
                                </li>
                                <!--
                                <li class="{{ request()->routeIs('sales.invoice-report') ? 'active' : '' }}">
                                    <a href="{{ route('sales.invoice-report') }}" class="menu-link">
                                        <i data-feather="file-text"></i>
                                        <span>Rapport des Factures</span>
                                    </a>
                                </li>
                                -->
                                <li class="{{ request()->routeIs('sales.returns') ? 'active' : '' }}">
                                    <a href="{{ route('sales.returns') }}" class="menu-link">
                                        <i data-feather="rotate-ccw"></i>
                                        <span>Retours</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Finance -->
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Finance & Comptabilité</h6>
                            <ul>
                                <li>
                                    <a href="{{ route('finance.expenses') }}" 
                                    class="{{ request()->routeIs('finance.expenses') ? 'active' : '' }}">
                                        <i data-feather="file-text"></i><span>Dépenses</span>
                                    </a>
                                </li>
                                
                            </ul>
                        </li>
                   @endif

                   @if(Auth::user()->role->name == 'Gestionnaire')
                        <li class="menu-item {{ request()->is('dashboard') ? 'submenu-open active' : '' }}">
                            <a href="{{ route('dashboard') }}" class="menu-link">
                                <i data-feather="grid"></i>
                                <span>Tableau de bord</span>
                            </a>
                        </li>
        
                        <li class="menu-group submenu-open">
                            <h6 class="menu-header">Stock</h6>
                            <ul>
                                <li class="{{ request()->routeIs('stock.manage') ? 'active' : '' }}">
                                    <a href="{{ route('stock.manage') }}" class="menu-link">
                                        <i data-feather="package"></i>
                                        <span>Gérer les Stocks</span>
                                    </a>
                                </li>
                                <!--
                                <li class="{{ request()->routeIs('stock.adjustment') ? 'active' : '' }}">
                                    <a href="{{ route('stock.adjustment') }}" class="menu-link">
                                        <i data-feather="clipboard"></i>
                                        <span>Mettre à jour les Stocks</span>
                                    </a>
                                </li>
                               
                                <li class="{{ request()->routeIs('inventory.low-stocks') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.low-stocks') }}" class="menu-link">
                                        <i data-feather="trending-down"></i>
                                        <span>Faibles Stocks</span>
                                    </a>
                                </li>
                               
                                <li class="{{ request()->routeIs('stock.transfer') ? 'active' : '' }}">
                                    <a href="{{ route('stock.transfer') }}" class="menu-link">
                                        <i data-feather="truck"></i>
                                        <span>Transfert de stock</span>
                                    </a>
                                </li>
                                -->
                            </ul>
                        </li>
                        <li class="menu-group submenu-open">
                            <h6 class="menu-header">Inventaire</h6>
                            <ul>
                                <li class="{{ request()->routeIs('inventory.products') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.products') }}" class="menu-link">
                                        <i data-feather="box"></i>
                                        <span>Tous les produits</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('inventory.add-product') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.add-product') }}" class="menu-link">
                                        <i data-feather="plus-square"></i>
                                        <span>Ajouter un produit</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('inventory.expired-products') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.expired-products') }}" class="menu-link">
                                        <i data-feather="codesandbox"></i>
                                        <span>Produits Expirés</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('inventory.low-stocks') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.low-stocks') }}" class="menu-link">
                                        <i data-feather="trending-down"></i>
                                        <span>Alerts Stocks</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('inventory.categories') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.categories') }}" class="menu-link">
                                        <i data-feather="codepen"></i>
                                        <span>Catégories</span>
                                    </a>
                                </li>
                               
                                <li class="{{ request()->routeIs('inventory.units') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.units') }}" class="menu-link">
                                        <i data-feather="speaker"></i>
                                        <span>Unités</span>
                                    </a>
                                </li>
                                <!--
                                <li class="{{ request()->routeIs('inventory.barcode') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.barcode') }}" class="menu-link">
                                        <i data-feather="align-justify"></i>
                                        <span>Imprimer Barcode</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('inventory.qrcode') ? 'active' : '' }}">
                                    <a href="{{ route('inventory.qrcode') }}" class="menu-link">
                                        <i data-feather="maximize"></i>
                                        <span>Imprimer QR Code</span>
                                    </a>
                                </li>
                                -->
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Commandes & Ravitaillements</h6>
                            <ul>
                                <li>
                                    <a href="{{ route('purchases.list') }}" 
                                    class="{{ request()->routeIs('purchases.list') ? 'active' : '' }}">
                                        <i data-feather="shopping-bag"></i><span>Commandes</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('ravitaillements.index') }}" 
                                    class="{{ request()->routeIs('ravitaillements.index') ? 'active' : '' }}">
                                        <i data-feather="refresh-cw"></i><span>Ravitaillements</span>
                                    </a>
                                </li>
                                <!--
                                <li>
                                    <a href="{{ route('purchases.order-report') }}" 
                                    class="{{ request()->routeIs('purchases.order-report') ? 'active' : '' }}">
                                        <i data-feather="file-minus"></i><span>Bon de commande</span>
                                    </a>
                                </li>
                                -->
                                <li class="{{ request()->routeIs('sales.returns') ? 'active' : '' }}">
                                    <a href="{{ route('sales.returns') }}" class="menu-link">
                                        <i data-feather="rotate-ccw"></i>
                                        <span>Retours</span>
                                    </a>
                                </li>
                               
                                
                            </ul>
                        </li>
                         <!-- Communautés -->
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Communautés</h6>
                            <ul>
                                <!--
                                <li>
                                    <a href="{{ route('communities.customers') }}" 
                                    class="{{ request()->routeIs('communities.customers') ? 'active' : '' }}">
                                        <i data-feather="user"></i><span>Clients</span>
                                    </a>
                                </li>
                                -->
                                <li>
                                    <a href="{{ route('communities.suppliers') }}" 
                                    class="{{ request()->routeIs('communities.suppliers') ? 'active' : '' }}">
                                        <i data-feather="users"></i><span>Fournisseurs</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                   @endif
                </ul>
        </div>
    </div>
</div>