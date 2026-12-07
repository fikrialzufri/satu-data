@extends('template.app')

@section('title', 'Sistem Informasi Statistik Sektoral Mahakam Ulu Terintegrasi')

@section('content')
    <main class="public-page container-fluid">
        <section class="public-hero mb-4">
            <div class="public-hero-visual" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="public-hero-content">
                <div class="public-eyebrow">
                    <span class="public-hero-brand-mark">
                        <img src="{{ asset('img/favicomahulu.png') }}" alt="Logo Kabupaten Mahakam Ulu">
                    </span>
                    <strong class="public-hero-brand-name">SISMUT</strong>
                </div>
                <h1>Sistem Informasi Statistik Sektoral Mahakam Ulu Terintegrasi</h1>
                <p>
                    Temukan statistik sektoral, informasi unit kerja, dan infografik Kabupaten Mahakam Ulu dalam satu ruang
                    data yang mudah dijelajahi.
                </p>
                <form action="{{ route('search') }}" method="GET" class="public-search-form">
                    <div class="public-search-input">
                        <i class="fas fa-search"></i>
                        <input type="search" name="q" placeholder="Cari data, jenis data, unit, atau infografik..."
                            aria-label="Cari data">
                    </div>
                    <button type="submit" class="btn public-btn-primary">
                        <i class="fas fa-search mr-2" aria-hidden="true"></i> Mulai mencari
                    </button>
                </form>
                <div class="public-hero-actions mt-3">
                    <a href="{{ route('infografik.index') }}" class="btn public-btn-light">
                        <i class="fas fa-chart-pie mr-1"></i> Lihat infografik
                    </a>
                    <a href="{{ route('element.index') }}" class="btn public-btn-light">
                        <i class="fas fa-database mr-1"></i> Jelajahi elemen data
                    </a>
                </div>
            </div>
            <div class="public-hero-stat">
                <span>Elemen data tersedia</span>
                <strong>{{ number_format($totalElement, 0, ',', '.') }}</strong>
                <small><i class="fas fa-arrow-up mr-1"></i> Terhubung lintas sektor</small>
            </div>
        </section>

        @if ($imageBanner != '')
            <section class="public-banner-card mb-4">
                <div class="public-card-heading mb-3">
                    <div>
                        <p class="public-section-kicker mb-1">Informasi terbaru</p>
                        <h3>Pengumuman dan informasi publik</h3>
                    </div>
                    <span class="public-stat-icon"><i class="fas fa-bullhorn"></i></span>
                </div>
                <div class="public-banner-media">
                    <img src="{{ asset('storage/banner/' . $imageBanner) }}" alt="Informasi publik Mahakam Ulu">
                </div>
            </section>
        @endif

        <section class="row mb-4">
            <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
                <a href="{{ route('data-dasar.unit.index') }}" class="public-stat-card public-stat-link public-stat-card-unit h-100"
                    aria-label="Lihat data berdasarkan unit kerja">
                    <div class="public-stat-icon"><i class="fas fa-building"></i></div>
                    <div class="public-stat-card-copy">
                        <span>Unit kerja</span>
                        <strong>{{ number_format($totalUnit, 0, ',', '.') }}</strong>
                        <small>penyedia data</small>
                        <em>Lihat detail <i class="fas fa-arrow-right ml-1"></i></em>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
                <a href="{{ route('element.index') }}" class="public-stat-card public-stat-link public-stat-card-element h-100"
                    aria-label="Lihat seluruh element data">
                    <div class="public-stat-icon"><i class="fas fa-database"></i></div>
                    <div class="public-stat-card-copy">
                        <span>Elemen data</span>
                        <strong>{{ number_format($totalElement, 0, ',', '.') }}</strong>
                        <small>indikator sektoral</small>
                        <em>Lihat detail <i class="fas fa-arrow-right ml-1"></i></em>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6 mb-3 mb-sm-0">
                <a href="{{ route('infografik.index') }}" class="public-stat-card public-stat-link public-stat-card-infographic h-100"
                    aria-label="Lihat seluruh infografik">
                    <div class="public-stat-icon"><i class="fas fa-chart-pie"></i></div>
                    <div class="public-stat-card-copy">
                        <span>Infografik</span>
                        <strong>{{ number_format($totalInfografik, 0, ',', '.') }}</strong>
                        <small>insight visual</small>
                        <em>Lihat detail <i class="fas fa-arrow-right ml-1"></i></em>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="{{ route('jenis_data.index') }}" class="public-stat-card public-stat-link public-stat-card-jenis-data h-100"
                    aria-label="Lihat daftar jenis data">
                    <div class="public-stat-icon"><i class="fas fa-database"></i></div>
                    <div class="public-stat-card-copy">
                        <span>Jenis Data</span>
                        <strong>{{ number_format($dataGroup->count(), 0, ',', '.') }}</strong>
                        <small>jenis data sektoral</small>
                        <em>Lihat daftar <i class="fas fa-arrow-right ml-1"></i></em>
                    </div>
                </a>
            </div>
        </section>

        @php
            $grafikGroupForChart = count($grafikGroup) > 0
                ? $grafikGroup
                : [['country' => 'Belum ada data', 'visits' => 0]];
        @endphp

        <section class="row public-home-top-grid mb-4">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <section class="public-directory-section" id="data-directory">
            <div class="d-flex align-items-end justify-content-between mb-3">
                <div>
                    <p class="public-section-kicker mb-1">Peta ekosistem data</p>
                    <h2 class="public-section-title mb-0">Jelajahi data dasar</h2>
                </div>
            </div>
            <div class="public-directory-tabs" role="tablist" aria-label="Pilih direktori data">
                <button type="button" class="public-directory-tab active" data-directory-tab="jenis-data" role="tab" aria-selected="true">
                    <i class="fas fa-database mr-2"></i> Jenis Data
                </button>
                <button type="button" class="public-directory-tab" data-directory-tab="unit" role="tab" aria-selected="false">
                    <i class="fas fa-building mr-2"></i> Unit kerja
                </button>
            </div>

            <div class="public-directory-panel active" id="data-directory-jenis-data" data-directory-panel="jenis-data" role="tabpanel">
                <div class="public-directory-toolbar">
                    <div class="public-directory-filter">
                        <label for="filter-jenis-data"><i class="fas fa-search"></i></label>
                        <input type="search" id="filter-jenis-data" data-directory-filter="jenis-data"
                            placeholder="Ketik untuk mencari jenis data..." autocomplete="off">
                    </div>
                    @if ($dataGroup->count() > 8)
                        <button type="button" class="public-directory-toggle" data-directory-toggle="jenis-data">
                            <span>Lihat semua</span> <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    @endif
                </div>
                <div class="row public-directory-items" data-directory-list="jenis-data">
                    @forelse ($dataGroup as $index => $item)
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="public-directory-item" data-directory-item
                                data-search-text="{{ strtolower($item->nama . ' ' . $item->slug) }}"
                                @if ($index >= 8) style="display: none;" @endif>
                                <a href="{{ route('data-dasar.jenis-data', $item->id) }}"
                                    class="public-data-type public-directory-card" style="background: {{ $item->warna ?: '#0f766e' }};">
                                    <span class="public-directory-card-logo" aria-hidden="true"><i class="fas fa-database"></i></span>
                                    <small>{{ $item->public_element_count }} element data</small>
                                    <strong>{{ $item->nama }}</strong>
                                    <span>Lihat jenis data <i class="fas fa-arrow-right ml-1"></i></span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><div class="public-empty-state py-4"><p>Belum ada jenis data tersedia.</p></div></div>
                    @endforelse
                    <div class="col-12 public-directory-filter-empty" data-directory-empty style="display: none;">
                        <div class="public-empty-state py-4"><p>Jenis data yang dicari belum ditemukan.</p></div>
                    </div>
                </div>
            </div>

            <div class="public-directory-panel" id="data-directory-unit" data-directory-panel="unit" role="tabpanel" hidden>
                <div class="public-directory-toolbar">
                    <div class="public-directory-filter">
                        <label for="filter-unit"><i class="fas fa-search"></i></label>
                        <input type="search" id="filter-unit" data-directory-filter="unit"
                            placeholder="Ketik untuk mencari unit kerja..." autocomplete="off">
                    </div>
                    @if ($dataUnitAll->count() > 8)
                        <button type="button" class="public-directory-toggle" data-directory-toggle="unit">
                            <span>Lihat semua</span> <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    @endif
                </div>
                <div class="row public-directory-items" data-directory-list="unit">
                    @forelse ($dataUnitAll as $index => $item)
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="public-directory-item" data-directory-item
                                data-search-text="{{ strtolower($item->nama . ' ' . $item->nama_singkat . ' ' . $item->jenis_unit) }}"
                                @if ($index >= 8) style="display: none;" @endif>
                                <a href="{{ route('data-dasar.unit', $item->id) }}"
                                    class="public-data-type public-directory-card public-unit-directory-card"
                                    style="background: {{ $item->jenis_unit_warna ?: '#0f766e' }};">
                                    <span class="public-directory-card-logo">
                                        @if ($item->logo)
                                            <img src="{{ asset('storage/unit/thumbnail/' . $item->logo) }}"
                                                alt="Logo {{ $item->nama_singkat ?: $item->nama }}" loading="lazy">
                                        @else
                                            <img src="{{ asset('img/favicomahulu.png') }}"
                                                alt="Logo SISMUT" loading="lazy">
                                        @endif
                                    </span>
                                    <strong class="d-block mb-1">{{ $item->nama_singkat ?: $item->nama }}</strong>
                                    <small class="text-white-50">{{ $item->nama }}</small>
                                    <div class="mt-2 pt-2 border-top border-white-25">
                                        <span class="font-weight-bold text-white" style="font-size: 1.1rem;">{{ number_format($item->total_filled ?? 0, 0, ',', '.') }}</span>
                                        <span class="text-white-50 ml-1" style="font-size: 0.75rem;">data terisi</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><div class="public-empty-state py-4"><p>Belum ada unit kerja tersedia.</p></div></div>
                    @endforelse
                    <div class="col-12 public-directory-filter-empty" data-directory-empty style="display: none;">
                        <div class="public-empty-state py-4"><p>Unit kerja yang dicari belum ditemukan.</p></div>
                    </div>
                </div>
            </div>
                </section>
            </div>
            <div class="col-lg-4">
                <section class="public-content-card public-recent-card h-100">
                    <div class="public-card-heading">
                        <div>
                            <h3>RECENT TRANSACTIONS</h3>
                            <p>Unit kerja yang terakhir memperbarui data.</p>
                        </div>
                        <span class="public-stat-icon"><i class="fas fa-history"></i></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table public-table">
                            <tbody>
                                @forelse ($dataUnit as $item)
                                    <tr>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->total_element }} element data</td>
                                        <td>{{ format_uang($item->nilai_terakhir) }}</td>
                                    </tr>
                                @empty
                                    <tr><td>Belum ada unit kerja.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('element.index') }}" class="public-section-link public-recent-link">
                        Jelajahi unit <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </section>
            </div>
        </section>

        <section class="mb-4">
            <div class="public-content-card">
                <div class="public-card-heading">
                    <div>
                        <h3>Berbagai urusan tersedia dalam SISMUT</h3>
                        <p>Daftar kategori data sektoral yang dapat dijelajahi.</p>
                    </div>
                    <span class="public-stat-icon"><i class="fas fa-layer-group"></i></span>
                </div>
                <div class="public-directory-toolbar mb-3">
                    <div class="public-directory-filter">
                        <label for="filter-group-list"><i class="fas fa-search"></i></label>
                        <input type="search" id="filter-group-list" placeholder="Cari urusan..." autocomplete="off">
                    </div>
                </div>
                <div class="row group-list-grid" id="group-list-grid">
                    @forelse ($dataGroupsForChart as $index => $group)
                        <div class="col-xl-11th col-lg-3 col-md-3 col-6 mb-3" data-group-item
                            data-search-text="{{ strtolower($group->nama) }}">
                            <a href="{{ route('data-dasar.group', $group->id) }}" class="public-group-mini text-decoration-none text-center d-block">
                                <div class="public-group-mini-image">
                                    @if ($group->gambar)
                                        <img src="{{ asset('storage/group/thumbnail/' . $group->gambar) }}" alt="{{ $group->nama }}" class="img-fluid">
                                    @else
                                        <i class="fas fa-layer-group fa-2x text-primary"></i>
                                    @endif
                                </div>
                                <div class="public-group-mini-name">{{ $group->nama }}</div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12"><div class="public-empty-state py-4"><p>Belum ada urusan tersedia.</p></div></div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="mb-4">
            <div class="row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="public-content-card h-100">
                        <div class="public-card-heading">
                            <div>
                                <h3>Top 10 Unit Data Terisi</h3>
                                <p>Unit dengan sub-element paling banyak terisi.</p>
                            </div>
                            <span class="public-stat-icon"><i class="fas fa-chart-pie"></i></span>
                        </div>
                        <div class="public-chart-shell public-chart-shell-element">
                            <canvas id="line_chart" height="400"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="public-content-card h-100 d-flex flex-column">
                        <div class="public-card-heading">
                            <div>
                                <h3>Semua Unit</h3>
                                <p>Daftar unit dan jumlah data terisi.</p>
                            </div>
                        </div>
                        <div class="public-chart-shell public-chart-shell-element flex-grow-1" style="min-height: 400px; max-height: 400px;">
                            <div class="unit-list-wrapper p-3" style="height: 100%; overflow-y: auto;">
                                <div class="unit-list">
                                    @forelse ($allUnitsData as $unit)
                                        <div class="unit-list-item d-flex align-items-center justify-content-between py-2 border-bottom">
                                            <div class="d-flex align-items-center">
                                                <span class="unit-rank badge badge-pill bg-teal text-white mr-3" style="min-width: 2.5rem;">{{ $unit['rank'] }}</span>
                                                <span class="unit-name text-truncate" style="max-width: 180px;">{{ $unit['nama'] }}</span>
                                            </div>
                                            <span class="unit-count font-weight-bold text-teal">{{ number_format($unit['total'], 0, ',', '.') }}</span>
                                        </div>
                                    @empty
                                        <p class="text-muted text-center py-4">Belum ada data unit.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-4">
            <h3 class="public-section-title mb-4 text-center">Pengunjung SISMUT</h3>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="visitor-stat-card text-center p-4">
                        <div class="visitor-stat-number" data-count="{{ $sismutChartData[0]['visitors'] ?? 0 }}">0</div>
                        <div class="visitor-stat-label">Pengunjung Harian</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="visitor-stat-card text-center p-4">
                        <div class="visitor-stat-number" data-count="{{ $sismutChartData[1]['visitors'] ?? 0 }}">0</div>
                        <div class="visitor-stat-label">Pengunjung Bulanan</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="visitor-stat-card text-center p-4">
                        <div class="visitor-stat-number" data-count="{{ $sismutChartData[2]['visitors'] ?? 0 }}">0</div>
                        <div class="visitor-stat-label">Pengunjung Tahunan</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-4">
            <div class="d-flex align-items-end justify-content-between mb-3">
                <div>
                    <p class="public-section-kicker mb-1">Insight terbaru</p>
                    <h2 class="public-section-title mb-0">Infografik pilihan</h2>
                </div>
                <a href="{{ route('infografik.index') }}" class="public-section-link">Buka galeri <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="row">
                @forelse ($infografikTerbaru as $infografik)
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('infografik.detail', $infografik->slug) }}" class="public-infographic-card">
                            @if ($infografik->thumbnail)
                                <img src="{{ asset('storage/gallery/' . $infografik->thumbnail) }}"
                                    class="public-infographic-image" alt="{{ $infografik->judul }}">
                            @else
                                <div class="public-infographic-image d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image fa-2x text-muted"></i>
                                </div>
                            @endif
                            <div class="public-infographic-body">
                                <small>{{ $infografik->kategoriInfografik ?: 'Umum' }}</small>
                                <h4>{{ Str::limit($infografik->judul, 65) }}</h4>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12"><div class="public-empty-state py-4"><p>Belum ada infografik terbaru.</p></div></div>
                @endforelse
            </div>
        </section>

    </main>

@endsection

@push('script')
    <script src="{{ asset('template/plugins/chart.js/Chart.min.js') }}"></script>
    <script>
        var grafikGroup = @json($grafikGroupForChart);
        var sismutChartData = @json($sismutChartData);
        var ckanChartData = @json($ckanChartData);

        function activateDirectoryTab(activeKey, shouldScroll) {
            var activePanel = null;

            document.querySelectorAll('[data-directory-tab]').forEach(function(tab) {
                var isActive = tab.getAttribute('data-directory-tab') === activeKey;
                tab.classList.toggle('active', isActive);
                tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            document.querySelectorAll('[data-directory-panel]').forEach(function(panel) {
                var isActive = panel.getAttribute('data-directory-panel') === activeKey;
                panel.classList.toggle('active', isActive);
                panel.hidden = !isActive;
                if (isActive) {
                    activePanel = panel;
                }
            });

            if (shouldScroll && activePanel) {
                window.setTimeout(function() {
                    activePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 50);
            }
        }

        document.querySelectorAll('[data-directory-tab]').forEach(function(tab) {
            tab.addEventListener('click', function() {
                activateDirectoryTab(tab.getAttribute('data-directory-tab'), false);
            });
        });

        var directoryHash = window.location.hash;
        if (directoryHash === '#data-directory-unit') {
            activateDirectoryTab('unit', true);
        } else if (directoryHash === '#data-directory-jenis-data') {
            activateDirectoryTab('jenis-data', true);
        }

        document.querySelectorAll('[data-directory-filter]').forEach(function(input) {
            var panel = input.closest('[data-directory-panel]');
            var items = Array.prototype.slice.call(panel.querySelectorAll('[data-directory-item]'));
            var toggle = panel.querySelector('[data-directory-toggle]');
            var emptyState = panel.querySelector('[data-directory-empty]');
            var expanded = false;

            function renderDirectory() {
                var keyword = input.value.trim().toLowerCase();
                var visibleCount = 0;

                items.forEach(function(item, index) {
                    var matches = !keyword || (item.getAttribute('data-search-text') || '').indexOf(keyword) !== -1;
                    var shouldShow = keyword ? matches : (expanded || index < 8);

                    item.style.display = shouldShow ? '' : 'none';
                    item.parentElement.style.display = shouldShow ? '' : 'none';
                    if (shouldShow) {
                        visibleCount++;
                    }
                });

                if (emptyState) {
                    emptyState.style.display = items.length > 0 && visibleCount === 0 ? '' : 'none';
                }

                if (toggle) {
                    toggle.style.display = keyword ? 'none' : '';
                    toggle.querySelector('span').textContent = expanded ? 'Sembunyikan' : 'Lihat semua';
                    toggle.querySelector('i').className = expanded ? 'fas fa-arrow-up ml-1' : 'fas fa-arrow-right ml-1';
                }
            }

            input.addEventListener('input', renderDirectory);
            if (toggle) {
                toggle.addEventListener('click', function() {
                    expanded = !expanded;
                    renderDirectory();
                });
            }
            renderDirectory();
        });

        // Group list filter
        var groupFilterInput = document.getElementById('filter-group-list');
        if (groupFilterInput) {
            var groupItems = Array.prototype.slice.call(document.querySelectorAll('[data-group-item]'));
            groupFilterInput.addEventListener('input', function() {
                var keyword = this.value.trim().toLowerCase();
                groupItems.forEach(function(item) {
                    var matches = !keyword || (item.getAttribute('data-search-text') || '').indexOf(keyword) !== -1;
                    item.style.display = matches ? '' : 'none';
                });
            });
        }

        // Chart.js - Pie Chart for Top 10 Unit Data
        if (document.getElementById('line_chart')) {
            var ctx = document.getElementById('line_chart').getContext('2d');
            // Filter out zero values for pie chart
            var filtered = grafikGroup.filter(function(d) { return d.visits > 0; });
            var labels = filtered.map(function(d) { return d.country; });
            var values = filtered.map(function(d) { return d.visits; });
            var colors = [
                '#0f766e', '#14b8a6', '#0d9488', '#0f766e', '#115e59',
                '#064e3b', '#047857', '#059669', '#10b981', '#34d399'
            ];

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors.slice(0, values.length),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    title: {
                        display: true,
                        text: 'Top 10 Unit Data Terisi',
                        fontSize: 16,
                        fontColor: '#2d3748',
                        fontStyle: 'bold',
                        padding: 20
                    },
                    legend: {
                        display: false
                    },
                    tooltips: {
                        callbacks: {
                            label: function(item, data) {
                                var value = data.datasets[0].data[item.index];
                                var label = data.labels[item.index];
                                var total = data.datasets[0].data.reduce(function(a, b) { return a + b; }, 0);
                                var percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return label + ': ' + value.toLocaleString('id-ID') + ' data (' + percentage + '%)';
                            }
                        }
                    }
                }
            });
        }

    </script>

    <style>
        .visitor-stat-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: 1px solid #eef2f1;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .visitor-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }
        .visitor-stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: #0f766e;
            line-height: 1.2;
            margin-bottom: 0.5rem;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .visitor-stat-label {
            font-size: 1rem;
            color: #6b7b76;
            font-weight: 500;
        }
        @media (max-width: 767px) {
            .visitor-stat-number { font-size: 2.5rem; }
        }

        /* Group mini cards */
        .public-group-mini {
            border-radius: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            background: transparent;
        }
        .public-group-mini:hover {
            transform: translateY(-2px);
            text-decoration: none;
        }
        .public-group-mini-image {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            padding: 0.5rem;
        }
        .public-group-mini-image img {
            max-width: 100%;
            max-height: 70px;
            object-fit: contain;
        }
        .public-group-mini-name {
            font-size: 0.7rem;
            color: #2d3748;
            font-weight: 500;
            line-height: 1.2;
            word-break: break-word;
        }
        @media (min-width: 1200px) {
            .col-xl-11th {
                flex: 0 0 9.090909%;
                max-width: 9.090909%;
            }
        }
    </style>

    <script>
        // Count-up animation for visitor stats
        function animateCountUp(element) {
            const target = parseInt(element.getAttribute('data-count')) || 0;
            const duration = 1500;
            const startTime = performance.now();
            const isLarge = target > 999;

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(target * eased);

                element.textContent = isLarge
                    ? current.toLocaleString('id-ID')
                    : current.toString();

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    element.textContent = target.toLocaleString('id-ID');
                }
            }
            requestAnimationFrame(update);
        }

        // Trigger animation when section is visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.querySelectorAll('.visitor-stat-number').forEach(animateCountUp);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        document.querySelectorAll('.visitor-stat-card').forEach(card => {
            observer.observe(card);
        });
    </script>

@endpush
