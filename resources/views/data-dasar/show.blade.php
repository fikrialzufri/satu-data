@extends('template.app')

@section('title', $title . ' · Data Dasar')

@section('content')
    @php
        $isGroup = $type !== 'unit';
        $backAnchor = '#data-directory';
        $recordDescription = $record->keterangan ?: ($isGroup
            ? 'Kumpulan element data yang termasuk dalam jenis data ini.'
            : 'Kumpulan element data yang dikelola oleh unit kerja ini.');
        $heroLogo = !$isGroup && $record->logo
            ? asset('storage/unit/thumbnail/' . $record->logo)
            : null;
        $heroLogoAlt = !$isGroup ? ($record->nama_singkat ?: $record->nama) : '';
    @endphp

    <main class="public-page data-basic-page container-fluid">
        <nav class="data-basic-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
            <span>/</span>
            <span>Data dasar</span>
            <span>/</span>
            <strong>{{ $title }}</strong>
        </nav>

        <section class="data-basic-hero public-context-hero mb-4" style="--data-accent: {{ $accent }}; --hero-color: {{ $accent }};">
            <div class="public-context-hero-background" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="data-basic-hero-content">
                <div class="public-context-hero-brand data-basic-context-brand">
                    <span class="public-context-hero-mark">
                        <i class="fas {{ $isGroup ? 'fa-database' : 'fa-building' }}" aria-hidden="true"></i>
                    </span>
                    <span>{{ $isGroup ? 'Jenis Data' : 'Unit kerja' }}</span>
                </div>
                <a href="{{ route('home') . $backAnchor }}" class="data-basic-back-link">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke direktori
                </a>
                <span class="data-basic-eyebrow"><i class="fas {{ $isGroup ? 'fa-database' : 'fa-building' }} mr-2"></i> Data dasar · {{ $label }}</span>
                <h1>{{ $title }}</h1>
                <p>{{ $recordDescription }}</p>
                <div class="data-basic-meta">
                    @if ($isGroup)
                        <span><i class="fas fa-hashtag mr-1"></i> Kode {{ $record->kode }}</span>
                    @else
                        <span><i class="fas fa-id-badge mr-1"></i> {{ $record->nama_singkat ?: 'Unit kerja' }}</span>
                        @if ($record->jenis_unit)
                            <span><i class="fas fa-sitemap mr-1"></i> {{ $record->jenis_unit }}</span>
                        @endif
                    @endif
                    <span><i class="fas fa-database mr-1"></i> {{ $totalElements }} element</span>
                </div>
            </div>
            <div class="data-basic-hero-icon">
                @if ($heroLogo)
                    <img src="{{ $heroLogo }}" alt="Logo {{ $heroLogoAlt }}">
                @else
                    <i class="fas {{ $isGroup ? 'fa-database' : 'fa-building' }}" aria-hidden="true"></i>
                @endif
            </div>
        </section>

        <section class="data-basic-summary-grid mb-4">
            <article class="data-basic-summary-card">
                <span class="data-basic-summary-icon"><i class="fas fa-database"></i></span>
                <div><small>Element data</small><strong>{{ number_format($totalElements, 0, ',', '.') }}</strong><span>indikator terdaftar</span></div>
            </article>
            <article class="data-basic-summary-card">
                <span class="data-basic-summary-icon"><i class="fas fa-list-ol"></i></span>
                <div><small>Sub-element</small><strong>{{ number_format($totalSubElements, 0, ',', '.') }}</strong><span>detail indikator</span></div>
            </article>
            <article class="data-basic-summary-card">
                <span class="data-basic-summary-icon"><i class="fas fa-building"></i></span>
                <div><small>{{ $isGroup ? 'Unit terhubung' : 'Jenis data terhubung' }}</small><strong>{{ number_format($isGroup ? $totalUnits : $totalGroups, 0, ',', '.') }}</strong><span>cakupan data</span></div>
            </article>
        </section>

        <section class="public-content-card data-basic-content-card">
            <div class="data-basic-content-heading">
                <div>
                    <span class="public-section-kicker">Katalog data</span>
                    <h2>Daftar element data</h2>
                    <p>Data disusun berdasarkan urusan dan dapat dibuka untuk melihat indikator lengkap.</p>
                </div>
                <span class="data-basic-heading-badge"><i class="fas fa-table mr-1"></i> {{ $totalElements }} baris</span>
            </div>

            <form action="{{ url()->current() }}" method="GET" class="data-basic-search-form">
                <label for="data-basic-search"><i class="fas fa-search"></i></label>
                <input type="search" id="data-basic-search" name="q" value="{{ $query }}"
                    placeholder="Cari nama element atau kode..." autocomplete="off">
                <button type="submit" class="element-primary-button">Cari data</button>
            </form>

            @forelse ($sections as $section)
                <div class="data-basic-section">
                    <div class="data-basic-section-heading" style="--section-accent: {{ $section['color'] }};">
                        <div>
                            <span>Urusan</span>
                            <h3>{{ $section['name'] }}</h3>
                        </div>
                        <strong>{{ $section['items']->count() }} element</strong>
                    </div>
                    <div class="data-basic-table-wrap">
                        <table class="data-basic-table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama element</th>
                                    <th>Kode</th>
                                    @if ($isGroup)
                                        <th>Unit kerja</th>
                                    @endif
                                    <th>Jenis data</th>
                                    <th class="text-center">Indikator</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($section['items'] as $index => $element)
                                    <tr>
                                        <td class="text-center data-basic-number">{{ $index + 1 }}</td>
                                        <td>
                                            <a href="{{ route('kategorielement', ['element_id' => $element->id]) }}" class="data-basic-element-link">
                                                <strong>{{ $element->nama }}</strong>
                                                <span>Lihat detail data <i class="fas fa-arrow-right ml-1"></i></span>
                                            </a>
                                        </td>
                                        <td><span class="element-code">{{ $element->kode }}</span></td>
                                        @if ($isGroup)
                                            <td><span class="data-basic-unit-name">{{ $element->unit ?: '-' }}</span></td>
                                        @endif
                                        <td><span class="element-tag element-tag-muted">{{ $element->jenis_data ?: '-' }}</span></td>
                                        <td class="text-center"><span class="data-basic-count">{{ $element->has_sub_element_count }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="data-basic-empty">
                    <span><i class="fas fa-search-minus"></i></span>
                    <strong>Data belum ditemukan</strong>
                    <p>Belum ada element yang sesuai dengan pencarian Anda.</p>
                </div>
            @endforelse
        </section>

        <style>
            .data-basic-table,
            .data-basic-table th,
            .data-basic-table td,
            .data-basic-element-link,
            .element-code,
            .data-basic-unit-name,
            .element-tag,
            .data-basic-count,
            .data-basic-number {
                font-size: 16px !important;
            }
        </style>
    </main>
@endsection
