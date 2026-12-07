@extends('template.app')

@section('title', $title)

@section('content')
    @php
        $heroColor = $heroUnit && $heroUnit->jenis_unit_warna
            ? $heroUnit->jenis_unit_warna
            : '#0f766e';
        $heroLogo = $heroUnit && $heroUnit->logo
            ? asset('storage/unit/thumbnail/' . $heroUnit->logo)
            : null;
        $rangeLabel = $subtahun . '–' . $tahun;
        $tableColumnCount = count($listtahun) + 7;
    @endphp

    <main class="public-page element-detail-page container-fluid">
        <section class="element-detail-hero public-context-hero mb-4" style="--hero-color: {{ $heroColor }};">
            <div class="public-context-hero-background" aria-hidden="true">
                <img src="{{ asset('img/bag.jpg') }}" alt="">
            </div>
            <div class="element-detail-hero-content">
                <div class="public-eyebrow public-context-hero-brand">
                    <span class="public-context-hero-mark">
                        @if ($heroLogo)
                            <img src="{{ $heroLogo }}" alt="Logo {{ $heroUnit->nama_singkat ?: $heroUnit->nama }}">
                        @else
                            <i class="fas fa-database" aria-hidden="true"></i>
                        @endif
                    </span>
                    <span>Detail element data</span>
                </div>
                <h1>{{ $title ?: 'Element data' }}</h1>
                <p>Rangkaian indikator sektoral yang disediakan oleh unit kerja untuk mendukung keterbukaan data Mahakam Ulu.</p>
                <div class="element-detail-meta">
                    <span><i class="fas fa-building mr-2"></i>{{ $nama_unit ?: 'Unit belum ditentukan' }}</span>
                    <span><i class="fas fa-layer-group mr-2"></i>{{ $totaldata }} indikator</span>
                    <span><i class="fas fa-calendar-alt mr-2"></i>{{ $rangeLabel }}</span>
                    @if ($metadata_pdf)
                        <a href="{{ route('element.metadata', $element_id) }}" target="_blank" rel="noopener"
                            class="btn btn-sm btn-light ml-2 element-metadata-hero-btn" title="Preview Metadata PDF">
                            <i class="fas fa-file-pdf mr-1"></i> Preview Metadata
                        </a>
                    @endif
                </div>
            </div>
            <div class="element-detail-hero-icon"><i class="fas fa-chart-area"></i></div>
        </section>

        <section class="element-api-card mb-4">
            <div class="element-api-heading">
                <span class="element-api-icon"><i class="fas fa-code"></i></span>
                <div>
                    <span class="public-section-kicker">Akses data</span>
                    <h2>Gunakan data melalui API</h2>
                    <p>Endpoint ini dapat digunakan untuk integrasi aplikasi dan analisis lanjutan.</p>
                </div>
            </div>
            <div class="element-api-action">
                <code id="urlapi">{{ $url }}</code>
                <button class="btn element-copy-button" id="buttonCopy" data-toggle="tooltip" type="button"
                    title="Salin URL API"><i class="fas fa-copy mr-1"></i> Salin URL</button>
            </div>
        </section>

        <section class="element-table-card mb-4">
            <div class="element-table-heading">
                <div>
                    <span class="public-section-kicker">Kumpulan indikator</span>
                    <h2>Data element</h2>
                    <p>{{ $totaldata }} indikator tersedia untuk periode yang dipilih.</p>
                </div>
            </div>

            <div class="element-table-wrap">
                <table class="element-data-table" id="example">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center element-col-number">No</th>
                            <th rowspan="2" class="element-col-code">Kode</th>
                            <th rowspan="2" class="element-col-name">Element data</th>
                            <th rowspan="2">Satuan</th>
                            <th colspan="{{ count($listtahun) }}" class="text-center element-year-title">Realisasi pencapaian</th>
                            <th rowspan="2">Urusan</th>
                            <th rowspan="2">Jenis</th>
                            <th rowspan="2" class="text-center">Meta data</th>
                            <th rowspan="2" class="text-center element-col-action">Grafik</th>
                        </tr>
                        <tr class="element-year-row">
                            @foreach ($listtahun as $item)
                                <th class="text-center">{{ $item }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $item)
                            <tr>
                                <td class="text-center element-row-number">{{ $index + 1 }}</td>
                                <td><span class="element-code">{{ $item->kode }}</span></td>
                                <td>
                                    <strong class="element-name">{{ ucfirst($item->nama) }}</strong>
                                    @if ($item->keterangan)
                                        <small class="element-row-description">{{ Str::limit($item->keterangan, 80) }}</small>
                                    @endif
                                </td>
                                <td><span class="element-unit">{{ $item->satuan ?: '-' }}</span></td>
                                @foreach ($listtahun as $li)
                                    @php
                                        $legendColor = $item->hasLegendaWarna($li) ?: '#0f766e';
                                    @endphp
                                    <td class="text-center">
                                        <span class="element-value-chip" style="--chip-color: {{ $legendColor }}">
                                            {{ format_uang($item->hasSubElementTahun($li)) }}
                                        </span>
                                    </td>
                                @endforeach
                                <td><span class="element-tag">{{ $item->group ?: '-' }}</span></td>
                                <td><span class="element-tag element-tag-muted">{{ $item->jenis ?: '-' }}</span></td>
                                <td class="text-center">
                                    @if ($item->meta_data)
                                        <a href="{{ asset('storage/' . $item->meta_data) }}" target="_blank" rel="noopener"
                                            class="btn btn-sm btn-light element-sub-meta-btn" data-toggle="tooltip"
                                            title="Preview Meta Data PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="element-chart-button chartjenis" data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama }}" data-toggle="tooltip" data-placement="top"
                                        title="Lihat grafik {{ $item->nama }}">
                                        <i class="ik ik-bar-chart-2"></i><span>Grafik</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $tableColumnCount + 1 }}">
                                    <div class="element-empty-row">
                                        <i class="fas fa-inbox"></i>
                                        <strong>Belum ada data element</strong>
                                        <span>Belum ada indikator pada element ini untuk ditampilkan.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="element-info-grid mb-4">
            <article class="element-info-card">
                <span class="element-info-label"><i class="fas fa-user-tie mr-2"></i>Unit pengentri</span>
                <h3>{{ $nama_unit ?: 'Belum ditentukan' }}</h3>
            </article>
            <article class="element-info-card">
                <span class="element-info-label"><i class="fas fa-align-left mr-2"></i>Keterangan element</span>
                <p>{{ $keterangan ?: 'Belum ada keterangan untuk element ini.' }}</p>
            </article>
            <article class="element-info-card">
                <span class="element-info-label"><i class="fas fa-file-alt mr-2"></i>Dokumentasi element</span>
                <p>{{ $dokumentasi ?: 'Belum ada dokumentasi untuk element ini.' }}</p>
            </article>
            <!-- <article class="element-info-card element-metadata-card">
                <span class="element-info-label"><i class="fas fa-file-pdf mr-2"></i>Metadata element</span>
                @if ($metadata_pdf)
                    <p>Dokumen metadata tersedia dalam format PDF.</p>
                    <div class="mt-2">
                        <embed src="{{ asset('storage/' . $metadata_pdf) }}" type="application/pdf" width="100%" height="400px" />
                        <br>
                        <a href="{{ route('element.metadata', $element_id) }}" target="_blank" rel="noopener"
                            class="element-primary-button element-metadata-button mt-2">
                            <i class="fas fa-external-link-alt mr-1"></i> Buka metadata PDF di Tab Baru
                        </a>
                    </div>
                @else
                    <p>Dokumen metadata belum tersedia.</p>
                @endif
            </article> -->
        </section>

        <section class="element-legend-card mb-4">
            <div class="element-section-heading">
                <div>
                    <span class="public-section-kicker">Panduan membaca data</span>
                    <h2>Legenda nilai</h2>
                </div>
                <span class="element-section-icon"><i class="fas fa-palette"></i></span>
            </div>
            <div class="element-legend-grid">
                @forelse ($listLegenda as $legenda)
                    <div class="element-legend-item">
                        <span class="element-legend-dot" style="background-color: {{ $legenda->warna }}"></span>
                        <div>
                            <strong>{{ $legenda->nama }}</strong>
                            <p>{{ $legenda->keterangan ?: 'Keterangan belum tersedia.' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="element-muted-text mb-0">Belum ada legenda nilai.</p>
                @endforelse
            </div>
            <p class="element-legend-note"><i class="fas fa-info-circle mr-1"></i> Warna pada nilai tabel mengikuti legenda yang tersedia.</p>
        </section>
    </main>

    <div class="modal fade" id="chartmodal" tabindex="-1" role="dialog" aria-labelledby="chartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content element-chart-modal">
                <div class="modal-header element-chart-modal-header">
                    <div>
                        <span class="public-section-kicker">Visualisasi indikator</span>
                        <h5 id="chartModalLabel" class="mb-0"></h5>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="element-chart-modal-layout">
                        <div class="element-chart-panel">
                            <div class="element-chart-panel-heading">
                                <div>
                                    <h3 id="titleElement"></h3>
                                    <p>Periode {{ $rangeLabel }} · Sumber: SISMUT Mahakam Ulu</p>
                                </div>
                                <span class="element-section-icon"><i class="fas fa-chart-line"></i></span>
                            </div>
                            <div id="bar_chart" class="element-detail-chart"></div>
                        </div>
                        <aside class="element-chart-aside">
                            <span class="element-info-label"><i class="fas fa-list-ol mr-2"></i>Nilai per tahun</span>
                            <p class="element-chart-aside-title" id="nilaiTitleElement"></p>
                            <div class="element-year-list">
                                <table class="table mb-0">
                                    <tbody id="listTahun"></tbody>
                                </table>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css">
@endpush

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
    <script src="{{ asset('plugins/amcharts/amcharts.js') }}"></script>
    <script src="{{ asset('plugins/amcharts/serial.js') }}"></script>
    <script src="{{ asset('plugins/amcharts/themes/light.js') }}"></script>
    <script>
        $(function() {
            let detailChart = null;

            $('.chartjenis').on('click', function() {
                const title = $(this).data('nama');
                const id = $(this).data('id');
                const subtahun = $('#subtahun').val();
                const tahun = $('#tahun').val();

                $('#chartModalLabel').text('Grafik ' + title);
                $('#titleElement').text(title);
                $('#nilaiTitleElement').text(title);
                $('#listTahun').html('<tr><td class="text-muted">Memuat data...</td></tr>');

                $.ajax({
                    url: "{{ route('kelompokelement') }}",
                    type: 'GET',
                    data: { id: id, tahun: tahun, subtahun: subtahun },
                    success: function(res) {
                        const listnilai = res.data.nilai || [];
                        let html = '';

                        listnilai.forEach(function(element) {
                            html += '<tr><td><span>Tahun ' + element.tahun + '</span>' +
                                '<strong>' + element.nilai + ' ' + (element.satuan || '') + '</strong></td></tr>';
                        });

                        $('#listTahun').html(html || '<tr><td class="text-muted">Belum ada nilai.</td></tr>');
                        $('#chartmodal').modal('show');

                        $('#chartmodal').off('shown.bs.modal.elementChart').on('shown.bs.modal.elementChart', function() {
                            if (detailChart && detailChart.clear) {
                                detailChart.clear();
                            }

                            detailChart = AmCharts.makeChart('bar_chart', {
                                type: 'serial',
                                dataProvider: listnilai,
                                categoryField: 'country',
                                startDuration: .6,
                                fontFamily: 'Nunito Sans',
                                graphs: [{
                                    valueField: 'visits',
                                    type: 'column',
                                    fillAlphas: .88,
                                    lineAlpha: 0,
                                    fillColors: '#0f766e',
                                    balloonText: '<b>[[category]]</b><br>Nilai: <b>[[value]]</b>'
                                }],
                                categoryAxis: {
                                    gridAlpha: 0,
                                    axisAlpha: 0,
                                    tickLength: 0,
                                    color: '#536b65'
                                },
                                valueAxes: [{
                                    minimum: 0,
                                    gridAlpha: .08,
                                    axisAlpha: 0,
                                    color: '#8a9d97'
                                }],
                                chartCursor: { cursorAlpha: 0, zoomable: false },
                                marginTop: 18,
                                marginRight: 15,
                                marginLeft: 8,
                                marginBottom: 28
                            });
                        });
                    },
                    error: function() {
                        $('#listTahun').html('<tr><td class="text-danger">Data grafik gagal dimuat.</td></tr>');
                    }
                });
            });

            $('#buttonCopy').on('click', function() {
                const button = $(this);
                const copyText = $('#urlapi').text();
                const copied = function() {
                    button.html('<i class="fas fa-check mr-1"></i> Tersalin');
                    setTimeout(function() {
                        button.html('<i class="fas fa-copy mr-1"></i> Salin URL');
                    }, 1800);
                };

                if (navigator.clipboard) {
                    navigator.clipboard.writeText(copyText).then(copied);
                } else {
                    const temporaryInput = $('<input>');
                    $('body').append(temporaryInput);
                    temporaryInput.val(copyText).select();
                    document.execCommand('copy');
                    temporaryInput.remove();
                    copied();
                }
            });

            $('#tahun, #subtahun').datepicker({
                format: 'yyyy',
                viewMode: 'years',
                minViewMode: 'years',
                autoclose: true
            });
        });
    </script>
@endpush
