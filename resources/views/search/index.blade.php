@extends('template.app')

@section('title', $title)

@section('content')
    <div class="public-page container-fluid">
        <section class="public-search-hero public-context-hero mb-4" style="--hero-color: #0f766e;">
            <div class="public-context-hero-background" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="public-context-hero-brand public-search-context-brand">
                <span class="public-context-hero-mark">
                    <img src="{{ asset('img/favicomahulu.png') }}" alt="Logo Kabupaten Mahakam Ulu">
                </span>
                <span>SISMUT</span>
            </div>
            <div class="public-eyebrow"><i class="fas fa-compass mr-2"></i> Jelajah SISMUT</div>
            <h1>Temukan data yang Anda butuhkan.</h1>
            <p>Gunakan satu kata kunci untuk mencari informasi statistik, unit kerja, elemen data, dan infografik.</p>

            <form action="{{ route('search') }}" method="GET" class="public-search-form mt-4">
                <div class="public-search-input">
                    <i class="fas fa-search"></i>
                    <input type="search" name="q" value="{{ $query }}" autofocus
                        placeholder="Contoh: pendidikan, kesehatan, kecamatan..." aria-label="Kata kunci pencarian">
                </div>
                <button type="submit" class="btn public-btn-primary">Cari data</button>
            </form>
        </section>

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div>
                @if ($query !== '')
                    <p class="public-section-kicker mb-1">Hasil pencarian</p>
                    <h2 class="public-section-title mb-0">{{ $results->count() }} data untuk “{{ $query }}”</h2>
                @else
                    <p class="public-section-kicker mb-1">Pencarian global</p>
                    <h2 class="public-section-title mb-0">Pilih topik untuk mulai menjelajah</h2>
                @endif
            </div>
            @if ($query !== '')
                <a href="{{ route('search') }}" class="public-link mt-3 mt-md-0"><i class="fas fa-redo-alt mr-1"></i> Reset pencarian</a>
            @endif
        </div>

        <div class="public-filter-list mb-4">
            <a href="{{ route('search', ['q' => $query]) }}"
                class="public-filter-chip {{ !$selectedType ? 'active' : '' }}">Semua topik</a>
            @foreach ($models as $type => $model)
                <a href="{{ route('search', ['q' => $query, 'type' => $type]) }}"
                    class="public-filter-chip {{ $selectedType === $type ? 'active' : '' }}">
                    <i class="fas {{ $model['icon'] }} mr-1"></i> {{ $model['label'] }}
                </a>
            @endforeach
        </div>

        @if ($query === '')
            <div class="public-empty-state">
                <div class="public-empty-icon"><i class="fas fa-search"></i></div>
                <h3>Cari di seluruh data publik</h3>
                <p>Hasil pencarian akan dikelompokkan berdasarkan jenis data agar lebih mudah ditemukan.</p>
            </div>
        @elseif ($results->isEmpty())
            <div class="public-empty-state">
                <div class="public-empty-icon"><i class="fas fa-search-minus"></i></div>
                <h3>Belum ada hasil yang cocok</h3>
                <p>Coba kata kunci lain atau gunakan nama unit, urusan, maupun judul infografik.</p>
            </div>
        @else
            <div class="row">
                @foreach ($results as $result)
                    <div class="col-xl-4 col-md-6 mb-4">
                        <a href="{{ $result['url'] }}" class="public-result-card h-100">
                            <div class="public-result-icon"><i class="fas {{ $result['icon'] }}"></i></div>
                            <div class="flex-grow-1">
                                <span class="public-result-type">{{ $result['label'] }}</span>
                                <h3>{{ $result['title'] }}</h3>
                                @if ($result['description'] !== '')
                                    <p>{{ $result['description'] }}</p>
                                @endif
                                <span class="public-result-meta">
                                    <span>Lihat detail <i class="fas fa-arrow-right ml-1"></i></span>
                                    @if ($result['date_label'])
                                        <span>{{ $result['date_label'] }}</span>
                                    @endif
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
