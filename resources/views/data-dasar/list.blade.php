@extends('template.app')

@section('title', $pageTitle)

@section('content')
    @php
        $isJenisData = $activeType === 'jenis-data';
        $items = $isJenisData ? $dataGroup : $dataUnitAll;
        $totalItems = $items->count();
    @endphp

    <main class="public-page public-directory-list-page container-fluid">
        <section class="public-directory-list-hero public-context-hero mb-4" style="--hero-color: #0f766e;">
            <div class="public-context-hero-background" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="public-directory-list-hero-content">
                <a href="{{ route('home') }}#data-directory" class="public-directory-list-back">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke beranda
                </a>
                <div class="public-context-hero-brand">
                    <span class="public-context-hero-mark">
                        <img src="{{ asset('img/favicomahulu.png') }}" alt="Logo Kabupaten Mahakam Ulu">
                    </span>
                    <span>SISMUT · Data dasar</span>
                </div>
                <h1>{{ $pageTitle }}</h1>
                <p>{{ $pageDescription }}</p>
                <div class="public-directory-list-meta">
                    <span><strong>{{ number_format($totalItems, 0, ',', '.') }}</strong> {{ $isJenisData ? 'jenis data' : 'unit kerja' }} tersedia</span>
                    <span><i class="fas fa-database mr-1"></i> Katalog data publik</span>
                </div>
            </div>
        </section>

        <div class="public-directory-list-tabs" role="tablist" aria-label="Pilih daftar data dasar">
            <a href="{{ route('data-dasar.jenis-data.index') }}" class="{{ $isJenisData ? 'active' : '' }}" role="tab"
                aria-selected="{{ $isJenisData ? 'true' : 'false' }}">
                <i class="fas fa-database mr-2"></i> Jenis Data
            </a>
            <a href="{{ route('data-dasar.unit.index') }}" class="{{ !$isJenisData ? 'active' : '' }}" role="tab"
                aria-selected="{{ !$isJenisData ? 'true' : 'false' }}">
                <i class="fas fa-building mr-2"></i> Unit kerja
            </a>
        </div>

        <section class="public-directory-list-shell">
            <div class="public-directory-list-heading">
                <div>
                    <p class="public-section-kicker mb-1">{{ $isJenisData ? 'Kategori sektoral' : 'Penyedia data' }}</p>
                    <h2>{{ $pageTitle }}</h2>
                </div>
                <span class="public-gallery-total"><i class="fas fa-database mr-1"></i> {{ number_format($totalItems, 0, ',', '.') }} data</span>
            </div>

            <div class="public-directory-list-toolbar">
                <div class="public-directory-filter">
                    <label for="data-directory-list-filter"><i class="fas fa-search"></i></label>
                    <input type="search" id="data-directory-list-filter" placeholder="Ketik untuk mencari..." autocomplete="off">
                </div>
                @if ($totalItems > 8)
                    <button type="button" class="public-directory-toggle" id="data-directory-list-toggle">
                        <span>Lihat semua</span> <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                @endif
            </div>

            <div class="row public-directory-list-grid" id="data-directory-list-grid">
                @forelse ($items as $index => $item)
                    <div class="col-xl-3 col-md-6 mb-3" data-directory-list-item
                        data-search-text="{{ strtolower($item->nama . ' ' . ($item->nama_singkat ?? '') . ' ' . ($item->slug ?? '') . ' ' . ($item->jenis_unit ?? '')) }}"
                        @if ($index >= 8) style="display: none;" @endif>
                        @if ($isJenisData)
                            <a href="{{ route('data-dasar.jenis-data', $item->id) }}"
                                class="public-data-type public-directory-card public-directory-list-card"
                                style="background: {{ $item->warna ?: '#0f766e' }};">
                                <span class="public-directory-card-logo" aria-hidden="true"><i class="fas fa-database"></i></span>
                                <small>{{ $item->has_element_count }} element data</small>
                                <strong>{{ $item->nama }}</strong>
                                <span>Lihat jenis data <i class="fas fa-arrow-right ml-1"></i></span>
                            </a>
                        @else
                            <a href="{{ route('data-dasar.unit', $item->id) }}"
                                class="public-data-type public-directory-card public-directory-list-card public-unit-directory-card"
                                style="background: {{ $item->jenis_unit_warna ?: '#0f766e' }};">
                                <span class="public-directory-card-logo">
                                    @if ($item->logo)
                                        <img src="{{ asset('storage/unit/thumbnail/' . $item->logo) }}"
                                            alt="Logo {{ $item->nama_singkat ?: $item->nama }}" loading="lazy">
                                    @else
                                        <img src="{{ asset('img/favicomahulu.png') }}" alt="Logo SISMUT" loading="lazy">
                                    @endif
                                </span>
                                <small>{{ $item->has_element_count }} element data</small>
                                <strong>{{ $item->nama_singkat ?: $item->nama }}</strong>
                                <span>{{ $item->nama }} <i class="fas fa-arrow-right ml-1"></i></span>
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="col-12">
                        <div class="public-empty-state py-5">
                            <p>Belum ada {{ $isJenisData ? 'jenis data' : 'unit kerja' }} tersedia.</p>
                        </div>
                    </div>
                @endforelse
                <div class="col-12 public-directory-list-empty" id="data-directory-list-empty" style="display: none;">
                    <div class="public-empty-state py-5"><p>Data yang dicari belum ditemukan.</p></div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('script')
    <script>
        (function() {
            var input = document.getElementById('data-directory-list-filter');
            var toggle = document.getElementById('data-directory-list-toggle');
            var empty = document.getElementById('data-directory-list-empty');
            var items = Array.prototype.slice.call(document.querySelectorAll('[data-directory-list-item]'));
            var expanded = false;

            if (!input) {
                return;
            }

            function renderList() {
                var keyword = input.value.trim().toLowerCase();
                var visibleCount = 0;

                items.forEach(function(item, index) {
                    var matches = !keyword || (item.getAttribute('data-search-text') || '').indexOf(keyword) !== -1;
                    var visible = keyword ? matches : (expanded || index < 8);
                    item.style.display = visible ? '' : 'none';
                    if (visible) {
                        visibleCount++;
                    }
                });

                if (empty) {
                    empty.style.display = items.length > 0 && visibleCount === 0 ? '' : 'none';
                }

                if (toggle) {
                    toggle.style.display = keyword ? 'none' : '';
                    toggle.querySelector('span').textContent = expanded ? 'Sembunyikan' : 'Lihat semua';
                    toggle.querySelector('i').className = expanded ? 'fas fa-arrow-up ml-1' : 'fas fa-arrow-right ml-1';
                }
            }

            input.addEventListener('input', renderList);
            if (toggle) {
                toggle.addEventListener('click', function() {
                    expanded = !expanded;
                    renderList();
                });
            }
            renderList();
        })();
    </script>
@endpush
