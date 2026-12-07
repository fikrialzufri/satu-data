@extends('template.app')
@section('title', ucwords(str_replace([':', '_', '*'], ' ', $title)))
@section('content')

    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h3 class="card-title">Daftar {{ ucwords(str_replace([':', '_', '*'], ' ', $title)) }}
                        </h3>
                        {{ $data->appends(request()->input())->links() }}
                        <div class="">
                            @canany(['import-sub-element'])
                                <a href="{{ route('sub-element.import') }}?element_id={{ $Element_id }}&tahun={{ $year }}"
                                    class="btn btn-sm btn-warning float-right text-light mr-5">
                                    <i class="fa fa-file"></i> Import
                                </a>
                            @endcan

                            @canany(['download-sub-element'])
                                <a href="{{ route('sub-element.download') }}?element_id={{ $Element_id }}&tahun={{ $year }}"
                                    class="btn btn-sm btn-danger float-right text-light mr-5">
                                    <i class="fa fa-file"></i> Download
                                </a>
                            @endcan

                            @canany(['send-ckan-sub-element'])
                                <button class="btn btn-sm btn-success float-right text-light mr-5 btnSendCkan">
                                    <i class="ik ik-send"></i> Send CKAN
                                </button>
                            @endcan

                            @canany(['create-sub-element'])
                                <a href="{{ route('sub_element.create') }}?element_id={{ $Element_id }}"
                                    class="btn btn-sm btn-primary float-right text-light">
                                    <i class="fa fa-plus"></i> Tambah Data
                                </a>
                            @endcan
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <form action="" role="form" id="form" enctype="multipart/form-data">
                            <div class="row">
                                @foreach ($searches as $key => $item)
                                    @if ($item['input'] != 'hidden')
                                        <div class="col-lg-2">
                                            <label for="{{ $item['name'] }}">{{ ucfirst($item['alias']) }}</label>
                                            @include('template.formsearch')
                                        </div>
                                    @else
                                        @include('template.formsearch')
                                    @endif
                                @endforeach

                                <div class="col-lg-3">
                                    <label for="">Aksi</label>
                                    <div class="input-group">


                                        <button type="submit" class="btn btn-warning">
                                            <span class="fa fa-search"></span>
                                            Cari
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <br>
                        <table class="table table-bordered " id="example">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <td class="text-center" width="1%">
                                        Parent
                                    </td>
                                    @foreach ($configHeaders as $key => $header)
                                        @if (isset($header['alias']))
                                            <th class="text-center">{{ ucfirst($header['alias']) }}</th>
                                        @else
                                            <th class="text-center">{{ ucfirst($header['name']) }}</th>
                                        @endif
                                    @endforeach
                                    <td class="text-center" width="10%">
                                        {{ $subYear }}
                                    </td>
                                    @canany(['input-nilai-sub-element'])
                                        <td class="text-center" width="10%">
                                            {{ $year }}
                                        </td>
                                    @endcan
                                    @canany(['edit-legenda-sub-element'])
                                        <td class="text-center">
                                            Nilai & Legenda
                                        </td>
                                    @endcan
                                    <th class="text-center" width="5%">Aksi</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $index => $item)

                                    <tr id="element_{{ $item->id }}">
                                        <td class="text-center">
                                            {{ $index + 1 + ($data->CurrentPage() - 1) * $data->PerPage() }}
                                        </td>

                                        <td class="text-center">
                                            <input type="checkbox" class="js-danger parent" data-id="{{ $item->id }}"
                                                {{ $item->parent == 'Y' ? 'checked' : '' }}>
                                        </td>
                                        @foreach ($configHeaders as $key => $header)
                                            @if (isset($header['input']))
                                                @if ($header['input'] == 'rupiah')
                                                    <td class="text-center">Rp. {{ format_uang($item[$header['name']]) }}
                                                    </td>
                                                @elseif ($header['input'] == 'warna')
                                                    <td width="200">
                                                        <span
                                                            style='background-color:{{ $item[$header['name']] }}; color:white; width:100%; display:block;''
                                                            class="badge badge-pill mb-1">
                                                            {{ $item[$header['name']] }}</span>
                                                    </td class="text-center">
                                                @elseif ($header['input'] == 'date')
                                                    <td class="text-center">
                                                        @if ($item[$header['name']] != null || $item[$header['name']] != '')
                                                            {{ tanggal_indonesia($item[$header['name']]) }}
                                                        @endif
                                                    </td>
                                                @endif
                                            @elseif ($header['name'] === 'jenis_unit')
                                                <td class="text-center">

                                                    <div style='background-color:{{ $item->jenis_unit_warna }}; color:white; width:100%; '
                                                        class="badge badge-pill mb-1 d-flex justify-content-between">

                                                        <i class="fa fa-info"></i>
                                                        <span>

                                                            {{ $item[$header['name']] }}
                                                        </span>
                                                        <span></span>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="text-center">{{ $item[$header['name']] }}</td>
                                            @endif
                                        @endforeach
                                        <td>
                                            {{ format_uang($item->hasSubElementTahun($subYear)) }}
                                        </td>
                                        @canany(['input-nilai-sub-element'])
                                            <td>
                                                <div class="form-group ">

                                                    <input data-id="{{ $item->id }}" data-tahun="{{ $year }}"
                                                        type="text" class="form-control numberOnly nilai"
                                                        id="tahun_{{ $item->id }}"
                                                        style="color: {{ $item->hasLegendaWarna($year) ?? '' }}"
                                                        value="{{ format_uang($item->hasSubElementTahun($year)) }}">
                                                </div>
                                            </td>
                                        @endcanany

                                        @canany(['edit-legenda-sub-element'])
                                            <td>
                                                <div class="form-group ">
                                                    <select name="legenda" class="selected2 form-control cmblegenda"
                                                        id="legenda_{{ $item->id }}">
                                                        @foreach ($listLegenda as $legenda)
                                                            <option
                                                                @if ($item->hasSubElementLegend($year)) {{ $item->hasSubElementLegend($year) == $legenda->id ? 'selected' : 'bebel' }}
                                                                value="{{ $legenda->id }}"
                                                            @else
                                                            {{ $legenda->nama === 'Tetap' ? 'selected' : 'bebel' }}
                                                            value="{{ $legenda->id }}" @endif>
                                                                {{ $legenda->nama }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </td>
                                        @endcanany
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-sm detailSubElementmodal mb-10"
                                                data-toggle="tooltip" data-placement="top" title="Detail"
                                                data-nama="{{ $item->nama }}" data-keterangan="{{ $item->keterangan }}"
                                                data-satuan="{{ $item->satuan }}"
                                                data-metode="{{ $item->metode_perhitungan }}"
                                                data-meta="{{ $item->meta_data }}" data-sumber="{{ $item->sumber_data }}"
                                                data-lokasi="{{ json_encode($item->lokasi_data) }}"><i
                                                    class="fa fa-search"></i></button>
                                            @canany(['edit-sub-element', 'delete-sub-element'])
                                                @if (isset($button))
                                                    @foreach ($button as $key => $val)
                                                        @include('template.button')
                                                    @endforeach
                                                @endif
                                                @can('edit-sub-element')
                                                    <a href="{{ route($route . '.edit', $item->id) }}?unit_id={{ $item->unit_id }}"
                                                        class="btn btn-sm btn-warning mb-10" data-toggle="tooltip"
                                                        data-placement="top" title="Edit"><i class="ik ik-edit-2"></i></a>
                                                @endcan
                                                @can('delete-sub-element')
                                                    <form id="form-{{ $item->id }}"
                                                        action="{{ route($route . '.destroy', $item->id) }}" method="POST"
                                                        style="display: none;">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                    </form>

                                                    <button class="btn btn-danger btn-sm" data-toggle="tooltip"
                                                        data-placement="top" title="Hapus"
                                                        onclick=deleteconf("{{ $item->id }}")><i
                                                            class="fa fa-trash"></i></button>
                                                @endcan
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10">Data
                                            {{ ucwords(str_replace([':', '_', '-', '*'], ' ', $title)) }} tidak ada</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">
                        {{ $data->appends(request()->input())->links('template.pagination') }}
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <!-- /.row -->
            <!-- Main row -->
            <!-- /.row (main row) -->
        </div><!-- /.container-fluid -->

        <div class="modal fade" id="detailSubElementmodal" tabindex="-1" role="dialog"
            aria-labelledby="SubElementModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="SubElementModalLabel"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td>
                                        Satuan
                                    </td>
                                    <td>
                                        <span id="satuan"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Keterangan
                                    </td>
                                    <td>
                                        <span id="keterangan"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Sumber Data
                                    </td>
                                    <td>
                                        <span id="sumberData"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Metode Perhitungan
                                    </td>
                                    <td>
                                        <span id="metodePerhitungan"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Meta Data (PDF)
                                    </td>
                                    <td>
                                        <div id="metaData"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Lokasi Data
                                    </td>
                                    <td>
                                        <span id="lokasiData"></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>

        @endsection

        @push('style')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/DataTables/css/datatables.css') }}">
@endpush
@push('script')
    <!-- DataTables -->
    <script src="{{ asset('plugins/DataTables/datatables.js') }}"></script>
    <script script src="{{ asset('plugins/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('plugins/mohithg-switchery/dist/switchery.min.js') }}"></script>

    <script>
        $('.cmblegenda').select2({
            width: '100%'
        });

        $(document).on('keypress', '.numberOnly', function(event) {
            if (event.which < 46 ||
                event.which > 59) {
                event.preventDefault();
            } // prevent if not number/dot

            if (event.which == 46 &&
                $(this).val().indexOf('.') != -1) {
                event.preventDefault();
            } // prevent if already dot
        })

        $(".nilai").on('keyup', function(e) {
            var id = $(this).attr("data-id");
            var tahun = $(this).attr("data-tahun");
            var value = $(this).val();
            var legenda = $("#legenda_" + id).val();
            let val = formatRupiah(value, '');
            $(this).val(val);

            // ajakan ajax
            $.ajax({
                url: "{{ route('elemen.update.nilai') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    tahun: tahun,
                    value: value,
                    legenda_id: legenda
                },
                success: function(response) {

                }
            });
        });


        $(document).on('change', '.parent', function(e) {
            var id = $(this).attr("data-id");
            var parent = $(this).is(":checked");

            console.log(parent);
            // ajakan ajax
            $.ajax({
                url: "{{ route('elemen.update.nilai') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    parent: parent,
                },
                success: function(response) {
                    console.log(response);
                }
            });
        });


        $(".cmblegenda").on("select2:select", function(e) {

            var select_val = $(e.currentTarget).val();
            var parentId = $(this).closest('tr').attr('id');
            let id = parentId.replace(/element_/g, "");
            let tahun = $("#tahun_" + id).attr("data-tahun");
            let value = $("#tahun_" + id).val();
            let legenda = select_val;
            // ajakan ajax
            $.ajax({
                url: "{{ route('elemen.update.nilai') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    tahun: tahun,
                    value: value,
                    legenda_id: legenda
                },
                success: function(response) {

                }
            });
        });

        $('.detailSubElementmodal').on('click', function() {
            $('#detailSubElementmodal').modal('show');
            let nama = $(this).data('nama');
            let satuan = $(this).data('satuan');
            let keterangan = $(this).data('keterangan');
            let metodePerhitungan = $(this).data('metode');
            let metaData = $(this).data('meta');
            let sumberData = $(this).data('sumber');
            let lokasiDataRaw = $(this).attr('data-lokasi');
            let lokasiData = null;

            // Parse JSON lokasi data
            if (lokasiDataRaw) {
                try {
                    lokasiData = JSON.parse(lokasiDataRaw);
                } catch (e) {
                    lokasiData = null;
                }
            }

            SubElementModalLabel.innerHTML = nama;
            $('#satuan').html(satuan);
            $('#keterangan').html(keterangan);
            $('#metodePerhitungan').html(metodePerhitungan);
            
            // Handle metaData - check if it's a PDF file path
            let metaHtml = '';
            if (metaData && metaData.endsWith('.pdf')) {
                const pdfUrl = '{{ asset("storage/") }}' + '/' + metaData;
                metaHtml = '<embed src="' + pdfUrl + '" type="application/pdf" width="100%" height="400px" />' +
                    '<br><a href="' + pdfUrl + '" target="_blank" class="btn btn-sm btn-primary mt-2"><i class="fas fa-external-link-alt"></i> Buka di Tab Baru</a>';
            } else {
                metaHtml = metaData || '-';
            }
            $('#metaData').html(metaHtml);
            
            $('#sumberData').html(sumberData);

            // Format lokasi data
            let lokasiHtml = '';
            if (lokasiData && Array.isArray(lokasiData) && lokasiData.length > 0) {
                lokasiHtml = '<ol style="margin-bottom: 0; padding-left: 20px;">';
                lokasiData.forEach(function(item) {
                    if (item.field && item.value) {
                        lokasiHtml += '<li><strong>' + item.field + ', </strong><br> Lokasi :' + item
                            .value +
                            '</li>';
                    }
                });
                lokasiHtml += '</ol>';
            } else {
                lokasiHtml = '-';
            }
            $('#lokasiData').html(lokasiHtml);

        });

        // Send CKAN sequential per sub-element - Bootstrap modal for year picker, SweetAlert for progress
        $('.btnSendCkan').on('click', function(e) {
            e.preventDefault();
            const elementId = '{{ $Element_id }}';
            const elementName = '{{ $title }}';
            const unitName = '{{ $unit->nama ?? "Unit" }}';

            // Create and show Bootstrap modal for year picker
            const yearModalHtml = `
                <div class="modal fade" id="ckanYearModal" tabindex="-1" role="dialog" aria-labelledby="ckanYearModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ckanYearModalLabel">Pilih Range Tahun</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="se_awal_tahun">Tahun Awal</label>
                                    <input type="number" id="se_awal_tahun" class="form-control" value="{{ $subYear }}" min="2000" max="2100">
                                </div>
                                <div class="form-group">
                                    <label for="se_akhir_tahun">Tahun Akhir</label>
                                    <input type="number" id="se_akhir_tahun" class="form-control" value="{{ $year }}" min="2000" max="2100">
                                </div>
                                <div id="se_year_error" class="text-danger small mt-2"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-success" id="se_confirm_btn">Lanjutkan</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove any existing modal
            $('#ckanYearModal').remove();
            $('body').append(yearModalHtml);
            $('#ckanYearModal').modal('show');
            $('#se_awal_tahun').focus();

            // Handle confirm click
            $('#se_confirm_btn').off('click').on('click', function() {
                const awal = parseInt($('#se_awal_tahun').val());
                const akhir = parseInt($('#se_akhir_tahun').val());
                
                if (!awal || !akhir) {
                    $('#se_year_error').text('Tahun awal dan akhir wajib diisi');
                    return;
                }
                if (awal > akhir) {
                    $('#se_year_error').text('Tahun awal tidak boleh lebih besar dari tahun akhir');
                    return;
                }
                
                // Close Bootstrap modal
                $('#ckanYearModal').modal('hide');
                
                // Start SweetAlert progress bar after modal hides
                $('#ckanYearModal').on('hidden.bs.modal', function() {
                    $(this).off('hidden.bs.modal'); // Clean up
                    runSequential(elementId, awal, akhir, elementName, unitName);
                });
            });

            async function runSequential(elementId, awalTahun, akhirTahun, elementName, unitName) {
                try {
                    // Create SweetAlert progress bar modal
                    Swal.fire({
                        title: 'Mengirim Sub-Element ke CKAN...',
                        html: `
                            <div>Element: <strong>${elementName}</strong></div>
                            <div class="text-muted small">Unit: ${unitName} | Tahun: ${awalTahun} - ${akhirTahun}</div>
                            <div class="mt-3">
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%" id="ckan-se-progress-bar">0%</div>
                                </div>
                                <div class="mt-2" id="ckan-se-progress-text">Mengambil daftar sub-element...</div>
                                <div class="mt-2 small text-muted" id="ckan-se-current-subelement"></div>
                            </div>
                            <div class="mt-3" id="ckan-se-results" style="display:none;"></div>
                        `,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        showCancelButton: true,
                        cancelButtonText: 'Batal',
                        cancelButtonColor: '#dc3545',
                        onOpen: () => {
                            // Focus cancel button
                            const cancelBtn = Swal.getPopup().querySelector('.swal2-cancel');
                            if (cancelBtn) cancelBtn.focus();
                        }
                    });

                    // Step 1: Get sub-elements list
                    $('#ckan-se-progress-text').text('Mengambil daftar sub-element...');
                    const initUrl = `/sendsubelmentckan/init/${elementId}`;
                    const initResponse = await fetch(initUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            awal_tahun: awalTahun,
                            akhir_tahun: akhirTahun
                        })
                    });

                    const initData = await initResponse.json();

                    if (!initData.success) {
                        throw new Error(initData.message || 'Gagal memulai sinkronisasi sub-element');
                    }

                    const subElements = initData.subElements;
                    const total = subElements.length;
                    let successCount = 0;
                    let failCount = 0;
                    let resultsHtml = '<div class="list-group mt-2">';

                    // Step 2: Process each sub-element sequentially
                    for (let i = 0; i < total; i++) {
                        const subElement = subElements[i];
                        const progress = Math.round(((i + 1) / total) * 100);

                        // Update UI
                        $('#ckan-se-progress-bar').css('width', progress + '%').text(progress + '%');
                        $('#ckan-se-progress-text').text(`Memproses ${i + 1} dari ${total} sub-element...`);
                        $('#ckan-se-current-subelement').text(`Sub-Element: ${subElement.nama} (${subElement.kode})`);

                        // Call API for this sub-element
                        const subElementUrl = `/sendsubelmentckan/subelement/${elementId}`;
                        const subElementResponse = await fetch(subElementUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                sub_element_id: subElement.id,
                                awal_tahun: awalTahun,
                                akhir_tahun: akhirTahun
                            })
                        });

                        const subElementData = await subElementResponse.json();

                        // Build result item
                        const statusClass = subElementData.success ? 'list-group-item-success' : 'list-group-item-danger';
                        const statusIcon = subElementData.success ? '✓' : '✗';
                        resultsHtml += `
                            <div class="list-group-item ${statusClass} small">
                                <strong>${statusIcon} ${subElementData.sub_element}</strong><br>
                                <small class="text-muted">${subElementData.message}</small>
                            </div>
                        `;

                        if (subElementData.success) {
                            successCount++;
                        } else {
                            failCount++;
                        }

                        // Show results panel
                        $('#ckan-se-results').html(resultsHtml + '</div>').show();

                        // Small delay to show progress visually
                        await new Promise(r => setTimeout(r, 300));
                    }

                    // Final summary
                    $('#ckan-se-progress-text').text('Selesai!');
                    $('#ckan-se-current-subelement').text(`Berhasil: ${successCount}, Gagal: ${failCount} dari ${total}`);

                    // Change progress bar color based on result
                    const $progressBar = $('#ckan-se-progress-bar');
                    if (failCount === 0) {
                        $progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
                    } else if (successCount === 0) {
                        $progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
                    } else {
                        $progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
                    }

                    // Show confirm button to close
                    const swalPopup = Swal.getPopup();
                    if (swalPopup) {
                        swalPopup.querySelector('.swal2-cancel').textContent = 'Tutup';
                        swalPopup.querySelector('.swal2-cancel').style.display = 'inline-block';
                    }

                    // Auto reload page after 2 seconds if all success
                    if (failCount === 0) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }

                } catch (error) {
                    console.error('[CKAN SubElement] Error:', error);
                    console.error('[CKAN SubElement] Error stack:', error.stack);
                    $('#ckan-se-progress-bar').removeClass('bg-success bg-warning').addClass('bg-danger');
                    $('#ckan-se-progress-text').text('Error: ' + error.message);
                    const swalPopup = Swal.getPopup();
                    if (swalPopup) {
                        swalPopup.querySelector('.swal2-cancel').textContent = 'Tutup';
                    }
                }
            }
        });
    </script>
    <script type="text/javascript" src="{{ asset('dist/js/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('dist/js/bootstrap-datepicker.js') }}"></script>


    <script type="text/javascript">
            $(document).ready(function() {

                $("#awal_tahun").datepicker({
                    format: " yyyy", // Notice the Extra space at the beginning
                    viewMode: "years",
                    minViewMode: "years"
                });
                $("#akhir_tahun").datepicker({
                    format: " yyyy", // Notice the Extra space at the beginning
                    viewMode: "years",
                    minViewMode: "years"
                });

                // clear textSendCkanEror after awal_tahun change
                $('#awal_tahun').on('change', function(e) {
                    $('#textSendCkanEror').html('');
                });
                $('#akhir_tahun').on('change', function(e) {
                    $('#textSendCkanEror').html('');
                });

                // btnSendDataCkan click
                $('#btnSendDataCkan').on('click', function(e) {
                    e.preventDefault();
                    var awal_tahun = $('#awal_tahun').val();
                    var akhir_tahun = $('#akhir_tahun').val();

                    // jika awal kosong
                    if (awal_tahun == '') {
                        // textSendCkanEror
                        $('#textSendCkanEror').html('Tahun awal tidak boleh kosong');
                        return false;
                    }

                    // jika akhir kosong
                    if (akhir_tahun == '') {
                        // textSendCkanEror
                        $('#textSendCkanEror').html('Tahun akhir tidak boleh kosong');
                        return false;
                    }

                    if (awal_tahun > akhir_tahun) {
                        // textSendCkanEror
                        $('#textSendCkanEror').html('Tahun awal tidak boleh lebih besar dari tahun akhir');
                        return false;
                    }
                    // submit form instead of GET redirect
                    var form = $('<form>', {
                        method: 'POST',
                        action: '{{ route("sub-element.ckan", $Element_id) }}?awal_tahun=' + awal_tahun + '&akhir_tahun=' + akhir_tahun
                    });
                    form.append($('<input>', { name: '_token', value: '{{ csrf_token() }}', type: 'hidden' }));
                    $('body').append(form);
                    form.submit();
                });
            })
        </script>
@endpush
