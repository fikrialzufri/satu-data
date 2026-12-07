<?php

namespace App\Http\Controllers;

use App\Exports\ExportSubElement;
use App\Imports\SubElementImport;
use App\Models\Element;
use App\Models\Legenda;
use App\Models\SubElement;
use App\Models\SubElementTahun;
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
use App\Models\Unit;
use Carbon\Carbon;
use Auth;

class SubElementController extends Controller
{
    use CrudTrait { edit as protected crudEdit; }

    public function __construct()
    {
        $this->route = 'sub_element';
        $this->sort = 'kode';
        $this->middleware('permission:view-sub-element', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-sub-element', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-sub-element', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-sub-element', ['only' => ['delete']]);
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
                'name'    => 'satuan',
                'alias'    => 'Satuan',
            ]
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
                    'name'    => 'tahun',
                    'input'    => 'year',
                    'default'    => 'year',
                    'alias'    => 'Tahun',
                ],
                [
                    'name'    => 'element_id',
                    'input'    => 'combo',
                    'alias'    => 'Element',
                    'value' => $this->combobox('Element', 'unit_id', '=', $unit_id),
                    'validasi'    => ['required']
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
                    'name'    => 'tahun',
                    'input'    => 'year',
                    'default'    => 'year',
                    'alias'    => 'Tahun',
                ],
                [
                    'name'    => 'element_id',
                    'input'    => 'combo',
                    'alias'    => 'Element',
                    'value' => $this->combobox('Element'),
                    'validasi'    => ['required']
                ],
            ];
        }
    }
    public function configForm()
    {

        $Element_id =  $Element_id = request()->get('element_id');
        $checkElement = $Element_id ? $this->accessibleElement($Element_id) : null;

        if ($Element_id && !$checkElement) {
            abort(403, 'Anda hanya dapat mengakses element dari unit kerja sendiri.');
        }

        if ($checkElement) {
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
                    'name'    => 'satuan_id',
                    'input'    => 'combo',
                    'alias'    => 'Satuan',
                    'value' => $this->combobox('Satuan'),
                    'validasi'    => ['required'],
                ],

                [
                    'name'    => 'keterangan',
                    'input'    => 'textarea',
                    'alias'    => 'Keterangan',
                ],
                [
                    'name'    => 'sumber_data',
                    'input'    => 'textarea',
                    'alias'    => 'Sumber Data',
                ],
                [
                    'name'    => 'metode_perhitungan',
                    'input'    => 'textarea',
                    'alias'    => 'Metode Perhitungan',
                ],
                
                [
                    'name'    => 'meta_data',
                    'input'    => 'file',
                    'alias'    => 'Meta Data (PDF)',
                    'accept'   => 'application/pdf',
                ],
                [
                    'name'    => 'element_id',
                    'input'    => 'hidden',
                    'alias'    => 'element_id',
                    'value' => $Element_id,
                ],
                [
                    'name'    => 'lokasi_data',
                    'input'    => 'row-data',
                    'alias'    => 'Lokasi Data',
                ],
                
            ];
        } else {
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
                    'name'    => 'element_id',
                    'input'    => 'combo',
                    'alias'    => 'Element',
                    'value' => $this->combobox('Element'),
                    'validasi'    => ['required']
                ],
                [
                    'name'    => 'satuan_id',
                    'input'    => 'combo',
                    'alias'    => 'Satuan',
                    'value' => $this->combobox('Satuan'),
                    'validasi'    => ['required'],
                ],

                [
                    'name'    => 'keterangan',
                    'input'    => 'textarea',
                    'alias'    => 'Keterangan',
                ],
                [
                    'name'    => 'sumber_data',
                    'input'    => 'textarea',
                    'alias'    => 'Sumber Data',
                ],
                [
                    'name'    => 'meta_data',
                    'input'    => 'file',
                    'alias'    => 'Meta Data (PDF)',
                    'accept'   => 'application/pdf',
                ],
                
                [
                    'name'    => 'metode_perhitungan',
                    'input'    => 'textarea',
                    'alias'    => 'Metode Perhitungan',
                ],
                [
                    'name'    => 'lokasi_data',
                    'input'    => 'row-data',
                    'alias'    => 'Lokasi Data',
                ],
            ];
        }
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
                    $searchValues[$key] = preg_split('/\s+/', $search[$key], -1, PREG_SPLIT_NO_EMPTY);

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
        $Element_id = request()->get('element_id');

        $checkElement = $Element_id ? $this->accessibleElement($Element_id) : null;
        $unit = $checkElement ? $checkElement->hasUnit : null;
        if ($Element_id) {
            if (!$checkElement) {
                $query->whereIn('element_id', []);
            } else {
                $query->where('element_id', $checkElement->id);
                $title = ucwords($this->route) . " - " . $checkElement->nama;
            }
        } elseif (Auth::check() && !$this->isGlobalAdministrator()) {
            $query->whereIn(
                'element_id',
                Element::where('unit_id', Auth::user()->id_unit)->pluck('id')->toArray()
            );
        }

        $sub_element_id = $query->pluck('id')->toArray();
        $userUpdated = SubElementTahun::orderBy('updated_at', 'desc')->whereIn('sub_element_id', $sub_element_id)->first();

        if ($this->sort) {
            if ($this->desc) {
                $data = $query->orderBy($this->sort, $this->desc);
            } else {
                $data = $query->orderBy($this->sort);
            }
        }
        // ambil semua sub elemennt id
        //mendapilkan data model setelah query pencarian

        if ($paginate) {
            // return $data = $query->toSql();
            $data = $query->paginate($paginate);
        } else {
            $data = $query->get();
        }
        $listLegenda = Legenda::orderBy('nama')->get();

        $year = Carbon::now()->year;
        if (request()->get('tahun') != null) {
            $year = request()->get('tahun');
        }


        $subYear = Carbon::now()->subYears(1)->year;

        if (request()->get('tahun') != null) {
            $subYear = request()->get('tahun') - 1;
        }
        // return $button;
        $template = 'subelement.index';
        // return  $data;

        return view($template,  compact(
            "title",
            "Element_id",
            'listLegenda',
            'subYear',
            'year',
            "data",
            'searches',
            'hasilSearch',
            'userUpdated',
            'button',
            'tambah',
            'upload',
            'userUpdated',
            'search',
            'export',
            'configHeaders',
            'route',
            'unit'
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
        $element_id = $request->element_id;
        $user_id= auth()->user()->id;
        $this->ensureElementAccess($element_id);
        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama'
        ];

        $this->validate(request(), [
            'kode' => "required|unique:sub_element,kode,null,id,element_id,$element_id",
            'nama' => "required",
            'satuan_id' => "required",
            'element_id' => "required",
        ], $messages);


        DB::beginTransaction();
        try {
            $subElement = new SubElement();
            $subElement->kode = $request->kode;
            $subElement->nama = $request->nama;
            $subElement->keterangan = $request->keterangan;
            $subElement->sumber_data = $request->sumber_data;
            $subElement->metode_perhitungan = $request->metode_perhitungan;
            
            // Handle meta_data PDF upload
            if ($request->hasFile('meta_data')) {
                $file = $request->file('meta_data');
                if ($file->isValid() && $file->getClientMimeType() === 'application/pdf') {
                    $path = $file->store('metadata', 'public');
                    $subElement->meta_data = $path;
                }
            } else {
                $subElement->meta_data = $request->meta_data;
            }
            
            $subElement->lokasi_data = $this->normalizeLokasiData($request->lokasi_data ?? []);
            $subElement->element_id = $element_id;
            $subElement->satuan_id = $request->satuan_id;
            $subElement->user_id = $user_id;
            $subElement->save();

            DB::commit();

            if (env('CKAN_AUTO') === 'ON') {
                $this->sendToCkan($element_id);
            }

            return redirect()->route('sub_element.index', "element_id=" . $request->element_id)->with('message', 'Element berhasil ditambah')->with('Class', 'success');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->route('sub_element.index', "element_id=" . $request->element_id)->with('message', 'Element gagal ditambah')->with('Class', 'danger');
        }
    }

    public function edit($id)
    {
        $subElement = SubElement::find($id);

        if (!$subElement) {
            abort(404);
        }

        $this->ensureElementAccess($subElement->element_id);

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
        $element_id = $request->element_id;
        $user_id= auth()->user()->id;
        $subElement = SubElement::find($id);

        if (!$subElement) {
            abort(404);
        }

        $this->ensureElementAccess($subElement->element_id);
        $this->ensureElementAccess($element_id);

        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama'
        ];

        $this->validate(request(), [
            'kode' => "required|unique:sub_element,kode,$id,id,element_id,$element_id",
            'nama' => "required",
            'satuan_id' => "required",
            'element_id' => "required",
        ], $messages);


        DB::beginTransaction();
        try {
            $subElement->kode =  $request->kode;
            $subElement->nama = $request->nama;
            $subElement->keterangan = $request->keterangan;
            $subElement->sumber_data = $request->sumber_data;
            $subElement->metode_perhitungan = $request->metode_perhitungan;
            
            // Handle meta_data PDF upload
            if ($request->hasFile('meta_data')) {
                $file = $request->file('meta_data');
                if ($file->isValid() && $file->getClientMimeType() === 'application/pdf') {
                    // Delete old file if exists
                    if ($subElement->meta_data && Storage::disk('public')->exists($subElement->meta_data)) {
                        Storage::disk('public')->delete($subElement->meta_data);
                    }
                    $path = $file->store('metadata', 'public');
                    $subElement->meta_data = $path;
                }
            } else {
                $subElement->meta_data = $request->meta_data;
            }
            
            $subElement->lokasi_data = $this->normalizeLokasiData($request->lokasi_data ?? []);
            $subElement->element_id =  $element_id;
            $subElement->satuan_id = $request->satuan_id;
            $subElement->user_id = $user_id;
            $subElement->save();

            DB::commit();

            if (env('CKAN_AUTO') === 'ON') {
                $this->sendToCkan($element_id);
            }

            return redirect()->route('sub_element.index', "element_id=" . $request->element_id)->with('message', 'Element berhasil diubah')->with('Class', 'success');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->route('sub_element.index', "element_id=" . $request->element_id)->with('message', 'Element gagal diubah')->with('Class', 'danger');
        }
    }

    public function nilai(Request $request)
    {
        $subElementForAccess = SubElement::find($request->id);
        if (!$subElementForAccess) {
            abort(404);
        }
        $this->ensureElementAccess($subElementForAccess->element_id);

        $subElement = SubElementTahun::where('sub_element_id', $request->id)->where('tahun',  $request->tahun)->first();

        $user_id= auth()->user()->id;
        if (!$subElement) {
            $subElement = new SubElementTahun;
        }
        if ($request->parent) {
            $subElement = SubElement::find($request->id);

            $subElement->parent = $request->parent === "true" ? "Y" : "N";
            $subElement->user_id = Auth::user()->id;

            $subElement->save();
            $updateAd =  $subElement->created_at;
        } else {

            $subElement->sub_element_id = $request->id;
            $subElement->tahun = $request->tahun;
            $subElement->nilai = str_replace(".", "", $request->value);
            $subElement->legenda_id = $request->legenda_id;
            $subElement->save();
            $updateAd =  $subElement->updated_at;
        }
        $subElement = SubElement::find($subElement->sub_element_id);

        $element = Element::find($subElement->element_id);

        if ($element) {
            $unit = Unit::find($element->unit_id);
            if ($unit) {
                $element->updated_at = $updateAd;
                $element->save();

                $unit->updated_at = $updateAd;
                $unit->save();
            }
        }

        return $this->sendResponse($subElement, "sukses", 200);
    }

    public function import()
    {
        $title =  "Import " . ucwords($this->route);
        $action = route('sub-element.import.post');
        $route = $this->route;
        $unit_id =  auth()->user()->id_unit;
        $element_id =  request()->get('element_id');
        $tahun =  request()->get('tahun');
        $checkElement = $element_id ? $this->accessibleElement($element_id) : null;

        if (!$checkElement) {
            $element_id =  null;
        }
        return view('subelement.import', compact(
            'title',
            'action',
            'tahun',
            'element_id',
            'route'
        ));
    }
    public function importpost(Request $request)
    {
        $this->ensureElementAccess($request->element_id);

        $this->validate($request, [
            'file' => 'required|mimes:xls,xlsx',
        ]);

        DB::beginTransaction();
        $element_id = $request->element_id;
        $tahun = $request->tahun;
        $listElement = [];

        $legenda_id = Legenda::whereSlug('tetap')->first()->id;

        if ($request->hasFile('file')) {
            try {
                DB::commit();
                $file = $request->file('file');
                $element = Excel::toArray(new SubElementImport, $file);

                foreach ($element[0] as $key => $value) {
                    $listElement[$key] = [
                        'kode' => $value[1],
                        'nama' => $value[2],
                        'nilai' => $value[3],
                        'tahun' => str_replace(".", "", $value[4]),
                        'satuan' => $value[5],
                        'keterangan' => $value[6],
                        'sumber_data' => $value[7],
                        'metode_perhitungan' => $value[8],
                        'meta_data' => $value[9],
                    ];
                }
                $checkElement = [];
                $subElement = [];
                foreach ($listElement as $el => $value) {
                    $checkElement[$el] = SubElement::where('kode', $value['kode'])->where('element_id', $element_id)->first();
                    $dataSatuan[$el] = Satuan::where('nama', 'like', '%' . $value['satuan'] . '%')->first();

                    if (!$checkElement[$el]) {

                        if (!$dataSatuan[$el]) {
                            if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('admin')) {
                                $dataSatuan[$el] = new Satuan();
                                $dataSatuan[$el]->nama = $value['satuan'];
                                $dataSatuan[$el]->save();
                            } else {
                                if (auth()->user()->can("create-sub-element")) {
                                    $dataSatuan[$el] = new Satuan();
                                    $dataSatuan[$el]->nama = $value['satuan'];
                                    $dataSatuan[$el]->save();
                                }
                            }
                        }
                        if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('admin')) {
                            $checkElement[$el] = new SubElement();
                            $checkElement[$el]->kode = $value['kode'];
                            $checkElement[$el]->nama = $value['nama'];
                            $checkElement[$el]->keterangan = $value['keterangan'];
                            $checkElement[$el]->metode_perhitungan = $value['metode_perhitungan'];
                            $checkElement[$el]->meta_data = $value['meta_data'];
                            $checkElement[$el]->satuan_id = $dataSatuan[$el]->id;
                            $checkElement[$el]->element_id = $element_id;
                            $checkElement[$el]->user_id = Auth::user()->id;
                            $checkElement[$el]->save();
                        } else {
                            if (auth()->user()->can("create-sub-element")) {
                                $checkElement[$el] = new SubElement();
                                $checkElement[$el]->kode = $value['kode'];
                                $checkElement[$el]->nama = $value['nama'];
                                $checkElement[$el]->keterangan = $value['keterangan'];
                                $checkElement[$el]->metode_perhitungan = $value['metode_perhitungan'];
                                $checkElement[$el]->meta_data = $value['meta_data'];
                                $checkElement[$el]->element_id = $element_id;
                                $checkElement[$el]->user_id = Auth::user()->id;

                                $checkElement[$el]->save();
                            }
                        }
                    }
                    $subElement[$el] = SubElementTahun::where('sub_element_id', $checkElement[$el]->id)->where('tahun',  $value['tahun'])->first();
                    if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('admin')) {

                        if (!$subElement[$el]) {
                            $subElement[$el] = new SubElementTahun;
                            $subElement[$el]->sub_element_id = $checkElement[$el]->id;
                        }
                        $subElement[$el]->legenda_id = $legenda_id;
                        $subElement[$el]->tahun = $value['tahun'];
                        $subElement[$el]->nilai =  $value['nilai'];
                        $subElement[$el]->user_id = Auth::user()->id;

                        $subElement[$el]->save();
                        $updateAd[$el] =  $subElement[$el]->created_at;
                    } else {

                        if (!$subElement[$el]) {
                            $subElement[$el] = new SubElementTahun;
                            $subElement[$el]->sub_element_id = $checkElement[$el]->id;
                            $subElement[$el]->legenda_id = $legenda_id;
                        }
                        $subElement[$el]->tahun = $value['tahun'];
                        $subElement[$el]->nilai =  $value['nilai'];
                        $subElement[$el]->user_id = Auth::user()->id;

                        $subElement[$el]->save();
                        $updateAd[$el] =  $subElement[$el]->updated_at;
                    }
                    $subElementParent[$el] = SubElement::find($subElement[$el]->sub_element_id);

                    $element[$el] = Element::find($subElementParent[$el]->element_id);

                    if ($element[$el]) {
                        $unit[$el] = Unit::find($element[$el]->unit_id);
                        if ($unit[$el]) {
                            $element[$el]->updated_at = $updateAd[$el];
                            $element[$el]->save();

                            $unit[$el]->updated_at = $updateAd[$el];
                            $unit[$el]->save();
                        }
                    }
                }
                return redirect()->route('sub_element.index', "element_id=" . $element_id . "&tahun=" . $tahun)->with('message', 'Element berhasil ditambah')->with('Class', 'success');
            } catch (\Throwable $th) {
                DB::rollback();
                return redirect()->route('sub_element.index', "element_id=" . $element_id . "&tahun=" . $tahun)->with('message', 'Element berhasil ditambah')->with('Class', 'success');
            }
        }

        return redirect()->route($this->route . '.index')->with('message', 'Element Gagal Import Roster')->with('Class', 'dangger');
    }

    public function download()
    {
        $year = Carbon::now()->year;
        if (request()->get('tahun') != null) {
            $year = request()->get('tahun');
        }

        $element_id = request()->get('element_id');

        $checkElement = $this->accessibleElement($element_id);
        if (!$checkElement) {
            abort(403, 'Anda hanya dapat mengakses element dari unit kerja sendiri.');
        }
        $id = $checkElement->id;
        return Excel::download(new ExportSubElement($id, $year), 'Download Sub Element.xlsx');
    }

    public function kategorielement()
    {
        //memangil model peratama
        $title = "";
        $nama_unit = "";
        $keterangan = "";
        $dokumentasi = "";
        $metadata_pdf = null;
        $heroUnit = null;
        $query = $this->model()::query();
        $element_id = request()->get('element_id');

        $checkElement = Element::where('id', $element_id)->first();
        if ($checkElement) {
            $query = $query->where('element_id', $element_id);
            $Element = Element::find($element_id);
            if ($Element) {
                $title =  $Element->nama;
                $nama_unit = $Element->unit;
                $heroUnit = $Element->hasUnit;
                $keterangan = $Element->keterangan;
                $dokumentasi = $Element->dokumentasi;
                $metadata_pdf = $Element->metadata_pdf;
            }
        }
        $data = $query->get();
        $totaldata = 0;

        if ($data) {
            $totaldata = count($data);
        }
        $tahun = Carbon::now()->year;
        if (request()->get('tahun') != null) {
            $tahun = request()->get('tahun');
        }

        $subtahun = Carbon::now()->subYears(1)->year;

        if (request()->get('subtahun') != null) {
            $subtahun = request()->get('subtahun');
        }

        // for loop tahun dan subtahun
        $listtahun = [];
        for ($i = $subtahun; $i < $tahun + 1; $i++) {
            $listtahun[] = (int) $i;
        }

        $listLegenda = Legenda::all();
        $url = route('kelompokelement.api') . "?element_id=" . $element_id . "&subtahun=" . $subtahun . "&tahun=" . $tahun;

        // lenght listh tahun
        return view('kategorielement.index',  compact(
            "title",
            "element_id",
            "tahun",
            "url",
            "subtahun",
            "totaldata",
            "listtahun",
            "nama_unit",
            "listLegenda",
            "keterangan",
            "dokumentasi",
            "metadata_pdf",
            "heroUnit",
            'data'
        ));
    }

    public function kelompokelement()
    {
        $id = request()->get('id');
        $element_id = request()->get('element_id');
        $tahun = Carbon::now()->year;
        if (request()->get('tahun') != null) {
            $tahun = request()->get('tahun');
        }

        $subtahun = Carbon::now()->subYears(1)->year;

        if (request()->get('subtahun') != null) {
            $subtahun = request()->get('subtahun');
        }
        $data = $this->model()->find($id);
        // for loop tahun dan subtahun
        $listtahun = [];
        $no = 0;
        for ($i = $subtahun; $i < $tahun + 1; $i++) {
            $listtahun[$no++] = [
                'nilai' => format_uang($data->hasSubElementTahun((int) $i)),
                'visits' => $data->hasSubElementTahun((int) $i),
                'legenda' => $data->hasLegenda((int) $i),
                'satuan' => $data->satuan,
                'tahun' => (int) $i,
                'country' => (int) $i,
            ];
        }

        $result =  [
            'nama' => $data->nama,
            'nilai' => $listtahun
        ];
        return $this->sendResponse($result, "sukses", 200);
    }

    public function apikategorielement()
    {
        $query = $this->model()::query();
        $element_id = request()->get('element_id');

        $checkElement = Element::where('id', $element_id)->first();
        if ($checkElement) {
            $query = $query->where('element_id', $element_id);
            $Element = Element::find($element_id);
            if ($Element) {
                $title =  $Element->nama;
                $nama_unit = $Element->unit;
                $keterangan = $Element->keterangan;
                $dokumentasi = $Element->dokumentasi;
            }
        }
        $data = $query->get();


        $tahun = Carbon::now()->year;
        if (request()->get('tahun') != null) {
            $tahun = request()->get('tahun');
        }

        $subtahun = Carbon::now()->subYears(1)->year;

        if (request()->get('subtahun') != null) {
            $subtahun = request()->get('subtahun');
        }

        // for loop tahun dan subtahun
        $listtahun = [];
        $listnilai = [];

        $result = [];
        $no = 0;
        foreach ($data as $key => $value) {
            for ($i = $subtahun; $i < $tahun + 1; $i++) {

                $listnilai[$key][$no++] = [
                    'nilai' => format_uang($value->hasSubElementTahun((int) $i)),
                    'legenda' => $value->hasLegenda((int) $i),
                    'satuan' => $value->satuan,
                    'tahun' => (int) $i
                ];
                // total nilai

            }
            $result[] = [
                'nama' => $value->nama,
                'satuan' => $value->satuan,
                'jenis' => $value->jenis,
                'group' => $value->group,
                'nilai' => $listnilai[$key]
            ];
        }

        // lenght listh tahun
        return $this->sendResponse($result, "sukses", 200, $no);
    }

     /**
     * Send CKAN.
     *
     * @param  \App\Models\Dinamis
     * @return \Illuminate\Http\Response
     */
    public function sendckan($id)
    {
        $this->ensureElementAccess($id);

        $element = Element::findOrFail($id);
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

        // 3. Susun payload lengkap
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
            'topik' => $element->group ?? $records[0]['urusan'] ?? 'Umum',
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

        // Tambahkan image_url ke unit jika ada
        if ($unitImageUrl) {
            $payload['unit']['image_url'] = $unitImageUrl;
        }

        // 4. Kirim ke CKAN (Hanya 1 kali request)
                $apiUrl = config('services.ckan.endpoint') . '/api/3/action/sismut_sync_dataset';

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.ckan.api_key'),
                    'Content-Type'  => 'application/json',
                ])->timeout(30)->post($apiUrl, $payload);

        $body = $response->json();

        if ($response->successful() && ($body['success'] ?? false)) {
            $action = $body['result']['action'] ?? 'disinkronkan';
            $message = "Dataset '{$element->nama}' berhasil {$action} ke Portal Satu Data CKAN.";
            return redirect()->back()->with('message', $message)->with('Class', 'success')->with('icon', 'success');
        }

        $errMsg = $body['error']['message'] ?? 'Gagal menghubungi server CKAN.';
        return redirect()->back()->with('message', "Gagal kirim: {$errMsg}")->with('Class', 'danger')->with('icon', 'error');
    }

    /**
     * Get sub-elements list for element CKAN sync (for AJAX sequential processing).
     *
     * @param  string  $id  Element ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendckanInit($id)
    {
        $this->ensureElementAccess($id);

        $element = Element::findOrFail($id);
        $unit = $element->hasUnit;

        $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
        $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

        $subElements = SubElement::where('element_id', $id)->orderBy('nama')->get();

        if ($subElements->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada sub-element di element ini.',
            ], 400);
        }

        $subElementsData = $subElements->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->nama,
                'kode' => $item->kode,
                'group' => $item->group ?? $element->nama,
                'keterangan' => $item->keterangan,
            ];
        })->values()->all();

        return response()->json([
            'success' => true,
            'element' => [
                'id' => $element->id,
                'nama' => $element->nama,
                'group' => $element->group ?? 'Umum',
                'keterangan' => $element->keterangan,
            ],
            'unit' => [
                'id' => $unit->id,
                'nama' => $unit->nama,
                'nama_singkat' => $unit->nama_singkat ?? $unit->nama,
            ],
            'subElements' => $subElementsData,
            'awal_tahun' => (int)$awalTahun,
            'akhir_tahun' => (int)$akhirTahun,
            'total_sub_elements' => count($subElementsData),
        ]);
    }

    /**
     * Send single sub-element for element CKAN sync (called via AJAX sequentially).
     *
     * @param  string  $id  Element ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendckanSubElement($id)
    {
        $this->ensureElementAccess($id);

        $element = Element::findOrFail($id);
        $unit = $element->hasUnit;

        $subElementId = request()->get('sub_element_id');
        $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
        $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

        $subElement = SubElement::where('element_id', $id)->where('id', $subElementId)->firstOrFail();

        // 1. Buat definisi fields (kolom)
        $fields = [
            ['id' => 'kode', 'type' => 'text'],
            ['id' => 'indikator', 'type' => 'text'],
            ['id' => 'satuan', 'type' => 'text'],
            ['id' => 'jenis', 'type' => 'text'],
            ['id' => 'urusan', 'type' => 'text'],
        ];

        // Year fields in ascending order (tahun awal -> tahun akhir)
        $yearFields = [];
        for ($thn = (int)$awalTahun; $thn <= (int)$akhirTahun; $thn++) {
            $yearFields[] = ['id' => (string)$thn, 'type' => 'numeric'];
        }
        // Ensure sorted by year ascending
        usort($yearFields, function($a, $b) {
            return (int)$a['id'] - (int)$b['id'];
        });
        $fields = array_merge($fields, $yearFields);

        // 2. Susun record untuk sub-element ini
        $records = [];
        $row = [
            'kode' => $subElement->kode ?? '',
            'indikator' => $subElement->nama,
            'satuan' => $subElement->satuan,
            'jenis' => $subElement->jenis,
            'urusan' => $subElement->group ?? $element->nama,
        ];

        for ($thn = (int)$awalTahun; $thn <= (int)$akhirTahun; $thn++) {
            $row[(string)$thn] = $subElement->hasSubElementTahun($thn);
        }

        $records[] = $row;

        $unitKode = Str::slug($unit->nama_singkat ?? $unit->nama);
        $unitImageUrl = null;
        if (isset($unit->image_url) && $unit->image_url) {
            $unitImageUrl = $unit->image_url;
        } elseif (isset($unit->logo_url) && $unit->logo_url) {
            $unitImageUrl = $unit->logo_url;
        } elseif ($unit->logo) {
            $unitImageUrl = asset('storage/unit/thumbnail/' . $unit->logo);
        }

        // 3. Susun payload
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

        // 4. Kirim ke CKAN
        $apiUrl = config('services.ckan.endpoint') . '/api/3/action/sismut_sync_dataset';
        $headers = [
            'Authorization' => 'Bearer ' . config('services.ckan.api_key'),
            'Content-Type'  => 'application/json',
        ];

        try {
            $response = Http::withHeaders($headers)->timeout(60)->post($apiUrl, $payload);
            $body = $response->json();

            if ($response->successful() && ($body['success'] ?? false)) {
                $action = $body['result']['action'] ?? 'disinkronkan';
                return response()->json([
                    'success' => true,
                    'sub_element' => $subElement->nama,
                    'status' => 'success',
                    'message' => "Berhasil {$action}",
                ]);
            }

            $errMsg = $body['error']['message'] ?? 'Gagal menghubungi server CKAN.';
            Log::error('Error send CKAN sub-element', [
                'element_id' => $element->id,
                'sub_element_id' => $subElement->id,
                'error' => $errMsg,
            ]);
            return response()->json([
                'success' => false,
                'sub_element' => $subElement->nama,
                'status' => 'failed',
                'message' => $errMsg,
            ]);

        } catch (\Throwable $th) {
            Log::error('Exception send CKAN sub-element', [
                'element_id' => $element->id,
                'sub_element_id' => $subElement->id,
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'sub_element' => $subElement->nama,
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function sendByUnit($unitId)
    {
        $unit = Unit::find($unitId);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Unit kerja tidak ditemukan.',
            ], 404);
        }

        $isAdministrator = $this->isGlobalAdministrator();
        if (!$isAdministrator && (string) auth()->user()->id_unit !== (string) $unit->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat mengirim data dari unit kerja sendiri.',
            ], 403);
        }

        $elements = Element::where('unit_id', $unit->id)->orderBy('nama')->get();

        if ($elements->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada element di unit ini.',
            ], 400);
        }

        $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
        $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

        // 1. Buat definisi fields (kolom) - sama untuk semua element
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

        $unitKode = Str::slug($unit->nama_singkat ?? $unit->nama);
        $unitImageUrl = null;
        if (isset($unit->image_url) && $unit->image_url) {
            $unitImageUrl = $unit->image_url;
        } elseif (isset($unit->logo_url) && $unit->logo_url) {
            $unitImageUrl = $unit->logo_url;
        } elseif ($unit->logo) {
            $unitImageUrl = asset('storage/unit/thumbnail/' . $unit->logo);
        }

        $apiUrl = config('services.ckan.endpoint') . '/api/3/action/sismut_sync_dataset';
        $headers = [
            'Authorization' => 'Bearer ' . config('services.ckan.api_key'),
            'Content-Type'  => 'application/json',
        ];

        $sent = 0;
        $failed = 0;
        $results = [];

        foreach ($elements as $element) {
            // Susun records untuk element ini
            $records = [];
            $subElements = SubElement::where('element_id', $element->id)->get();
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
                $results[] = [
                    'element' => $element->nama,
                    'status' => 'skipped',
                    'message' => 'Tidak ada sub-element',
                ];
                $failed++;
                continue;
            }

            // Susun payload (mirip UnitController)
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

            // Kirim ke CKAN
            try {
                $response = Http::withHeaders($headers)->timeout(60)->post($apiUrl, $payload);
                $body = $response->json();

                if ($response->successful() && ($body['success'] ?? false)) {
                    $action = $body['result']['action'] ?? 'disinkronkan';
                    $sent++;
                    $results[] = [
                        'element' => $element->nama,
                        'status' => 'success',
                        'message' => "Berhasil {$action}",
                    ];
                } else {
                    $errMsg = $body['error']['message'] ?? 'Gagal menghubungi server CKAN.';
                    $failed++;
                    $results[] = [
                        'element' => $element->nama,
                        'status' => 'failed',
                        'message' => $errMsg,
                    ];
                    Log::error('Error send CKAN element in sendByUnit', [
                        'unit_id' => $unit->id,
                        'element_id' => $element->id,
                        'error' => $errMsg,
                    ]);
                }
            } catch (\Throwable $th) {
                $failed++;
                $results[] = [
                    'element' => $element->nama,
                    'status' => 'error',
                    'message' => $th->getMessage(),
                ];
                Log::error('Exception send CKAN element in sendByUnit', [
                    'unit_id' => $unit->id,
                    'element_id' => $element->id,
                    'error' => $th->getMessage(),
                    'trace' => $th->getTraceAsString()
                ]);
            }
        }

        $class = $failed === 0 ? 'success' : ($sent > 0 ? 'warning' : 'danger');
        $message = sprintf(
            'Pengiriman unit %s selesai: %d element berhasil, %d element gagal.',
            $unit->nama,
            $sent,
            $failed
        );

        // Return JSON for AJAX
        if (request()->expectsJson() || request()->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => $failed === 0,
                'sent' => $sent,
                'failed' => $failed,
                'total' => $elements->count(),
                'message' => $message,
                'class' => $class,
                'results' => $results,
            ]);
        }

        return redirect()->route('element.index', ['unit_id' => $unit->id])
            ->with('message', $message)
            ->with('Class', $class);
    }

    /**
     * Get elements list for unit CKAN sync (for AJAX sequential processing).
     *
     * @param  int  $unitId
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendByUnitInit($unitId)
    {
        $unit = Unit::find($unitId);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Unit kerja tidak ditemukan.',
            ], 404);
        }

        $isAdministrator = $this->isGlobalAdministrator();
        if (!$isAdministrator && (string) auth()->user()->id_unit !== (string) $unit->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat mengirim data dari unit kerja sendiri.',
            ], 403);
        }

        $elements = Element::where('unit_id', $unit->id)->orderBy('nama')->get();

        if ($elements->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada element di unit ini.',
            ], 400);
        }

        $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
        $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

        $elementsData = $elements->map(function ($element) {
            return [
                'id' => $element->id,
                'nama' => $element->nama,
                'group' => $element->group ?? 'Umum',
                'keterangan' => $element->keterangan,
            ];
        })->values()->all();

        return response()->json([
            'success' => true,
            'unit' => [
                'id' => $unit->id,
                'nama' => $unit->nama,
                'nama_singkat' => $unit->nama_singkat ?? $unit->nama,
            ],
            'elements' => $elementsData,
            'awal_tahun' => (int)$awalTahun,
            'akhir_tahun' => (int)$akhirTahun,
            'total_elements' => count($elementsData),
        ]);
    }

    /**
     * Send single element for unit CKAN sync (called via AJAX sequentially).
     *
     * @param  int  $unitId
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendByUnitElement($unitId)
    {
        $unit = Unit::find($unitId);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Unit kerja tidak ditemukan.',
            ], 404);
        }

        $isAdministrator = $this->isGlobalAdministrator();
        if (!$isAdministrator && (string) auth()->user()->id_unit !== (string) $unit->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat mengirim data dari unit kerja sendiri.',
            ], 403);
        }

        $elementId = request()->get('element_id');
        $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
        $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

        $element = Element::where('unit_id', $unit->id)->where('id', $elementId)->firstOrFail();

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

        // 2. Susun records untuk element ini
        $records = [];
        $subElements = SubElement::where('element_id', $element->id)->get();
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
                'element' => $element->nama,
                'status' => 'skipped',
                'message' => 'Tidak ada sub-element',
            ]);
        }

        $unitKode = Str::slug($unit->nama_singkat ?? $unit->nama);
        $unitImageUrl = null;
        if (isset($unit->image_url) && $unit->image_url) {
            $unitImageUrl = $unit->image_url;
        } elseif (isset($unit->logo_url) && $unit->logo_url) {
            $unitImageUrl = $unit->logo_url;
        } elseif ($unit->logo) {
            $unitImageUrl = asset('storage/unit/thumbnail/' . $unit->logo);
        }

        // 3. Susun payload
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

        // 4. Kirim ke CKAN
        $apiUrl = config('services.ckan.endpoint') . '/api/3/action/sismut_sync_dataset';
        $headers = [
            'Authorization' => 'Bearer ' . config('services.ckan.api_key'),
            'Content-Type'  => 'application/json',
        ];

        try {
            $response = Http::withHeaders($headers)->timeout(60)->post($apiUrl, $payload);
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
            Log::error('Error send CKAN element in sendByUnit', [
                'unit_id' => $unit->id,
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
            Log::error('Exception send CKAN element in sendByUnit', [
                'unit_id' => $unit->id,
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

    public function sendCkanByUnit($unitId)
        {
            $unit = Unit::find($unitId);

            if (!$unit) {
                return redirect()->route('element.index')
                    ->with('message', 'Unit kerja tidak ditemukan.')
                    ->with('Class', 'danger');
            }

            $isAdministrator = $this->isGlobalAdministrator();
            if (!$isAdministrator && (string) auth()->user()->id_unit !== (string) $unit->id) {
                return redirect()->route('element.index', ['unit_id' => auth()->user()->id_unit])
                    ->with('message', 'Anda hanya dapat mengirim data dari unit kerja sendiri.')
                    ->with('Class', 'danger');
            }

            $elements = Element::where('unit_id', $unit->id)->orderBy('nama')->get();

            if ($elements->isEmpty()) {
                return redirect()->route('element.index', ['unit_id' => $unit->id])
                    ->with('message', 'Tidak ada element di unit ini.')
                    ->with('Class', 'warning');
            }

            $awalTahun = request()->get('awal_tahun', Carbon::now()->subYears(1)->year);
            $akhirTahun = request()->get('akhir_tahun', Carbon::now()->year);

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

            // 2. Susun records data dari semua element
            $records = [];
            foreach ($elements as $element) {
                $subElements = SubElement::where('element_id', $element->id)->get();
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
            }

            if (empty($records)) {
                return redirect()->route('element.index', ['unit_id' => $unit->id])
                    ->with('message', 'Tidak ada data sub-element untuk dikirim.')
                    ->with('Class', 'warning');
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

            // Gunakan element pertama sebagai representasi (atau buat gabungan)
            $firstElement = $elements->first();

            $payload = [
                'unit' => [
                    'kode' => $unitKode,
                    'nama' => $unit->nama,
                    'nama_singkat' => $unit->nama_singkat ?? $unit->nama,
                ],
                'topik' => $firstElement->group ?? 'Umum',
                'element' => [
                    'sismut_id' => $firstElement->id,
                    'nama' => $unit->nama . ' - ' . $firstElement->group ?? 'Data Gabungan',
                    'keterangan' => 'Data gabungan unit ' . $unit->nama,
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
                    $message = "Dataset unit '{$unit->nama}' berhasil {$action} ke Portal Satu Data CKAN.";
                    return redirect()->back()->with('message', $message)->with('Class', 'success')->with('icon', 'success');
                }

                $errMsg = $body['error']['message'] ?? 'Gagal menghubungi server CKAN.';
                return redirect()->back()->with('message', "Gagal kirim: {$errMsg}")->with('Class', 'danger')->with('icon', 'error');
            } catch (\Throwable $th) {
                Log::error('Error send CKAN by unit', [
                    'unit_id' => $unit->id,
                    'error' => $th->getMessage(),
                    'trace' => $th->getTraceAsString()
                ]);
                return redirect()->back()->with('message', 'Error: ' . $th->getMessage())->with('Class', 'danger')->with('icon', 'error');
            }
        }

    public function destroy($id)
    {
        $subElement = SubElement::find($id);

        if (!$subElement) {
            return redirect()->route($this->route . '.index')
                ->with('message', 'Sub Element tidak ditemukan')
                ->with('Class', 'danger');
        }

        $this->ensureElementAccess($subElement->element_id);
        $subElement->delete();

        return redirect()->route($this->route . '.index', ['element_id' => $subElement->element_id])
            ->with('message', 'Sub Element berhasil dihapus')
            ->with('Class', 'success');
    }

    private function ensureCkanPackage(Element $element, Unit $unit): bool
        {
            $headers = [
                'Authorization' => config('services.ckan.api_key'),
                'Content-Type' => 'application/json',
            ];
        $ownerOrg = Str::slug($unit->nama_singkat);
        $packageName = Str::slug($element->nama . $ownerOrg);
        $baseUrl = config('services.ckan.endpoint') . '/api/action/';

        try {
            $showResponse = Http::withHeaders($headers)->post($baseUrl . 'package_show', [
                'id' => $packageName,
            ]);
            $showBody = $showResponse->json();

            if ($showResponse->successful() && is_array($showBody) && ($showBody['success'] ?? false)) {
                return true;
            }

            $createResponse = Http::withHeaders($headers)->post($baseUrl . 'package_create', [
                'name' => $packageName,
                'title' => $element->nama,
                'aliases' => $element->nama,
                'notes' => $element->keterangan,
                'owner_org' => $ownerOrg,
            ]);
            $createBody = $createResponse->json();

            if ($createResponse->successful() && is_array($createBody) && ($createBody['success'] ?? false)) {
                return true;
            }

            Log::warning('Paket CKAN gagal dibuat atau ditemukan', [
                'element_id' => $element->id,
                'package' => $packageName,
                'response' => $createBody,
            ]);
        } catch (\Throwable $th) {
            Log::error('Error memastikan paket CKAN', [
                'element_id' => $element->id,
                'error' => $th->getMessage(),
            ]);
        }

        return false;
    }

    private function sendToCkan(int $elementId): bool
    {
        try {
            $query = $this->model()::query();
            $query = $query->where('element_id', $elementId);
            $data = $query->get();
            $checkElement = Element::find($elementId);

            if (!$checkElement) {
                Log::warning('Element tidak ditemukan untuk CKAN', ['element_id' => $elementId]);
                return false;
            }

            $tahun = Carbon::now()->year;
            if (request()->get('akhir_tahun') != null) {
                $tahun = request()->get('akhir_tahun');
            }

            $subtahun = Carbon::now()->subYears(1)->year;
            if (request()->get('awal_tahun') != null) {
                $subtahun = request()->get('awal_tahun');
            }

            $result = [];
            $no = 0;
            $listtahun = [];

            $listtahun[] = [
                'id' => 'nama',
            ];
            $listtahun[] = [
                'id' => 'satuan',
            ];
            $listtahun[] = [
                'id' => 'jenis',
            ];
            $listtahun[] = [
                'id' => 'group',
            ];

            foreach ($data as $key => $value) {
                $no++;

                for ($i = $subtahun; $i < $tahun + 1; $i++) {
                    $result[] = [
                        'nama' => $value->nama,
                        'satuan' => $value->satuan,
                        'jenis' => $value->jenis,
                        'group' => $value->group,
                        'tahun' => (int) $i,
                        'nilai' => $value->hasSubElementTahun((int) $i),
                    ];
                    $listtahun[] = [
                        'id' => (int) $i,
                    ];
                }
            }

            $listtahun = array_map("unserialize", array_unique(array_map("serialize", $listtahun)));

            $result = collect($result)->groupBy('nama')->map(function ($row) {
                return $row->reduce(function ($carry, $item) {
                    $carry['nama'] = $item['nama'];
                    $carry['satuan'] = $item['satuan'];
                    $carry['jenis'] = $item['jenis'];
                    $carry['group'] = $item['group'];

                    $carry[$item['tahun']] = $item['tahun'];
                    $carry[$item['tahun']] = $item['nilai'];

                    return $carry;
                }, []);
            })->values()->all();

            $result = collect($result)->sortBy('nama')->values()->all();

            $unit_id = $checkElement->unit_id;
            $unit = Unit::find($unit_id);

            if (!$unit) {
                Log::warning('Unit tidak ditemukan untuk CKAN', ['unit_id' => $unit_id]);
                return false;
            }

            $owner_org = Str::slug($unit->nama_singkat);
            $nama = Str::slug($checkElement->nama . $owner_org);
            $title = $checkElement->nama;

            $apiURL = config('services.ckan.endpoint') . '/api/action/datastore_create';

            $postInput = [
                'resource' => [
                    'package_id' => $nama,
                    'name' => $title . " " . "(" . $subtahun . " - " . $tahun . ")",
                    'format' => 'csv',
                ],
                'fields' => $listtahun,
                'records' => $result,
            ];

            Log::info('Post Input CKAN:', ['postInput' => $postInput]);

                        $headers = [
                            'Authorization' => config('services.ckan.api_key'),
                            'Content-Type' => 'application/json',
                        ];

            $response = Http::withHeaders($headers)->post($apiURL, $postInput);

            $responseBody = $response->json();

            Log::info('Response Body CKAN:', ['responseBody' => $responseBody]);

            if (!$response->successful() || !is_array($responseBody) || !($responseBody['success'] ?? false)) {
                Log::warning('Pengiriman ke CKAN gagal', [
                    'element_id' => $elementId,
                    'response' => $responseBody
                ]);
                return false;
            }

            if (isset($responseBody['result'])) {
                $resource_id = $responseBody['result']['resource_id'];
                $apiURLView = config('services.ckan.endpoint') . '/api/action/resource_view_create';
                $postInputView = [
                    'resource_id' => $resource_id,
                    'title' => 'Tabel ' . $title . " " . "(" . $subtahun . " - " . $tahun . ")",
                    "view_type" => "recline_view"
                ];
                $responseView = Http::withHeaders($headers)->post($apiURLView, $postInputView);
                $responseViewBody = json_decode($responseView->getBody(), true);
                Log::info('Resource View CKAN:', ['responseViewBody' => $responseViewBody]);
            }

            Log::info('Data berhasil dikirim ke CKAN', ['element_id' => $elementId]);
            return true;
        } catch (\Throwable $th) {
            Log::error('Error saat mengirim ke CKAN', [
                'element_id' => $elementId,
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            return false;
        }
    }

    public function model()
    {
        return new SubElement();
    }

    private function isGlobalAdministrator(): bool
    {
        $user = Auth::user();

        return $user && ($user->hasRole('superadmin') || $user->hasRole('admin'));
    }

    private function accessibleElement($elementId)
    {
        if (!$elementId) {
            return null;
        }

        $query = Element::where('id', $elementId);
        if (Auth::check() && !$this->isGlobalAdministrator()) {
            $unitId = Auth::user()->id_unit;
            if (!$unitId) {
                return null;
            }
            $query->where('unit_id', $unitId);
        }

        return $query->first();
    }

    private function ensureElementAccess($elementId): void
    {
        if (!$this->accessibleElement($elementId)) {
            abort(403, 'Anda hanya dapat mengakses data dari unit kerja sendiri.');
        }
    }

    protected function normalizeLokasiData($rows)
    {
        if (!is_array($rows)) {
            return null;
        }

        $normalized = collect($rows)->map(function ($row) {
            $field = isset($row['field']) ? trim($row['field']) : '';
            $value = isset($row['value']) ? trim($row['value']) : '';

            return [
                'field' => $field,
                'value' => $value,
            ];
        })->filter(function ($row) {
            return $row['field'] !== '' || $row['value'] !== '';
        })->values()->all();

        return empty($normalized) ? null : $normalized;
    }
}
