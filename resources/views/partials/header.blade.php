<div class="header">

    <!-- Logo -->
    <div class="header-left active">
        <a href="{{ route('dashboard') }}" class="logo logo-normal @if(Auth::user()->magasin) d-flex align-items-center @endif">
            <img src="{{asset('assets/img/'. $settings->logo)}}" alt="" class="mr-2">
            @if(Auth::user()->magasin)
            <div>
                <h6 class="mb-1" style="font-size: 12px;">{{ Auth::user()->magasin->name ?? '' }}</h6>
                <p> <i>Magasin</i> </p>
            </div>
            @endif
            
        </a>
        <a href="{{ route('dashboard') }}" class="logo logo-white">
            <img src="{{asset('assets/img/'. $settings->logo)}}" alt="">
        </a>
        <a href="{{ route('dashboard') }}" class="logo-small">
            <img src="{{asset('assets/img/'. $settings->logo)}}" alt="">
        </a>
        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>

    <!-- Header Menu -->
    <ul class="nav user-menu">
        <li class="nav-item nav-searchinputs">
        </li>
       <li></li>

        <!-- Select Store Desktop -->
        @if(Auth::user()->role->name == 'Administrateur')
            <li class="nav-item dropdown has-arrow main-drop select-store-dropdown d-none d-md-block">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link select-store" data-bs-toggle="dropdown">
                    <span class="user-info">
                        <span class="user-letter">
                            @php
                                $activeStoreId = session('active_store');
                                $activeStoreName = session('active_store_name', 'Mes magasins');
                                $activeStoreImage = null;
                                
                                if ($activeStoreId) {
                                    $activeStore = App\Models\Magasin::find($activeStoreId);
                                    if ($activeStore) {
                                        $activeStoreImage = $activeStore->image;
                                    }
                                }
                            @endphp
                            <img src="{{ $activeStoreImage ? asset('images/magasins/' . $activeStoreImage) : asset('assets/img/store/store-01.png') }}" 
                                 alt="{{ $activeStoreName }}" class="img-fluid">
                        </span>
                        <span class="user-detail">
                            <span class="user-name">
                                {{ $activeStoreName }}
                            </span>
                        </span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @foreach(App\Models\Magasin::all() as $magasin)
                        <a href="javascript:void(0);" class="dropdown-item {{ session('active_store') == $magasin->id ? 'active' : '' }}" 
                           onclick="setActiveStore({{ $magasin->id }}, '{{ $magasin->name }}')">
                            <img src="{{ $magasin->image ? asset('images/magasins/' . $magasin->image) : asset('assets/img/default.jpg') }}" 
                                 alt="Image {{ $magasin->name }}" class="img-fluid">
                            {{ $magasin->name }}
                        </a>
                    @endforeach
                </div>
            </li>
        @endif
        <!-- /Select Store Desktop -->

        <li class="nav-item nav-item-box">
            <a href="javascript:void(0);" id="btnFullscreen">
                <i data-feather="maximize"></i>
            </a>
        </li>
        <li class="nav-item nav-item-box">
            <a href="{{ route('dashboard') }}">
                <i data-feather="monitor"></i><span>
            </a>
        </li>
        
        @if(Auth::user()->role->name == 'Administrateur')
        <li class="nav-item nav-item-box">
           <a href="{{ route('settings') }}"><i data-feather="settings"></i></a>
        </li>
        @endif
        <li class="nav-item dropdown has-arrow main-drop">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                <span class="user-info">
                    <span class="user-letter">
                        @if(Auth::user()->avatar)
                            <img class="img-fluid" src="{{ asset('assets/img/profiles/' . Auth::user()->avatar) }}" alt="Avatar de {{ Auth::user()->name }}">
                        @else
                            <img class="img-fluid" src="{{ asset('assets/img/avatar/default.jpeg') }}" alt="Avatar par défaut">
                        @endif
                    </span>
                    <span class="user-detail">
                        <span class="user-name">{{ Auth::user()->nom }} {{ Auth::user()->prenom }}</span>
                        <span class="user-role">{{ Auth::user()->role->name ?? 'Aucun rôle attribué' }}</span>
                    </span>
                </span>
            </a>
            <div class="dropdown-menu menu-drop-user">
                <div class="profilename">
                    <div class="profileset">
                        <span class="user-img">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('assets/img/profiles/' . Auth::user()->avatar) }}" alt="Avatar de {{ Auth::user()->name }}">
                            @else
                                <img src="{{ asset('assets/img/avatar/default.jpeg') }}" alt="Avatar par défaut">
                            @endif
                            <span class="status online"></span>
                        </span>
                        <div class="profilesets">
                            <h6>{{ Auth::user()->nom }} {{ Auth::user()->prenom }}</h6>
                            <h5>{{ Auth::user()->role->name ?? 'Aucun rôle attribué' }}</h5>
                        </div>
                    </div>
                    <hr class="m-0">
                    <a class="dropdown-item" href="{{ route('profile.index') }}"> <i class="me-2" data-feather="user"></i>
                        Profile</a>
                   
                    <hr class="m-0">
                    <a class="dropdown-item logout pb-0" href="#" 
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <img src="{{ asset('assets/img/icons/log-out.svg') }}" class="me-2" alt="Logout Icon">Déconnexion
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                 
                </div>
            </div>
        </li>
    </ul>
    <!-- /Header Menu -->

    <!-- Mobile Menu -->
    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            <!-- Select Store Mobile -->
            @if(Auth::user()->role->name == 'Administrateur')
                @php
                    $activeStoreId = session('active_store');
                    $activeStoreName = session('active_store_name', 'Mes magasins');
                    $activeStoreImage = null;
                    
                    if ($activeStoreId) {
                        $activeStore = App\Models\Magasin::find($activeStoreId);
                        if ($activeStore) {
                            $activeStoreImage = $activeStore->image;
                        }
                    }
                @endphp
                <h6 class="dropdown-header">Magasin Actif</h6>
                <div class="dropdown-item-text d-flex align-items-center">
                    <img src="{{ $activeStoreImage ? asset('images/magasins/' . $activeStoreImage) : asset('assets/img/store/store-01.png') }}" 
                         alt="{{ $activeStoreName }}" class="img-fluid me-2" style="width: 24px; height: 24px; border-radius: 4px;">
                    <strong>{{ $activeStoreName }}</strong>
                </div>
                <div class="dropdown-divider"></div>
                <h6 class="dropdown-header">Changer de Magasin</h6>
                @foreach(App\Models\Magasin::all() as $magasin)
                    <a href="javascript:void(0);" class="dropdown-item {{ session('active_store') == $magasin->id ? 'active' : '' }}" 
                       onclick="setActiveStore({{ $magasin->id }}, '{{ $magasin->name }}')">
                        <img src="{{ $magasin->image ? asset('images/magasins/' . $magasin->image) : asset('assets/img/default.jpg') }}" 
                             alt="Image {{ $magasin->name }}" class="img-fluid me-2" style="width: 20px; height: 20px; border-radius: 4px;">
                        {{ $magasin->name }}
                    </a>
                @endforeach
                <div class="dropdown-divider"></div>
            @endif
            <!-- /Select Store Mobile -->
            
            <a class="dropdown-item" href="{{ route('profile.index') }}">Profil</a>
            @if(Auth::user()->role->name == 'Administrateur')
            <a class="dropdown-item" href="{{ route('settings') }}">Réglages</a>
            @endif
            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">Déconnexion</a>
            <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
    <!-- /Mobile Menu -->
</div>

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
                location.reload(); // Rafraîchir la page pour afficher le nouveau magasin actif
            }
        })
        .catch(error => console.error("Erreur lors de la mise à jour du magasin actif :", error));
    }
</script>

<style>
/* Style pour améliorer l'affichage mobile du sélecteur de magasin */
.dropdown-header {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
}

.dropdown-item-text {
    padding: 0.25rem 1rem;
    background-color: #f8f9fa;
    border-radius: 0.25rem;
    margin: 0.25rem 0.5rem;
}

.dropdown-item.active {
    background-color: #0d6efd;
    color: white;
}

.dropdown-item img {
    object-fit: cover;
}

/* Masquer le sélecteur desktop sur mobile */
@media (max-width: 767.98px) {
    .select-store-dropdown {
        display: none !important;
    }
}

/* Afficher le sélecteur desktop uniquement sur desktop */
@media (min-width: 768px) {
    .select-store-dropdown {
        display: block !important;
    }
}
</style>