@extends('template.app')

@section('title', ucwords(str_replace([':', '_', '-', '*'], ' ', $title)))

@section('content')
    <main class="admin-data-page container-fluid">
        <section class="admin-data-hero mb-4">
            <div>
                <span class="public-section-kicker">Master data</span>
                <h1>Daftar urusan</h1>
                <p>Kelola urusan dan lihat ringkasan element data tanpa memuat seluruh detail sekaligus.</p>
            </div>
            <div class="admin-data-hero-icon"><i class="fas fa-layer-group"></i></div>
        </section>

        <section class="admin-data-card">
            <div class="admin-data-card-heading">
                <div>
                    <span class="public-section-kicker">Katalog urusan</span>
                    <h2>{{ $data->total() }} urusan terdaftar</h2>
                </div>
                @can('create-' . $route)
                    <a href="{{ route($route . '.create') }}" class="element-primary-button">
                        <i class="fas fa-plus mr-1"></i> Tambah urusan
                    </a>
                @endcan
            </div>

            <form action="{{ route($route . '.index') }}" method="GET" class="admin-data-search">
                <label for="group-search"><i class="fas fa-search"></i></label>
                <input type="search" id="group-search" name="nama" value="{{ $search['nama'] ?? '' }}"
                    placeholder="Cari nama urusan..." autocomplete="off">
                <button type="submit" class="element-primary-button">Cari data</button>
            </form>

            <div class="admin-data-table-wrap">
                <table class="admin-data-table">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode</th>
                            <th>Urusan</th>
                            <th class="text-center">Element</th>
                            <th class="text-center">Sub-element</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $item)
                            <tr>
                                <td class="text-center admin-data-number">
                                    {{ $index + 1 + ($data->currentPage() - 1) * $data->perPage() }}
                                </td>
                                <td><span class="element-code">{{ $item->kode }}</span></td>
                                <td>
                                    <a href="{{ route('data-dasar.group', $item->id) }}" class="admin-data-name">
                                        <span class="admin-data-color" style="background: {{ $item->warna ?: '#0f766e' }}"></span>
                                        <span>
                                            <strong>{{ $item->nama }}</strong>
                                            <small>Lihat data dasar <i class="fas fa-arrow-right ml-1"></i></small>
                                        </span>
                                    </a>
                                </td>
                                <td class="text-center"><span class="admin-data-count">{{ $item->has_element_count }}</span></td>
                                <td class="text-center"><span class="admin-data-count muted">{{ $item->total_sub_element_count }}</span></td>
                                <td class="text-center">
                                    <div class="admin-data-actions">
                                        <a href="{{ route('data-dasar.group', $item->id) }}" class="element-action-button success"
                                            title="Lihat data"><i class="fas fa-eye"></i></a>
                                        @can('edit-' . $route)
                                            <a href="{{ route($route . '.edit', $item->id) }}" class="element-action-button warning"
                                                title="Edit"><i class="ik ik-edit-2"></i></a>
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
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="admin-data-empty">
                                        <i class="fas fa-search-minus"></i>
                                        <strong>Urusan tidak ditemukan</strong>
                                        <span>Coba kata kunci lain.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-data-card-footer">
                <span>Menampilkan {{ $data->firstItem() ?: 0 }}–{{ $data->lastItem() ?: 0 }} dari {{ $data->total() }} urusan</span>
                <div class="admin-data-pagination">
                    @if ($data->hasMorePages())
                        <a href="{{ $data->nextPageUrl() }}" class="element-secondary-button">
                            Tampilkan 20 data lainnya <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    @endif
                    {{ $data->links('template.pagination') }}
                </div>
            </div>
        </section>
    </main>
@endsection
