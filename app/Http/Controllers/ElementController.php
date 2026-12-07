<?php

namespace App\Http\Controllers;

use App\Models\Element;
use App\Models\Group;
use App\Models\JenisData;
use App\Models\SubElement;
use App\Models\Unit;
use App\Services\PdfGenerator;
use App\Traits\CrudTrait;
use Illuminate\Http\Request;
use DB;
use Excel;
use Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Satuan;
use Carbon\Carbon;
use Auth;

class ElementController extends Controller
{
    use CrudTrait { edit as protected crudEdit; }

    public function __construct()
    {
        $this->route = 'element';
        $this->sort = 'kode';
        $this->middleware('permission:view-element', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-element', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-element', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-element', ['only' => ['delete']]);
    }

    public function configHeaders()
    {
        return [
            [
                'name'    => 'kode',
                'alias'    => 'Kode',
            ],
            [
                'name'    => 'nama',
                'alias'    => 'Nama',
            ],
            [
                'name'    => 'group',
                'alias'    => 'Group',
            ],
            [
                'name'    => 'jenis_data',
                'alias'    => 'Jenis Data',
            ],
        ];
    }
    public function configSearch()
    {
        $unit_id =  auth()->user()->id_unit;
        if ($unit_id) {
            return [
                [
                    'name'    => 'nama',
                    'input'    => 'text',
                    'alias'    => 'Nama',
                    'value'    => null
                ],
                [
                    'name'    => 'group',
                    'input'    => 'combo',
                    'alias'    => 'Group',
                    'value' => $this->combobox('Group'),
                ],
                [
                    'name'    => 'jenis_data_id',
                    'input'    => 'combo',
                    'alias'    => 'Jenis Data',
                    'value' => $this->combobox('JenisData'),
                ],
            ];
        } else {
            return [
                [
                    'name'    => 'nama',
                    'input'    => 'text',
                    'alias'    => 'Nama',
                    'value'    => null
                ],
                [
                    'name'    => 'group',
                    'input'    => 'combo',
                    'alias'    => 'Group',
                    'value' => $this->combobox('Group'),
                ],
                [
                    'name'    => 'jenis_data_id',
                    'input'    => 'combo',
                    'alias'    => 'Jenis Data',
                    'value' => $this->combobox('JenisData'),
                ],
            ];
        }
    }
    public function configForm()
    {
        $unit_id =  $unit_id = request()->get('unit_id');
        if ($unit_id) {
            $unit = Unit::find($unit_id);
            if ($unit) {
                $unit = $unit->nama;
            }
        }

        return [
            [
                'name'    => 'kode',
                'input'    => 'text',
                'alias'    => 'Kode',
                'validasi'    => ['required', 'min:1'],
            ],
            [
                'name'    => 'nama',
                'input'    => 'text',
                'alias'    => 'Nama',
                'validasi'    => ['required', 'min:1'],
            ],
            [
                'name'    => 'group',
                'input'    => 'combo',
                'alias'    => 'Group',
                'value' => $this->combobox('Group'),
                'validasi'    => ['required'],
            ],
            [
                'name'    => 'jenis_data_id',
                'input'    => 'combo',
                'alias'    => 'Jenis Data',
                'value' => $this->combobox('JenisData'),
                'validasi'    => ['required'],
            ],
            [
                'name'    => 'keterangan',
                'input'    => 'textarea',
                'alias'    => 'Keterangan',
            ],
            [
                'name'    => 'dokumentasi',
                'input'    => 'textarea',
                'alias'    => 'Dokumentasi',
            ],
            [
                'name'    => 'unit_id',
                'input'    => 'hidden',
                'alias'    => 'unit_id',
                'value' => $unit_id,
            ],
        ];
    }

    public function index()
    {
        //nama title
        if (!isset($this->title)) {
            $title =  ucwords($this->route);
        } else {
            $title =  ucwords($this->title);
        }

        //nama route
        $route =  $this->route;

        //nama relation
        $relations =  $this->relations;

        //nama jumlah pagination
        $paginate =  $this->paginate;

        //declare nilai serch pertama
        $search = null;

        //memanggil configHeaders
        $configHeaders = $this->configHeaders();

        //memangil model peratama
        $query = $this->model()::query();

        //button
        $button = null;

        //tambah data
        $tambah = $this->tambah;

        //tambah data
        $upload = $this->upload;

        $export = null;

        if ($this->configButton()) {
            $button = $this->configButton();
        }
        //mulai pencarian --------------------------------
        $searches = $this->configSearch();
        $searchValues = [];
        $n = 0;
        $countAll = 0;
        $queryArray = [];
        $queryRaw = '';
        foreach ($searches as $key => $val) {
            $search[$key] = request()->input($val['name']);
            $hasilSearch[$val['name']] = $search[$key];

            if ($search[$key]) {
                if ($val['input'] != 'daterange' && $val['input'] != 'year') {
                    # code...
                    $searchValues[$key] = preg_split('/\\s+/', $search[$key], -1, PREG_SPLIT_NO_EMPTY);

                    if (count($searchValues[$key]) == 1) {
                        foreach ($searchValues[$key] as $index => $value) {
                            $query->where($val['name'], 'like', "%{$value}%");
                            $countAll = $countAll + 1;
                        }
                    } else {
                        $lastquery = '';

                        foreach ($searchValues[$key] as $index => $word) {
                            if (preg_match("/^[a-zA-Z0-9]+$/", $word) == 1) {

                                if ($queryRaw) {
                                    $count =  $this->model()->whereRaw(rtrim($queryRaw, " and"))->count();
                                    if ($count > 0) {
                                        $countAll = $countAll + 1;
                                        $lastquery = $queryRaw;

                                        $queryRaw .= $val['name'] . ' LIKE "%' . $word . '%" and ';
                                        if ($this->model()->whereRaw(rtrim($queryRaw, " and"))->count() == 0) {
                                            $queryRaw = $lastquery;
                                        }
                                    }
                                } else {
                                    $count =  $this->model()->where($val['name'], 'like', "%{$word}%")->count();
                                    if ($count > 0) {
                                        $countAll = $countAll + 1;

                                        $queryRaw .= $val['name'] . ' LIKE "%' . $word . '%" and ';
                                        continue;
                                    }
                                }
                            }
                        }
                    }

                    if ($queryRaw) {
                        $query->whereRaw(rtrim($queryRaw, " and "));
                    }
                    if (count($queryArray) > 0) {
                        $query->where($queryArray);
                    }
                }
            }
            $export .= $val['name'] . '=' . $search[$key] . '&';
        }

        // return $ayam;

        //akhir pencarian --------------------------------
        // relatio
        // sort by
        if ($this->user) {
            if (!Auth::user()->hasRole('superadmin') && !Auth::user()->hasRole('admin')) {
                $query->where('user_id', Auth::user()->id);
            }
        }

        $unit_id = $this->unitIdForCurrentUser(request()->get('unit_id'));
        $selectedUnit = null;
        if ($unit_id) {
            $query->where('unit_id', $unit_id);
            $selectedUnit = Unit::find($unit_id);
        }

        if ($this->sort) {
            if ($this->desc) {
                $data = $query->orderBy($this->sort, $this->desc);
            } else {
                $data = $query->orderBy($this->sort);
            }
        }

        //mendapilkan data model setelah query pencarian

        if ($paginate) {
            // return $data = $query->toSql();
            $data = $query->paginate($paginate);
        } else {
            $data = $query->get();
        }

        $year = Carbon::now()->year;
        if (request()->get('tahun') != null) {
            $year = request()->get('tahun');
        }

        $template = 'element.index';
        // return  $data;

        return view($template,  compact(
            "title",
            "unit_id",
            "data",
            'searches',
            'hasilSearch',
            'button',
            'tambah',
            'upload',
            'search',
            'export',
            'configHeaders',
            'route',
            'selectedUnit'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //nama title
        if (!isset($this->title)) {
            $title =  "Tambah " . ucwords($this->route);
        } else {
            $title =  "Tambah " . ucwords($this->title);
        }

        //nama route dan action route
        $route =  $this->route;
        $store =  "store";

        //memanggil config form
        $form = $this->configform();

        $count = count($form);

        $colomField = $this->colomField($count);

        $countColom = $this->countColom($count);
        $countColomFooter = $this->countColomFooter($count);
        // $hasValue = $this->hasValue;

        $unit_id = request()->get('unit_id');
        if ($unit_id) {
            $unit = Unit::find($unit_id);
            if ($unit) {
                $unit = $unit->nama;
                $title = "Tambah " . ucwords($this->route) . " - " . $unit;
            }
        }


        return view('template.form', compact(
            'title',
            'form',
            'countColom',
            'colomField',
            'countColomFooter',
            'store',
            'route'
            // 'hasValue'
        ));
    }

    public function store(Request $request)
    {
        $unitId = $this->unitIdForCurrentUser($request->input('unit_id'));
        $this->ensureUnitAccess($unitId);
        $request->merge(['unit_id' => $unitId]);

        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama'
        ];

        $this->validate(request(), [
            'kode' => "required|unique:element,kode,null,id,unit_id,$unitId",
            'nama' => "required",
            'group' => "required",
            'jenis_data_id' => "required",
            'unit_id' => "required",
        ], $messages);


        DB::beginTransaction();
        try {
            $element = new Element();
            $element->kode = $request->kode;
            $element->nama = $request->nama;
            $element->group = $request->group;
            $element->jenis_data_id = $request->jenis_data_id;
            $element->keterangan = $request->keterangan;
            $element->dokumentasi = $request->dokumentasi;
            
            // Handle metadata_pdf PDF upload
            if ($request->hasFile('metadata_pdf')) {
                $file = $request->file('metadata_pdf');
                if ($file->isValid() && $file->getClientMimeType() === 'application/pdf') {
                    $path = $file->store('metadata', 'public');
                    $element->metadata_pdf = $path;
                }
            }
            
            $element->unit_id = $unitId;
            $element->user_id = auth()->user()->id;
            $element->save();

            DB::commit();

            if (env('CKAN_AUTO') === 'ON') {
                $this->sendToCkan($element->id);
            }

            return redirect()->route('element.index', "unit_id=" . $unitId)->with('message', 'Element berhasil ditambah')->with('Class', 'success');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->route('element.index', "unit_id=" . $unitId)->with('message', 'Element gagal ditambah')->with('Class', 'danger');
        }
    }

    public function edit($id)
    {
        $element = Element::find($id);

        if (!$element) {
            abort(404);
        }

        $this->ensureUnitAccess($element->unit_id);

        return $this->crudEdit($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    { //get dari post form
        $unitId = $this->unitIdForCurrentUser($request->input('unit_id'));
        $this->ensureUnitAccess($unitId);
        $request->merge(['unit_id' => $unitId]);

        $element = Element::find($id);

        if (!$element) {
            abort(404);
        }

        $this->ensureUnitAccess($element->unit_id);

        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama'
        ];

        $this->validate(request(), [
            'kode' => "required|unique:element,kode,$id,id,unit_id,$unitId",
            'nama' => "required",
            'group' => "required",
            'jenis_data_id' => "required",
            'unit_id' => "required",
        ], $messages);


        DB::beginTransaction();
        try {
            $element->kode =  $request->kode;
            $element->nama = $request->nama;
            $element->group = $request->group;
            $element->jenis_data_id = $request->jenis_data_id;
            $element->keterangan = $request->keterangan;
            $element->dokumentasi = $request->dokumentasi;
            
            // Handle metadata_pdf PDF upload
            if ($request->hasFile('metadata_pdf')) {
                $file = $request->file('metadata_pdf');
                if ($file->isValid() && $file->getClientMimeType() === 'application/pdf') {
                    // Delete old file if exists
                    if ($element->metadata_pdf && Storage::disk('public')->exists($element->metadata_pdf)) {
                        Storage::disk('public')->delete($element->metadata_pdf);
                    }
                    $path = $file->store('metadata', 'public');
                    $element->metadata_pdf = $path;
                }
            }
            
            $element->unit_id =  $unitId;
            $element->user_id = auth()->user()->id;
            $element->save();

            DB::commit();

            if (env('CKAN_AUTO') === 'ON') {
                $this->sendToCkan($element->id);
            }

            return redirect()->route('element.index', "unit_id=" . $unitId)->with('message', 'Element berhasil diubah')->with('Class', 'success');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->route('element.index', "unit_id=" . $unitId)->with('message', 'Element gagal diubah')->with('Class', 'danger');
        }
    }

    public function import()
    {
        $title =  "Import " . ucwords($this->route);
        $action = route('element.import.post');
        $route = $this->route;
        $unit_id =  $unit_id = request()->get('unit_id');
        if ($unit_id) {
            $unit = Unit::find($unit_id);
            if ($unit) {
                $unit = $unit->nama;
            }
        }
        return view('element.import', compact(
            'title',
            'action',
            'unit_id',
            'route'
        ));
    }
    public function importpost(Request $request)
    {
        $unit_id = request()->get('unit_id');
        $this->ensureUnitAccess($unit_id);

        $this->validate($request, [
            'file' => 'required|mimes:xls,xlsx',
        ]);

        DB::beginTransaction();
        $unit_id = request()->get('unit_id');
        $group_id = request()->get('group_id');
        $jenis_data_id = request()->get('jenis_data_id');
        $listElement = [];

        if ($request->hasFile('file')) {
            try {
                DB::commit();
                $file = $request->file('file');
                $element = Excel::toArray(new \App\Imports\ElementImport, $file);

                foreach ($element[0] as $key => $value) {
                    $listElement[$key] = [
                        'kode' => $value[1],
                        'nama' => $value[2],
                        'keterangan' => $value[3],
                        'dokumentasi' => $value[4],
                    ];
                }
                $checkElement = [];
                foreach ($listElement as $el => $value) {
                    $checkElement[$el] = Element::where('kode', $value['kode'])->where('unit_id', $unit_id)->first();

                    if (!$checkElement[$el]) {
                        if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('admin')) {
                            $checkElement[$el] = new Element();
                            $checkElement[$el]->kode = $value['kode'];
                            $checkElement[$el]->nama = $value['nama'];
                            $checkElement[$el]->keterangan = $value['keterangan'];
                            $checkElement[$el]->dokumentasi = $value['dokumentasi'];
                            $checkElement[$el]->group_id = $group_id;
                            $checkElement[$el]->jenis_data_id = $jenis_data_id;
                            $checkElement[$el]->unit_id = $unit_id;
                            $checkElement[$el]->user_id = Auth::user()->id;
                            $checkElement[$el]->save();
                        } else {
                            if (auth()->user()->can("create-element")) {
                                $checkElement[$el] = new Element();
                                $checkElement[$el]->kode = $value['kode'];
                                $checkElement[$el]->nama = $value['nama'];
                                $checkElement[$el]->keterangan = $value['keterangan'];
                                $checkElement[$el]->dokumentasi = $value['dokumentasi'];
                                $checkElement[$el]->group_id = $group_id;
                                $checkElement[$el]->jenis_data_id = $jenis_data_id;
                                $checkElement[$el]->unit_id = $unit_id;
                                $checkElement[$el]->user_id = Auth::user()->id;
                                $checkElement[$el]->save();
                            }
                        }
                    }
                }
                return redirect()->route('element.index', "unit_id=" . $unit_id)->with('message', 'Element berhasil ditambah')->with('Class', 'success');
            } catch (\Throwable $th) {
                DB::rollback();
                return redirect()->route('element.index', "unit_id=" . $unit_id)->with('message', 'Element berhasil ditambah')->with('Class', 'success');
            }
        }

        return redirect()->route($this->route . '.index')->with('message', 'Element Gagal Import Roster')->with('Class', 'dangger');
    }

    public function download()
    {
        $id = $this->unitIdForCurrentUser(request()->get('unit_id'));
        if (!$id) {
            return redirect()->back()->with('message', 'Mohon pilih unit')->with('Class', 'danger');
        }

        $this->ensureUnitAccess($id);
        $unit = Unit::find($id);
        if (!$unit) {
            return redirect()->back()->with('message', 'Unit tidak ditemukan')->with('Class', 'danger');
        }

        $tahun1 = request()->get('tahun1', Carbon::now()->subYears(1)->year);
        $tahun2 = request()->get('tahun2', Carbon::now()->year);

        $namaUnit = $unit->nama;
        return Excel::download(new \App\Exports\ExportElement($id, $tahun1, $tahun2), 'Download Element ' . $namaUnit . ' - ' . Carbon::now()->format('d-m-Y') . '.xlsx');
    }

    /**
     * Send CKAN - Kirim element + sub-elements ke sismut_sync_dataset.
     * AJAX version for sequential processing with progress bar.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendckan($id)
    {
        $element = Element::findOrFail($id);

        $this->ensureUnitAccess($element->unit_id);

        $unit = $element->hasUnit;

        $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
        $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

        $subElements = SubElement::where('element_id', $id)->get();

        // 1. Buat definisi fields (kolom)
        $fields = [
            ['id' => 'kode', 'type' => 'text'],
            ['id' => 'indikator', 'type' => 'text'],
            ['id' => 'satuan', 'type' => 'text'],
            ['id' => 'jenis', 'type' => 'text'],
            ['id' => 'urusan', 'type' => 'text'],
        ];

        for ($thn = (int)$awalTahun; $thn <= (int)$akhirTahun; $thn++) {
            $fields[] = ['id' => (string)$thn, 'type' => 'numeric'];
        }

        // 2. Susun records data
        $records = [];
        foreach ($subElements as $item) {
            $row = [
                'kode' => $item->kode ?? '',
                'indikator' => $item->nama,
                'satuan' => $item->satuan,
                'jenis' => $item->jenis,
                'urusan' => $item->group ?? $element->nama,
            ];

            for ($thn = (int)$awalTahun; $thn <= (int)$akhirTahun; $thn++) {
                $row[(string)$thn] = $item->hasSubElementTahun($thn);
            }

            $records[] = $row;
        }

        if (empty($records)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data sub-element untuk dikirim.',
            ], 400);
        }

        // 3. Susun payload lengkap (mirip Postman collection)
        $unitKode = Str::slug($unit->nama_singkat ?? $unit->nama);
        $unitImageUrl = null;
        if (isset($unit->image_url) && $unit->image_url) {
            $unitImageUrl = $unit->image_url;
        } elseif (isset($unit->logo_url) && $unit->logo_url) {
            $unitImageUrl = $unit->logo_url;
        } elseif ($unit->logo) {
            $unitImageUrl = asset('storage/unit/thumbnail/' . $unit->logo);
        }

        $payload = [
            'unit' => [
                'kode' => $unitKode,
                'nama' => $unit->nama,
                'nama_singkat' => $unit->nama_singkat ?? $unit->nama,
            ],
            'topik' => $element->group ?? 'Umum',
            'element' => [
                'sismut_id' => $element->id,
                'nama' => $element->nama,
                'keterangan' => $element->keterangan ?? "Data {$element->nama} Kabupaten Mahakam Ulu",
                'tahun_awal' => (int)$awalTahun,
                'tahun_akhir' => (int)$akhirTahun,
            ],
            'fields' => $fields,
            'records' => $records,
            'primary_key' => ['kode']
        ];

        if ($unitImageUrl) {
            $payload['unit']['image_url'] = $unitImageUrl;
        }

        // 4. Kirim ke CKAN endpoint sismut_sync_dataset
        $apiUrl = config('services.ckan.endpoint') . '/api/3/action/sismut_sync_dataset';

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.ckan.api_key'),
                'Content-Type'  => 'application/json',
            ])->timeout(60)->post($apiUrl, $payload);

            $body = $response->json();

            if ($response->successful() && ($body['success'] ?? false)) {
                $action = $body['result']['action'] ?? 'disinkronkan';
                return response()->json([
                    'success' => true,
                    'element' => $element->nama,
                    'status' => 'success',
                    'message' => "Berhasil {$action}",
                ]);
            }

            $errMsg = $body['error']['message'] ?? 'Gagal menghubungi server CKAN.';
            Log::error('Error send CKAN element', [
                'element_id' => $element->id,
                'error' => $errMsg,
            ]);
            return response()->json([
                'success' => false,
                'element' => $element->nama,
                'status' => 'failed',
                'message' => $errMsg,
            ]);

        } catch (\Throwable $th) {
            Log::error('Exception send CKAN element', [
                'element_id' => $element->id,
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'element' => $element->nama,
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function model()
    {
        return new Element();
    }

    private function isGlobalAdministrator(): bool
    {
        $user = Auth::user();

        return $user && ($user->hasRole('superadmin') || $user->hasRole('admin'));
    }

    private function unitIdForCurrentUser($requestedUnitId = null)
    {
        if (Auth::check() && !$this->isGlobalAdministrator()) {
            return Auth::user()->id_unit;
        }

        return $requestedUnitId;
    }

    private function ensureUnitAccess($unitId): void
    {
        if (!Auth::check() || $this->isGlobalAdministrator()) {
            return;
        }

        if (!$unitId || (string) $unitId !== (string) Auth::user()->id_unit) {
            abort(403, 'Anda hanya dapat mengakses data dari unit kerja sendiri.');
        }
    }

    public function metadata($id)
    {
        $element = Element::findOrFail($id);
        $this->ensureUnitAccess($element->unit_id);

        if (!$element->metadata_pdf || !file_exists(storage_path('app/public/' . $element->metadata_pdf))) {
            abort(404, 'Metadata PDF tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $element->metadata_pdf);
        $fileName = 'metadata-' . $element->kode . '.pdf';

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }
}
