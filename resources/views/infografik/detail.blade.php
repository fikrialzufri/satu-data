@extends('template.app')
@section('title', ucwords(str_replace([':', '_', '-', '*'], ' ', $title)))

@section('content')
    <main class="public-page public-infographic-detail-page container-fluid">
        <nav class="public-infographic-detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('infografik.index') }}"><i class="fas fa-arrow-left mr-1"></i> Galeri infografik</a>
            <span>/</span>
            <span>Detail infografik</span>
        </nav>

        @php
            $kategoriName = $kategoriInfografik && is_object($kategoriInfografik) ? $kategoriInfografik->nama : 'Umum';
            $createdName = $infografik->createdBy->name ?? 'Admin Sismut';
            $updatedName = $infografik->updatedBy->name ?? 'Admin Sismut';
            $authorName = $createdName;

            if ($infografik->created_by && $infografik->updated_by && $infografik->created_by !== $infografik->updated_by) {
                $authorName .= ' · Diperbarui oleh ' . $updatedName;
            }
        @endphp

        <section class="public-infographic-detail-hero">
            <div class="public-infographic-detail-hero-content">
                <div class="public-infographic-detail-kicker">
                    <span class="public-infographic-detail-kicker-dot"></span>
                    {{ $kategoriName }}
                </div>
                <h1>{{ $infografik->judul }}</h1>
                <p>Visual data publik Kabupaten Mahakam Ulu yang dirangkum untuk membantu membaca fakta dengan lebih cepat.</p>
                <div class="public-infographic-detail-meta">
                    <span><i class="far fa-calendar-alt mr-1"></i> {{ $infografik->created_at->format('d M Y') }}</span>
                    <span><i class="fas fa-eye mr-1"></i> {{ number_format($infografik->viewer ?? 0, 0, ',', '.') }} dilihat</span>
                </div>
            </div>
            <div class="public-infographic-detail-hero-art" aria-hidden="true">
                <span class="public-infographic-detail-hero-ring public-infographic-detail-hero-ring-one"></span>
                <span class="public-infographic-detail-hero-ring public-infographic-detail-hero-ring-two"></span>
                <span class="public-infographic-detail-hero-icon"><i class="fas fa-chart-pie"></i></span>
                <span class="public-infographic-detail-hero-label">PUBLIC<br>DATA</span>
            </div>
            @auth
                <a href="{{ route('infografik.ckan', $infografik->id) }}" class="public-infographic-detail-share" title="Kirim ke CKAN">
                    <i class="ik ik-send mr-1"></i> Kirim ke CKAN
                </a>
            @endauth
        </section>

        <section class="public-infographic-detail-layout">
            <article class="public-infographic-visual-panel">
                <div class="public-infographic-panel-heading">
                    <div>
                        <p class="public-section-kicker mb-1">Visual utama</p>
                        <h2>Galeri infografik</h2>
                    </div>
                    @if ($infografik->hasGallery && $infografik->hasGallery->count() > 0)
                        <span class="public-infographic-gallery-count"><i class="fas fa-images mr-1"></i> {{ $infografik->hasGallery->count() }} visual</span>
                    @else
                        <span class="public-infographic-gallery-count"><i class="fas fa-image mr-1"></i> 1 visual</span>
                    @endif
                </div>

                @if ($infografik->hasGallery && $infografik->hasGallery->count() > 0)
                    <div class="gallery-main-container">
                        <div class="owl-container">
                            <div class="owl-carousel gallery-main" id="galleryMain">
                                @foreach ($infografik->hasGallery as $index => $gallery)
                                    <div class="gallery-item">
                                        <img src="{{ asset('storage/gallery/' . $gallery->gambar) }}"
                                            alt="{{ $infografik->judul }} - visual {{ $index + 1 }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="gallery-thumbnails-wrapper">
                            <div class="owl-container">
                                <div class="owl-carousel gallery-thumbnails" id="galleryThumbnails">
                                    @foreach ($infografik->hasGallery as $index => $gallery)
                                        <div class="gallery-thumbnail-item" data-index="{{ $index }}">
                                            <img src="{{ asset('storage/gallery/' . $gallery->gambar) }}"
                                                alt="Pratinjau visual {{ $index + 1 }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="gallery-description">
                            <p id="mainGalleryDescription">{{ $infografik->hasGallery->first()->deskripsi ?? '' }}</p>
                            <small><i class="fas fa-database mr-1"></i> Sumber: Open Data Jabar, {{ date('Y') }}</small>
                        </div>
                    </div>
                @elseif ($infografik->thumbnail)
                    <div class="infografik-image">
                        <img src="{{ asset('storage/gallery/' . $infografik->thumbnail) }}"
                            alt="{{ $infografik->judul }}">
                    </div>
                @else
                    <div class="public-infographic-detail-empty-visual">
                        <i class="fas fa-image"></i>
                        <span>Visual belum tersedia</span>
                    </div>
                @endif
            </article>

            <article class="public-infographic-story-panel">
                <div class="public-infographic-panel-heading">
                    <div>
                        <p class="public-section-kicker mb-1">Ringkasan</p>
                        <h2>Tentang infografik</h2>
                    </div>
                    <span class="public-infographic-story-mark"><i class="fas fa-sparkles"></i></span>
                </div>

                @if ($infografik->isi_infografik)
                    <div class="content-infografik">
                        {!! $infografik->isi_infografik !!}
                    </div>
                @else
                    <div class="public-infographic-detail-empty-copy">
                        <i class="fas fa-align-left"></i>
                        <p>Tidak ada konten artikel tersedia.</p>
                    </div>
                @endif

                <div class="article-meta">
                    <div class="public-infographic-detail-meta-row">
                        <span><i class="fas fa-layer-group"></i> Topik</span>
                        <strong>{{ $kategoriName }}</strong>
                    </div>
                    <div class="public-infographic-detail-meta-row">
                        <span><i class="fas fa-user-edit"></i> Disusun oleh</span>
                        <strong>{{ $authorName }}</strong>
                    </div>
                </div>
            </article>
        </section>

        @if (isset($relatedInfografik) && $relatedInfografik->count() > 0)
            <section class="public-infographic-related-section" aria-labelledby="related-infografik-title">
                <div class="public-infographic-related-heading">
                    <div>
                        <p class="public-section-kicker mb-1">Lanjutkan eksplorasi</p>
                        <h2 id="related-infografik-title">Infografik terkait</h2>
                    </div>
                    <a href="{{ route('infografik.index') }}">Lihat semua <i class="fas fa-arrow-right ml-1"></i></a>
                </div>

                <div class="public-infographic-related-grid">
                    @foreach ($relatedInfografik as $related)
                        <a href="{{ route('infografik.detail', $related->slug) }}" class="public-infographic-related-card">
                            <div class="public-infographic-related-media">
                                @if ($related->thumbnail)
                                    <img src="{{ asset('storage/gallery/' . $related->thumbnail) }}"
                                        alt="{{ $related->judul }}" loading="lazy">
                                @else
                                    <span><i class="fas fa-image"></i></span>
                                @endif
                                <span class="public-infographic-related-arrow"><i class="fas fa-arrow-up-right"></i></span>
                            </div>
                            <div class="public-infographic-related-body">
                                <span>{{ $related->kategoriInfografik->nama ?? 'Umum' }}</span>
                                <h3>{{ Str::limit($related->judul, 60) }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@stop

@push('style')
    <style>
        .content-infografik {
            line-height: 1.8;
            font-size: 16px;
        }

        .content-infografik img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 20px 0;
        }

        .content-infografik p {
            margin-bottom: 1rem;
        }

        .infografik-section {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logo-placeholder {
            width: 50px;
            height: 50px;
        }

        .logo-box {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 10px;
            text-align: center;
            padding: 5px;
            line-height: 1.2;
        }

        .logo-box::before {
            content: "DISKOMINF JABAR";
        }

        .gallery-main-container {
            position: relative;
        }

        .gallery-main-container .owl-container {
            position: relative;
        }

        .gallery-main-container .owl-container .owl-carousel {
            position: relative;
        }

        .gallery-main {
            position: relative;
        }

        .gallery-main .owl-stage-outer {
            position: relative;
        }

        .gallery-main .owl-stage {
            position: relative;
        }

        .gallery-main .gallery-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .gallery-main .gallery-item img {
            border-radius: 8px;
        }

        .gallery-thumbnails-wrapper {
            margin-top: 15px;
        }

        .gallery-thumbnails .gallery-thumbnail-item {
            cursor: pointer;
            padding: 3px;
            border-radius: 6px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            opacity: 0.6;
            margin: 0 5px;
        }

        .gallery-thumbnails .gallery-thumbnail-item:hover {
            opacity: 1;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .gallery-thumbnails .gallery-thumbnail-item.active {
            opacity: 1;
            border-color: #28a745;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        .gallery-thumbnails .gallery-thumbnail-item img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            transition: transform 0.3s ease;
        }

        .gallery-thumbnails .gallery-thumbnail-item:hover img {
            transform: scale(1.05);
        }

        .gallery-description {
            padding: 0 10px;
        }

        .gallery-main-container .owl-container .owl-nav,
        .gallery-main-container #galleryMain .owl-nav,
        .gallery-main .owl-nav,
        .gallery-main-container .owl-theme .owl-nav {
            position: absolute !important;
            top: 50% !important;
            left: 0 !important;
            right: 0 !important;
            transform: translateY(-50%) !important;
            width: 100% !important;
            display: flex !important;
            justify-content: space-between !important;
            padding: 0 20px !important;
            pointer-events: none !important;
            z-index: 10 !important;
            margin: 0 !important;
            margin-top: 0 !important;
            height: 0 !important;
            bottom: auto !important;
        }

        .gallery-main-container .owl-container .owl-nav button,
        .gallery-main-container #galleryMain .owl-nav button,
        .gallery-main .owl-nav button,
        .gallery-main-container .owl-theme .owl-nav [class*=owl-] {
            background: rgba(255, 255, 255, 0.9) !important;
            border: none !important;
            width: 45px !important;
            height: 45px !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2) !important;
            transition: all 0.3s ease !important;
            pointer-events: all !important;
            color: #333 !important;
            font-size: 18px !important;
            margin: 0 !important;
            margin-top: 0 !important;
            position: absolute !important;
            top: auto !important;
            bottom: auto !important;
        }

        .gallery-main-container .owl-container .owl-nav button.owl-prev,
        .gallery-main-container #galleryMain .owl-nav button.owl-prev,
        .gallery-main .owl-nav button.owl-prev,
        .gallery-main-container .owl-theme .owl-nav .owl-prev {
            left: 20px !important;
            right: auto !important;
        }

        .gallery-main-container .owl-container .owl-nav button.owl-next,
        .gallery-main-container #galleryMain .owl-nav button.owl-next,
        .gallery-main .owl-nav button.owl-next,
        .gallery-main-container .owl-theme .owl-nav .owl-next {
            right: 20px !important;
            left: auto !important;
        }

        .gallery-main-container .owl-container .owl-nav button:hover,
        .gallery-main .owl-nav button:hover {
            background: #fff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
            transform: scale(1.1) !important;
        }

        .gallery-thumbnails .owl-nav {
            display: none;
        }

        .gallery-thumbnails .owl-dots {
            text-align: center;
            margin-top: 10px;
        }

        #galleryMain+.owl-nav,
        .gallery-main-container .owl-carousel+.owl-nav {
            position: absolute !important;
            top: 50% !important;
            left: 0 !important;
            right: 0 !important;
            transform: translateY(-50%) !important;
            width: 100% !important;
            display: flex !important;
            justify-content: space-between !important;
            padding: 0 20px !important;
            pointer-events: none !important;
            z-index: 10 !important;
            margin: 0 !important;
            margin-top: 0 !important;
            height: 0 !important;
            bottom: auto !important;
        }

        #galleryMain+.owl-nav button,
        .gallery-main-container .owl-carousel+.owl-nav button {
            background: rgba(255, 255, 255, 0.9) !important;
            border: none !important;
            width: 45px !important;
            height: 45px !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2) !important;
            transition: all 0.3s ease !important;
            pointer-events: all !important;
            color: #333 !important;
            font-size: 18px !important;
            margin: 0 !important;
            margin-top: 0 !important;
            position: absolute !important;
            top: auto !important;
            bottom: auto !important;
        }

        #galleryMain+.owl-nav button.owl-prev,
        .gallery-main-container .owl-carousel+.owl-nav button.owl-prev {
            left: 20px !important;
            right: auto !important;
        }

        #galleryMain+.owl-nav button.owl-next,
        .gallery-main-container .owl-carousel+.owl-nav button.owl-next {
            right: 20px !important;
            left: auto !important;
        }

        .article-section {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .article-title {
            color: #333;
            font-weight: 600;
        }

        .article-meta {
            font-size: 14px;
        }

        .row.justify-content-center .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .row.justify-content-center .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .row.justify-content-center .card-img-top {
            border-radius: 8px 8px 0 0;
        }

        .row.justify-content-center .card-body {
            padding: 15px;
        }

        .badge-sm {
            font-size: 11px;
            padding: 4px 8px;
        }

        @media (max-width: 768px) {
            .gallery-thumbnails .gallery-thumbnail-item img {
                height: 60px;
            }

            .gallery-main .owl-nav button {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('plugins/owl.carousel/dist/owl.carousel.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            const galleryDescriptions = @json($infografik->hasGallery->pluck('deskripsi')->toArray());
            const mainCarousel = $('#galleryMain');
            const thumbnailsCarousel = $('#galleryThumbnails');
            let isMainCarouselChanging = false;
            let isThumbnailCarouselChanging = false;

            if (mainCarousel.length === 0 || thumbnailsCarousel.length === 0) return;

            mainCarousel.owlCarousel({
                items: 1,
                loop: true,
                margin: 10,
                nav: true,
                dots: false,
                autoplay: false,
                navText: [
                    '<i class="fa fa-chevron-left"></i>',
                    '<i class="fa fa-chevron-right"></i>'
                ],
                onInitialized: function() {
                    const nav = mainCarousel.find('.owl-nav');
                    if (nav.length) {
                        nav.css({
                            'position': 'absolute',
                            'top': '50%',
                            'left': '0',
                            'right': '0',
                            'transform': 'translateY(-50%)',
                            'width': '100%',
                            'margin': '0',
                            'margin-top': '0',
                            'height': '0',
                            'z-index': '10'
                        });

                        const prevBtn = nav.find('.owl-prev');
                        const nextBtn = nav.find('.owl-next');
                        if (prevBtn.length) {
                            prevBtn.css({
                                'position': 'absolute',
                                'left': '20px',
                                'right': 'auto'
                            });
                        }
                        if (nextBtn.length) {
                            nextBtn.css({
                                'position': 'absolute',
                                'right': '20px',
                                'left': 'auto'
                            });
                        }
                    }
                }
            });

            thumbnailsCarousel.owlCarousel({
                items: 5,
                loop: false,
                margin: 10,
                nav: false,
                dots: true,
                responsive: {
                    0: {
                        items: 3
                    },
                    600: {
                        items: 4
                    },
                    1000: {
                        items: 5
                    }
                }
            });

            mainCarousel.on('changed.owl.carousel', function(event) {
                if (isThumbnailCarouselChanging) return;

                isMainCarouselChanging = true;
                const currentIndex = event.item.index;
                const itemCount = event.item.count || $('.gallery-item').length;
                let realIndex = currentIndex;

                if (itemCount > 0) {
                    if (realIndex >= itemCount) {
                        realIndex = realIndex % itemCount;
                    }
                    if (realIndex < 0) {
                        realIndex = itemCount + realIndex;
                    }
                }

                if (realIndex < 0) realIndex = 0;
                if (realIndex >= itemCount) realIndex = itemCount - 1;

                updateThumbnailActive(realIndex);
                updateDescription(realIndex);

                setTimeout(function() {
                    isMainCarouselChanging = false;
                }, 100);
            });

            function updateThumbnailActive(index) {
                $('.gallery-thumbnail-item').removeClass('active');
                const thumbnailItem = $('.gallery-thumbnail-item').eq(index);

                if (thumbnailItem.length > 0) {
                    thumbnailItem.addClass('active');

                    if (thumbnailsCarousel.data('owl.carousel')) {
                        const carousel = thumbnailsCarousel.data('owl.carousel');
                        const currentIndex = carousel.current();

                        if (index !== currentIndex && index >= 0) {
                            thumbnailsCarousel.trigger('to.owl.carousel', [index, 300]);
                        }
                    }
                }
            }

            function updateDescription(index) {
                if (galleryDescriptions && galleryDescriptions[index] !== undefined) {
                    $('#mainGalleryDescription').text(galleryDescriptions[index] || '');
                }
            }

            $(document).on('click', '.gallery-thumbnail-item', function() {
                if (isMainCarouselChanging) return;

                isThumbnailCarouselChanging = true;
                const index = $(this).data('index');

                if (index !== undefined && index >= 0) {
                    mainCarousel.trigger('to.owl.carousel', [index, 300]);
                }

                setTimeout(function() {
                    isThumbnailCarouselChanging = false;
                }, 300);
            });

            updateThumbnailActive(0);
            updateDescription(0);
        });
    </script>
@endpush
