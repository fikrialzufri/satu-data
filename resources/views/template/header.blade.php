<header class="header-top" header-theme="light">
    <div class="container-fluid">
        @guest
            <div class="public-header-inner">
                <button type="button" class="btn-icon mobile-nav-toggle d-lg-none" aria-label="Buka menu">
                    <span></span>
                </button>

                <a href="{{ route('home') }}" class="public-header-brand">
                    <img src="{{ asset('img/favicomahulu.png') }}" alt="Mahakam Ulu">
                    <span>
                        <strong>SISMUT</strong>
                        <small>Mahakam Ulu</small>
                    </span>
                </a>

                <nav class="public-top-nav d-none d-xl-flex" aria-label="Navigasi publik">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('infografik.index') }}" class="{{ request()->routeIs('infografik.*') ? 'active' : '' }}">Infografik</a>
                    <a href="{{ route('search') }}" class="{{ request()->routeIs('search') ? 'active' : '' }}">Pencarian</a>
                </nav>

                <form action="{{ route('search') }}" method="GET" class="public-header-search d-none d-md-flex">
                    <i class="fas fa-search"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari data..." aria-label="Cari data">
                    <button type="submit">Cari</button>
                </form>
            </div>
        @endguest

        @auth
            <div class="d-flex justify-content-between align-items-center">
                <div class="top-menu d-flex align-items-center">
                    <button type="button" class="btn-icon mobile-nav-toggle d-lg-none" aria-label="Buka menu">
                        <span></span>
                    </button>
                    <button type="button" id="navbar-fullscreen" class="nav-link">
                        <i class="ik ik-maximize"></i>
                    </button>
                    <div class="mt-1 ml-3">
                        @forelse ($jenis_data as $item)
                            <button class="btn btn-sm badge jenisdatamodal" role="button"
                                style="background-color: {{ $item->warna }}" data-id="{{ $item->id }}"
                                data-url="{{ route('sub_element.index') }}?element_id=" data-nama="{{ $item->nama }}">
                                {{ $item->nama }}
                            </button>
                        @empty
                        @endforelse
                    </div>
                </div>

                <div class="top-menu d-flex align-items-center">
                    <span class="mr-3">{{ ucfirst(Auth::user()->name) }}</span>
                    <div class="dropdown">
                        <a class="dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="ik ik-user"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('user.ubah') }}">
                                <i class="ik ik-user dropdown-icon"></i> {{ __('Profile') }}
                            </a>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="ik ik-power dropdown-icon"></i> {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</header>
