@extends('template.app')
@section('title', ucwords(str_replace([':', '_', '-', '*'], ' ', $title)))
@section('content')

    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h3 class="card-title">Daftar {{ ucwords(str_replace([':', '_', '-', '*'], ' ', $title)) }}
                        </h3>
                        {{ $data->appends(request()->input())->links() }}
                        <div class="">
                            @if ($tambah == 'true')
                                @canany(['edit-' . $route, 'delete-' . $route])
                                    <a href="{{ route($route . '.create') }}"
                                        class="btn btn-sm btn-primary float-right text-light">
                                        <i class="fa fa-plus"></i> Tambah Data
                                    </a>
                                @endcan
                            @endif
                            @if ($upload == 'true')
                                <a href="{{ route($route . '.upload') }}"
                                    class="btn btn-sm btn-warning float-right text-light mr-5">
                                    <i class="fa fa-file"></i> Upload
                                </a>
                            @endif
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <form action="" role="form" id="form" enctype="multipart/form-data">
                            <div class="row">
                                @foreach ($searches as $key => $item)
                                    <div class="col-lg-2">

                                        <label for="{{ $item['name'] }}">{{ ucfirst($item['alias']) }}</label>
                                        @include('template.formsearch')
                                    </div>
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
                                    @foreach ($configHeaders as $key => $header)
                                        @if (isset($header['alias']))
                                            <th class="text-center">
                                                <a href="{{ request()->url() }}?{{ http_build_query(array_merge(request()->except(['sort', 'desc']), ['sort' => $header['name'], 'desc' => request()->get('sort') == $header['name'] && request()->get('desc') != 'desc' ? 'desc' : 'asc'])) }}" class="sort-link">
                                                    {{ ucfirst($header['alias']) }}
                                                    @if (request()->get('sort') == $header['name'])
                                                        <i class="fas fa-sort-{{ request()->get('desc') == 'desc' ? 'down' : 'up' }} ml-1"></i>
                                                    @else
                                                        <i class="fas fa-sort ml-1 text-muted"></i>
                                                    @endif
                                                </a>
                                            </th>
                                        @else
                                            <th class="text-center">{{ ucfirst($header['name']) }}</th>
                                        @endif
                                    @endforeach
                                    <th class="text-center">Element</th>
                                    @canany(['edit-' . $route, 'delete-' . $route])
                                        <th class="text-center">Aksi</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $index => $item)

                                    <tr>
                                        <td class="text-center">
                                            {{ $index + 1 + ($data->CurrentPage() - 1) * $data->PerPage() }}</td>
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
                                            @elseif ($header['name'] === 'nama_singkat')
                                                <td class="text-left">
                                                    <b>{{ $item->nama_singkat }}</b>
                                                    <br>
                                                    {{ $item->nama }}
                                                </td>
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
                                            <a href="{{ route('element.index') }}?unit_id={{ $item->id }}">

                                                <div style='background-color:#19b159; color:white; width:100%; '
                                                    class="badge badge-pill mb-1 d-flex justify-content-between">

                                                    <i class="fa fa-plus"></i>
                                                    <span>

                                                        {{ $item->total_element }} Element Data
                                                    </span>
                                                    <span></span>
                                                </div>
                                            </a>
                                        </td>
                                        @canany(['edit-' . $route, 'delete-' . $route, 'create-' . $route])
                                            <td class="text-center">
                                                @if (isset($button))
                                                    @foreach ($button as $key => $val)
                                                        @include('template.button')
                                                    @endforeach
                                                @endif
                                                @can('edit-' . $route)
                                                    <a href="{{ route($route . '.edit', $item->id) }}"
                                                        class="btn btn-sm btn-warning text-light" data-toggle="tooltip"
                                                        data-placement="top" title="Edit">
                                                        <i class="ik ik-edit-2"></i></a>
                                                @endcan
                                                @can('delete-' . $route)
                                                    <form id="form-{{ $item->id }}"
                                                        action="{{ route($route . '.destroy', $item->id) }}" method="POST"
                                                        style="display: none;">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                    </form>

                                                    <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top"
                                                        title="Hapus" onclick=deleteconf("{{ $item->id }}")>
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endcan
                                                @can('create-' . $route)
                                                                                                    @php
                                                                                                        // get page
                                                                                                        $page = request()->get('page');
                                                                                                    @endphp
                                                                                                    <form action="{{ route($route . '.ckan', $item->id) }}?page={{ $page }}" method="POST" style="display:inline;" class="send-ckan-form">
                                                                                                        {{ csrf_field() }}
                                                                                                        <button type="submit" class="btn btn-sm btn-success text-light send-ckan-btn" data-toggle="tooltip"
                                                                                                            data-placement="top" title="Send CKAN" data-unit-name="{{ $item->nama }}">
                                                                                                            <i class="ik ik-send"></i>
                                                                                                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                                                                                        </button>
                                                                                                    </form>
                                                                                                @endcan
                                            </td>
                                        @endcan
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
    </div>
@endsection

@push('style')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/DataTables/css/datatables.css') }}">
@endpush
@push('script')
    <!-- DataTables -->
    <script src="{{ asset('plugins/DataTables/datatables.js') }}"></script>
    <script>
        // Send CKAN Sequential AJAX with Progress Bar
        $(document).on('click', '.send-ckan-btn', function(e) {
            e.preventDefault();
            console.log('[CKAN] Button clicked');
            const $btn = $(this);
            const $form = $btn.closest('.send-ckan-form');
            const actionUrl = $form.attr('action');
            console.log('[CKAN] Form action:', actionUrl);
            const unitId = actionUrl.split('/').pop().split('?')[0];
            const unitName = $btn.data('unit-name');
            const page = new URLSearchParams(actionUrl.split('?')[1]).get('page') || 1;
            console.log('[CKAN] Unit ID:', unitId, 'Page:', page);

            // Disable button, show spinner
            $btn.prop('disabled', true);
            $btn.find('.ik-send').addClass('d-none');
            $btn.find('.spinner-border').removeClass('d-none');

            console.log('[CKAN] About to call Swal.fire, Swal defined:', typeof Swal !== 'undefined');
            // Show SweetAlert with progress bar
            Swal.fire({
                title: 'Mengirim ke CKAN...',
                html: `
                    <div>Unit: <strong>${unitName}</strong></div>
                    <div class="mt-3">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%" id="ckan-progress-bar">0%</div>
                        </div>
                        <div class="mt-2" id="ckan-progress-text">Menyiapkan...</div>
                        <div class="mt-2 small text-muted" id="ckan-current-element"></div>
                    </div>
                    <div class="mt-3" id="ckan-results" style="display:none;"></div>
                `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Batal',
                cancelButtonColor: '#dc3545',
                onOpen: () => {
                    // Start sequential processing
                    processCkanSequential(unitId, unitName, page);
                },
                onClose: () => {
                    $btn.prop('disabled', false);
                    $btn.find('.ik-send').removeClass('d-none');
                    $btn.find('.spinner-border').addClass('d-none');
                }
            });
            console.log('[CKAN] Swal.fire completed');
        });

        async function processCkanSequential(unitId, unitName, page) {
            try {
                console.log('[CKAN] Starting sequential process for unit:', unitId);
                // Step 1: Get elements list
                $('#ckan-progress-text').text('Mengambil daftar element...');
                const initUrl = `/sendckan/${unitId}?page=${page}`;
                console.log('[CKAN] Fetching init:', initUrl);
                const initResponse = await fetch(initUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                const initData = await initResponse.json();
                console.log('[CKAN] Init response:', initData);
                if (!initData.success) {
                    throw new Error(initData.message || 'Gagal memulai sinkronisasi');
                }

                const elements = initData.elements;
                const total = elements.length;
                let successCount = 0;
                let failCount = 0;
                let resultsHtml = '<div class="list-group mt-2">';

                // Step 2: Process each element sequentially
                for (let i = 0; i < total; i++) {
                    const element = elements[i];
                    const progress = Math.round(((i + 1) / total) * 100);

                    // Update UI
                    $('#ckan-progress-bar').css('width', progress + '%').text(progress + '%');
                    $('#ckan-progress-text').text(`Memproses ${i + 1} dari ${total} element...`);
                    $('#ckan-current-element').text(`Element: ${element.nama} (${element.group})`);

                    // Call API for this element
                    const elementUrl = `/sendckan/element/${unitId}`;
                    console.log('[CKAN] Processing element:', element.nama, 'URL:', elementUrl);
                    const elementResponse = await fetch(elementUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            element_id: element.id,
                            awal_tahun: initData.awal_tahun,
                            akhir_tahun: initData.akhir_tahun
                        })
                    });

                    const elementData = await elementResponse.json();
                    console.log('[CKAN] Element response:', elementData);

                    // Build result item
                    const statusClass = elementData.success ? 'list-group-item-success' : 'list-group-item-danger';
                    const statusIcon = elementData.success ? '✓' : '✗';
                    resultsHtml += `
                        <div class="list-group-item ${statusClass} small">
                            <strong>${statusIcon} ${elementData.element}</strong><br>
                            <small class="text-muted">${elementData.message}</small>
                        </div>
                    `;

                    if (elementData.success) {
                        successCount++;
                    } else {
                        failCount++;
                    }

                    // Show results panel
                    $('#ckan-results').html(resultsHtml + '</div>').show();

                    // Small delay to show progress visually
                    await new Promise(r => setTimeout(r, 300));
                }

                // Final summary
                $('#ckan-progress-text').text('Selesai!');
                $('#ckan-current-element').text(`Berhasil: ${successCount}, Gagal: ${failCount} dari ${total}`);

                // Change progress bar color based on result
                const $progressBar = $('#ckan-progress-bar');
                if (failCount === 0) {
                    $progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
                } else if (successCount === 0) {
                    $progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
                } else {
                    $progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
                }

                // Show confirm button to close
                Swal.getPopup().querySelector('.swal2-cancel').textContent = 'Tutup';
                Swal.getPopup().querySelector('.swal2-cancel').style.display = 'inline-block';

                // Auto reload page after 2 seconds if all success
                if (failCount === 0) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                }

            } catch (error) {
                console.error('[CKAN] Error:', error);
                console.error('[CKAN] Error stack:', error.stack);
                $('#ckan-progress-text').text('Error: ' + error.message);
                $('#ckan-progress-bar').removeClass('bg-success bg-warning').addClass('bg-danger');
                Swal.getPopup().querySelector('.swal2-cancel').textContent = 'Tutup';
            }
        }
    </script>
@endpush
