@extends('template.app')

@section('title', $title)

@section('content')
    @php
        $currentSearch = request('nama', '');
        $heroColor = $selectedUnit && $selectedUnit->jenis_unit_warna
            ? $selectedUnit->jenis_unit_warna
            : '#0f766e';
        $heroLogo = $selectedUnit && $selectedUnit->logo
            ? asset('storage/unit/thumbnail/' . $selectedUnit->logo)
            : null;
    @endphp

    <main class="public-page element-catalog-page container-fluid">
        <section class="element-detail-hero element-catalog-hero public-context-hero mb-4" style="--hero-color: {{ $heroColor }};">
            <div class="public-context-hero-background" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="element-detail-hero-content">
                <div class="public-eyebrow public-context-hero-brand">
                    <span class="public-context-hero-mark">
                        @if ($heroLogo)
                            <img src="{{ $heroLogo }}" alt="Logo {{ $selectedUnit->nama_singkat ?: $selectedUnit->nama }}">
                        @else
                            <i class="fas fa-database" aria-hidden="true"></i>
                        @endif
                    </span>
                    <span>Katalog data sektoral</span>
                </div>
                <h1>Jelajahi element data</h1>
                <p>Temukan indikator, urusan, dan kelompok data dari seluruh unit kerja Kabupaten Mahakam Ulu.</p>
                <div class="element-detail-meta">
                    <span><i class="fas fa-layer-group mr-2"></i>{{ number_format($data->total(), 0, ',', '.') }} element ditemukan</span>
                    @if ($unit_id)
                        <span><i class="fas fa-building mr-2"></i>{{ $title }}</span>
                    @else
                        <span><i class="fas fa-globe-asia mr-2"></i>Seluruh unit kerja</span>
                    @endif
                </div>
            </div>
            <div class="element-detail-hero-icon"><i class="fas fa-sitemap"></i></div>
        </section>

        @guest
            <section class="element-unit-strip mb-4">
                <div class="element-unit-strip-heading">
                    <div>
                        <span class="public-section-kicker">Sumber data</span>
                        <h2>Filter berdasarkan unit kerja</h2>
                    </div>
                    <a href="{{ route('element.index') }}" class="public-link">Reset <i class="fas fa-redo-alt ml-1"></i></a>
                </div>
                <div class="element-unit-filter">
                    <label for="element-unit-filter-input"><i class="fas fa-search"></i></label>
                    <input type="search" id="element-unit-filter-input"
                        placeholder="Ketik nama atau kode unit kerja..." autocomplete="off">
                </div>
                <div class="element-unit-chips">
                    @foreach ($unit ?? [] as $unitItem)
                        <a href="{{ route('element.index', ['unit_id' => $unitItem->id]) }}"
                            class="element-unit-chip {{ (string) $unit_id === (string) $unitItem->id ? 'active' : '' }}"
                            data-unit-filter-item="{{ strtolower($unitItem->nama_singkat . ' ' . $unitItem->nama . ' ' . ($unitItem->jenis_unit ?? '')) }}">
                            <i class="fas fa-building mr-1"></i>{{ $unitItem->nama_singkat ?: $unitItem->nama }}
                        </a>
                    @endforeach
                </div>
                <div class="element-unit-filter-empty" id="element-unit-filter-empty" style="display: none;">
                    <i class="fas fa-search-minus mr-1"></i> Unit kerja tidak ditemukan.
                </div>
            </section>
        @endguest

        <section class="element-catalog-card mb-4">
            <div class="element-catalog-heading">
                <div>
                    <span class="public-section-kicker">Daftar indikator</span>
                    <h2>{{ $unit_id ? $title : 'Semua element data' }}</h2>
                    <p>Gunakan pencarian untuk menemukan nama element atau kode data.</p>
                </div>
                <div class="element-catalog-actions">
                    @canany(['import-' . $route])
                        <a href="{{ route($route . '.import') }}" class="element-secondary-button">
                            <i class="fas fa-file-import mr-1"></i> Import
                        </a>
                    @endcan
                    @if ($unit_id)
                        @canany(['download-' . $route])
                            <button type="button" class="element-secondary-button btnDownloadElement">
                                <i class="fas fa-download mr-1"></i> Download
                            </button>
                        @endcan
                        @can('create-' . $route)
                            <form action="{{ route('element.ckan.unit', $unit_id) }}" method="POST" class="element-catalog-inline-form">
                                @csrf
                                <button type="submit" class="element-secondary-button element-ckan-bulk-button">
                                    <i class="ik ik-send mr-1"></i> Kirim unit ke CKAN
                                </button>
                            </form>
                        @endcan
                        @canany(['create-' . $route])
                            <a href="{{ route($route . '.create') }}?unit_id={{ $unit_id }}" class="element-primary-button">
                                <i class="fas fa-plus mr-1"></i> Tambah data
                            </a>
                        @endcan
                    @endif
                </div>
            </div>

            <form action="{{ route('element.index') }}" method="GET" class="element-catalog-search">
                @if ($unit_id)
                    <input type="hidden" name="unit_id" value="{{ $unit_id }}">
                @endif
                <label for="nama"><i class="fas fa-search"></i></label>
                <input type="search" id="nama" name="nama" value="{{ $currentSearch }}"
                    placeholder="Cari nama element atau kode..." autocomplete="off">
                <button type="submit" class="element-primary-button">Cari data</button>
            </form>

            <div class="element-catalog-table-wrap">
                <table class="element-catalog-table" id="example">
                    <thead>
                        <tr>
                            <th class="text-center element-catalog-number">No</th>
                            <th>Element data</th>
                            <th>Kode</th>
                            <th>Urusan</th>
                            <th>Jenis data</th>
                            <th>Metadata</th>
                            <th class="text-center">Indikator</th>
                            @canany(['edit-' . $route, 'delete-' . $route, 'create-' . $route])
                                <th class="text-center element-catalog-action">Aksi</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $item)
                            <tr>
                                <td class="text-center element-catalog-row-number">
                                    {{ $index + 1 + ($data->currentPage() - 1) * $data->perPage() }}
                                </td>
                                <td>
                                    <a @auth href="{{ route('sub_element.index') }}?element_id={{ $item->id }}" @endauth
                                        @guest href="{{ route('kategorielement') }}?element_id={{ $item->id }}" @endguest
                                        class="element-catalog-name-link">
                                        <strong>{{ $item->nama }}</strong>
                                        <span>Lihat detail element <i class="fas fa-arrow-right ml-1"></i></span>
                                    </a>
                                </td>
                                <td><span class="element-code">{{ $item->kode }}</span></td>
                                <td><span class="element-tag">{{ $item->group ?: '-' }}</span></td>
                                <td><span class="element-tag element-tag-muted">{{ $item->jenis_data ?: '-' }}</span></td>
                                <td>
                                    @if ($item->metadata_pdf)
                                        <a href="{{ route('element.metadata', $item->id) }}" target="_blank" rel="noopener"
                                            class="element-metadata-link">
                                            <i class="fas fa-file-pdf mr-1"></i> Lihat PDF
                                        </a>
                                    @else
                                        <span class="element-muted-text">Belum tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a @auth href="{{ route('sub_element.index') }}?element_id={{ $item->id }}" @endauth
                                        @guest href="{{ route('kategorielement') }}?element_id={{ $item->id }}" @endguest
                                        class="element-indicator-count">
                                        <i class="fas fa-list-ul"></i>
                                        <strong>{{ $item->total_sub_element }}</strong>
                                        <span>data</span>
                                    </a>
                                </td>
                                @canany(['edit-' . $route, 'delete-' . $route, 'create-' . $route])
                                    <td class="text-center">
                                        <div class="element-action-group">
                                            @can('edit-' . $route)
                                                <a href="{{ route($route . '.edit', $item->id) }}?unit_id={{ $item->unit_id }}"
                                                    class="element-action-button warning" title="Edit">
                                                    <i class="ik ik-edit-2"></i>
                                                </a>
                                            @endcan
                                            @can('delete-' . $route)
                                                <form id="form-{{ $item->id }}" action="{{ route($route . '.destroy', $item->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button class="element-action-button danger" title="Hapus"
                                                    onclick="deleteconf('{{ $item->id }}')" type="button">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endcan
                                            @can('create-' . $route)
                                                <form action="{{ route($route . '.ckan', $item->id) }}?page={{ request('page') }}" method="POST" style="display:inline;">
                                                    {{ csrf_field() }}
                                                    <button type="submit" class="element-action-button success" title="Kirim ke CKAN">
                                                        <i class="ik ik-send"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                @endcanany
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="element-empty-row">
                                        <i class="fas fa-search-minus"></i>
                                        <strong>Element tidak ditemukan</strong>
                                        <span>Coba kata kunci lain atau pilih unit kerja yang berbeda.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="element-catalog-footer">
                <span>Menampilkan {{ $data->firstItem() ?: 0 }}–{{ $data->lastItem() ?: 0 }} dari {{ $data->total() }} element</span>
                {{ $data->appends(request()->input())->links('template.pagination') }}
            </div>
        </section>
    </main>

    @if ($unit_id)
        <div class="modal fade" id="downloadElement" tabindex="-1" role="dialog" aria-labelledby="downloadElementLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content element-download-modal">
                    <div class="modal-header">
                        <div>
                            <span class="public-section-kicker">Export data</span>
                            <h5 id="downloadElementLabel" class="mb-0">Download element data</h5>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="element-download-fields">
                            <label><span>Tahun pertama</span><input type="text" id="tahun1" class="form-control" placeholder="2024"></label>
                            <label><span>Tahun terakhir</span><input type="text" id="tahun2" class="form-control" placeholder="2025"></label>
                        </div>
                        <small id="textDownloadElementError1" class="text-danger d-block"></small>
                        <small id="textDownloadElementError2" class="text-danger d-block"></small>
                    </div>
                    <div class="modal-footer">
                        <button class="element-primary-button" id="btnDownloadDataElement" type="button"><i class="fas fa-download mr-1"></i> Download data</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('head')
    <link href="{{ asset('dist/css/bootstrap-datepicker.css') }}" rel="stylesheet">
@endpush

@push('script')
    <script src="{{ asset('dist/js/bootstrap-datepicker.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var filterInput = document.getElementById('element-unit-filter-input');
            var filterEmpty = document.getElementById('element-unit-filter-empty');

            if (!filterInput) {
                return;
            }

            var unitChips = Array.prototype.slice.call(document.querySelectorAll('[data-unit-filter-item]'));

            filterInput.addEventListener('input', function() {
                var keyword = filterInput.value.trim().toLowerCase();
                var visibleCount = 0;

                unitChips.forEach(function(chip) {
                    var matches = !keyword || (chip.getAttribute('data-unit-filter-item') || '').indexOf(keyword) !== -1;
                    chip.style.display = matches ? '' : 'none';
                    if (matches) {
                        visibleCount++;
                    }
                });

                if (filterEmpty) {
                    filterEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });
    </script>
    @if ($unit_id)
        <script>
            $(function() {
                $('.btnDownloadElement').on('click', function() {
                    $('#downloadElement').modal('show');
                });

                $('#downloadElement').on('shown.bs.modal', function() {
                    $('#tahun1, #tahun2').datepicker({
                        format: 'yyyy',
                        viewMode: 'years',
                        minViewMode: 'years',
                        autoclose: true
                    });
                });

                $('#tahun1, #tahun2').on('change', function() {
                    $('#textDownloadElementError1, #textDownloadElementError2').text('');
                });

                $('#btnDownloadDataElement').on('click', function() {
                    const tahun1 = $('#tahun1').val();
                    const tahun2 = $('#tahun2').val();

                    if (!tahun1) {
                        $('#textDownloadElementError1').text('Tahun pertama wajib diisi.');
                        return;
                    }
                    if (!tahun2) {
                        $('#textDownloadElementError2').text('Tahun terakhir wajib diisi.');
                        return;
                    }

                    window.location.href = "{{ route($route . '.download') }}?unit_id={{ $unit_id }}&tahun1=" + tahun1 + "&tahun2=" + tahun2;
                });
            });
        </script>
    @endif
@endpush
