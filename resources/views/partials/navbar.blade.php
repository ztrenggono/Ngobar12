{{-- Navbar utama: menu pindah antar halaman Murid, Rombel, dan Rayon. --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fa-solid fa-graduation-cap me-1"></i> CRUD Murid by Zaldi 
        </a>

        {{-- Tombol ini muncul di layar kecil buat buka/tutup menu. --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home', 'murids.*') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fa-solid fa-user-graduate me-1"></i> Murid
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rombels.*') ? 'active' : '' }}" href="{{ route('rombels.index') }}">
                        <i class="fa-solid fa-layer-group me-1"></i> Rombel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rayons.*') ? 'active' : '' }}" href="{{ route('rayons.index') }}">
                        <i class="fa-solid fa-location-dot me-1"></i> Rayon
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
