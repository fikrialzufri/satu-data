@extends('template.app')

@section('title', ucwords(str_replace([':', '_', '-', '*'], ' ', $title)))

@section('content')
    <main class="public-page public-gallery-page container-fluid">
        <section class="public-gallery-hero public-context-hero mb-4" style="--hero-color: #0f766e;">
            <div class="public-context-hero-background" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="public-gallery-hero-content">
                <div class="public-context-hero-brand public-gallery-context-brand">
                    <span class="public-context-hero-mark">
                        <img src="{{ asset('img/favicomahulu.png') }}" alt="Logo Kabupaten Mahakam Ulu" loading="eager">
                    </span>
                    <span>SISMUT <small>· Mahakam Ulu</small></span>
                </div>
                <p class="public-gallery-eyebrow"><span class="public-gallery-eyebrow-dot"></span> Pusat visual data daerah</p>
                <h1>Data yang terlihat.<br><em>Insight yang lebih dekat.</em></h1>
                <p class="public-gallery-hero-description">
                    Temukan statistik sektoral Kabupaten Mahakam Ulu dalam visual yang ringkas, informatif, dan mudah dipahami.
                </p>
                <div class="public-gallery-hero-meta" aria-label="Ringkasan infografik">
                    <span><strong>{{ number_format($total, 0, ',', '.') }}</strong> koleksi visual</span>
                    <span><i class="fas fa-chart-pie mr-1"></i> Terbuka untuk publik</span>
                </div>
            </div>
            <div class="public-gallery-hero-art" aria-hidden="true">
                <div class="public-gallery-art-grid"></div>
                <div class="public-gallery-art-glow"></div>
                <div class="public-gallery-art-card public-gallery-art-card-back"></div>
                <div class="public-gallery-art-card public-gallery-art-card-middle"></div>
                <div class="public-gallery-art-card public-gallery-art-card-front">
                    <div class="public-gallery-art-card-topline">
                        <span>DATA PULSE</span>
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <div class="public-gallery-art-card-icon"><i class="fas fa-chart-pie"></i></div>
                    <div class="public-gallery-art-card-bottomline">
                        <span>Insight<br>data</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
            @can('create-infografik')
                <a href="{{ route('infografik.create') }}" class="public-gallery-create-button">
                    <i class="fas fa-plus mr-1"></i> Tambah infografik
                </a>
            @endcan
        </section>

        <section class="public-gallery-toolbar mb-4" aria-labelledby="gallery-filter-title">
            <div class="public-gallery-toolbar-heading">
                <div>
                    <p class="public-section-kicker mb-1">Koleksi visual</p>
                    <h2 id="gallery-filter-title">Jelajahi infografik</h2>
                    <p class="public-gallery-toolbar-note">Gunakan filter untuk menemukan data yang paling relevan.</p>
                </div>
                <span class="public-gallery-total"><i class="fas fa-layer-group mr-1"></i> {{ number_format($total, 0, ',', '.') }} hasil</span>
            </div>

            <form method="GET" action="{{ route('infografik.index') }}" class="public-gallery-filter-form">
                <div class="public-gallery-filter-field public-gallery-filter-search">
                    <label for="judul">Cari infografik</label>
                    <div class="public-gallery-control">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <input type="search" id="judul" name="judul" value="{{ $search }}"
                            placeholder="Cari berdasarkan judul..." autocomplete="off">
                    </div>
                </div>
                <div class="public-gallery-filter-field">
                    <label for="kategori_infografik_id">Topik</label>
                    <select id="kategori_infografik_id" name="kategori_infografik_id" class="public-gallery-control">
                        <option value="">Semua topik</option>
                        @foreach ($kategoriOptions as $option)
                            <option value="{{ $option['id'] }}" {{ $kategoriId == $option['id'] ? 'selected' : '' }}>
                                {{ $option['value'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="public-gallery-filter-field">
                    <label for="sort">Urutan</label>
                    <select id="sort" name="sort" class="public-gallery-control">
                        <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ $sort == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="a-z" {{ $sort == 'a-z' ? 'selected' : '' }}>A–Z</option>
                        <option value="z-a" {{ $sort == 'z-a' ? 'selected' : '' }}>Z–A</option>
                    </select>
                </div>
                <button type="submit" class="public-gallery-filter-submit">
                    <i class="fas fa-sliders-h mr-1"></i> Terapkan
                </button>
                @if ($search || $kategoriId || $sort !== 'terbaru')
                    <a href="{{ route('infografik.index') }}" class="public-gallery-reset">Reset</a>
                @endif
            </form>

            <div class="public-gallery-api-row">
                <div class="public-gallery-api-label">
                    <span><i class="fas fa-code mr-1"></i> API publik</span>
                    <code id="urlapi">{{ route('infografik.api') }}</code>
                </div>
                <button class="public-gallery-api-button" id="buttonCopy" type="button" title="Salin URL API">
                    <i class="fas fa-copy mr-1"></i> Salin URL
                </button>
            </div>
        </section>

        <div class="public-gallery-results-heading">
            <div>
                <h2>Daftar infografik</h2>
                @if ($total > 0)
                    <p>Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ number_format($total, 0, ',', '.') }} infografik.</p>
                @else
                    <p>Belum ada hasil yang sesuai dengan filter.</p>
                @endif
            </div>
        </div>

        <section class="public-infographic-grid" aria-label="Daftar infografik">
            @forelse ($data as $infografik)
                <article class="public-infographic-tile{{ $loop->first ? ' public-infographic-tile-featured' : '' }}">
                    <div class="public-infographic-tile-media">
                        <a href="{{ route('infografik.detail', $infografik->slug) }}" class="public-infographic-tile-image-link">
                            @if ($infografik->thumbnail)
                                <img src="{{ asset('storage/gallery/' . $infografik->thumbnail) }}"
                                    alt="{{ $infografik->judul }}" loading="lazy">
                            @else
                                <div class="public-infographic-placeholder">
                                    <i class="fas fa-image" aria-hidden="true"></i>
                                    <span>Belum ada gambar</span>
                                </div>
                            @endif
                            <span class="public-infographic-image-label"><i class="fas fa-chart-pie mr-1"></i> Infografik</span>
                        </a>

                        @canany(['edit-infografik', 'delete-infografik'])
                            <div class="public-infographic-admin-actions" aria-label="Aksi infografik">
                                @can('edit-infografik')
                                    <a href="{{ route('infografik.edit', $infografik->id) }}" class="public-infographic-admin-button edit"
                                        title="Edit infografik" aria-label="Edit infografik">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                @endcan
                                @can('delete-infografik')
                                    <form id="form-{{ $infografik->id }}" action="{{ route('infografik.destroy', $infografik->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" class="public-infographic-admin-button delete" title="Hapus infografik"
                                        aria-label="Hapus infografik" onclick="deleteconf('{{ $infografik->id }}');">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                @endcan
                            </div>
                        @endcanany
                    </div>

                    <div class="public-infographic-tile-body">
                        <div class="public-infographic-tile-meta">
                            <span class="public-infographic-category">{{ $infografik->kategoriInfografik ?: 'Umum' }}</span>
                            <span class="public-infographic-viewer"><i class="fas fa-eye mr-1"></i> {{ number_format($infografik->viewer ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <h3>
                            <a href="{{ route('infografik.detail', $infografik->slug) }}">{{ Str::limit($infografik->judul, 65) }}</a>
                        </h3>
                        @if ($infografik->isi_infografik)
                            <p>{{ Str::limit(strip_tags($infografik->isi_infografik), 96) }}</p>
                        @endif
                        <a href="{{ route('infografik.detail', $infografik->slug) }}" class="public-infographic-detail-link">
                            Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="public-gallery-empty">
                    <span class="public-gallery-empty-icon"><i class="fas fa-search"></i></span>
                    <h3>Infografik belum ditemukan</h3>
                    <p>Coba ubah kata kunci atau pilih topik yang lain.</p>
                    <a href="{{ route('infografik.index') }}" class="public-gallery-empty-link">Lihat semua infografik</a>
                </div>
            @endforelse
        </section>

        @if ($data->hasPages())
            <nav class="public-gallery-pagination" aria-label="Navigasi halaman infografik">
                {{ $data->appends(request()->query())->links() }}
            </nav>
        @endif
    </main>
@endsection

@push('script')
    <script>
        $('#buttonCopy').on('click', function() {
            var copyText = $('#urlapi').text();
            var button = $(this);
            var original = button.html();

            if (navigator.clipboard) {
                navigator.clipboard.writeText(copyText);
            } else {
                var temporary = $('<input>');
                $('body').append(temporary);
                temporary.val(copyText).select();
                document.execCommand('copy');
                temporary.remove();
            }

            button.html('<i class="fas fa-check mr-1"></i> Tersalin');
            window.setTimeout(function() {
                button.html(original);
            }, 1800);
        });
    </script>
@endpush
