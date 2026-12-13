<nav class="navbar navbar-expand-md lnf-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('beranda') }}">
            <span class="lnf-logo">L</span> LostNFound
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama"
                aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('beranda', 'laporan.show')) active @endif" href="{{ route('beranda') }}">Cari barang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('lapor/hilang')) active @endif" href="{{ route('laporan.create', 'hilang') }}">Lapor hilang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('lapor/ditemukan')) active @endif" href="{{ route('laporan.create', 'ditemukan') }}">Lapor temuan</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('laporan.saya', 'laporan.edit')) active @endif" href="{{ route('laporan.saya') }}">Laporan saya</a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.*')) active @endif" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-shield-check"></i> Admin
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown ms-md-2">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ \Illuminate\Support\Str::words(auth()->user()->nama, 1, '') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small lnf-muted">{{ auth()->user()->email }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item ms-md-2 mt-2 mt-md-0">
                        <a class="btn btn-primary btn-sm px-3" href="{{ route('login') }}">Masuk</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
