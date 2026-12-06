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
                                                    <a href="{{ route($route . '.ckan', $item->id) }}?page={{ $page }}"
                                                        class="btn btn-sm btn-success text-light" data-toggle="tooltip"
                                                        data-placement="top" title="Send CKAN">
                                                        <i class="ik ik-send"></i></a>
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
        // $('#example').DataTable({
        //   "paging": true,
        //   "lengthChange": true,
        //   "searching": true,
        //   "ordering": true,
        //   "info": true,
        //   "autoWidth": true,
        //   "pageLength": 20,
        // });
    </script>
@endpush
