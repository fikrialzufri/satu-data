<?php

namespace App\Http\Controllers;

use App\Traits\CrudTrait;
use App\Models\Group;
use App\Models\SubElement;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    use CrudTrait;

    public function __construct()
    {
        $this->route = 'group';
        $this->index = 'group';
        $this->title = 'Urusan';
        $this->sort = 'kode';
        $this->middleware('permission:view-' . $this->route, ['only' => ['index', 'show']]);
        $this->middleware('permission:create-' . $this->route, ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-' . $this->route, ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-' . $this->route, ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $title = 'Urusan';
        $route = $this->route;
        $searches = $this->configSearch();
        $search = trim((string) $request->get('nama', ''));
        $hasilSearch = ['nama' => $search];

        $query = Group::query()
            ->withCount('hasElement')
            ->selectSub(
                SubElement::query()
                    ->selectRaw('COUNT(*)')
                    ->join('element', 'sub_element.element_id', '=', 'element.id')
                    ->whereColumn('element.group_id', 'group.id')
                    ->whereNull('element.deleted_at'),
                'total_sub_element_count'
            );

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $data = $query->orderBy('kode')
            ->paginate(20)
            ->appends($request->query());

        return view('group.index', [
            'title' => $title,
            'route' => $route,
            'data' => $data,
            'searches' => $searches,
            'hasilSearch' => $hasilSearch,
            'button' => null,
            'tambah' => 'true',
            'upload' => 'false',
            'search' => ['nama' => $search],
            'export' => null,
            'configHeaders' => $this->configHeaders(),
        ]);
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
                'alias'    => 'Nama Urusan',
            ],
            [
                'name'    => 'warna',
                'input'    => 'warna',
                'alias'    => 'Warna',
            ],
            [
                'name'    => 'gambar',
                'input'    => 'image',
                'alias'    => 'Gambar',
            ],
        ];
    }
    public function configSearch()
    {
        return [
            [
                'name'    => 'nama',
                'input'    => 'text',
                'alias'    => 'Nama Urusan',
                'value'    => null
            ],
        ];
    }
    public function configForm()
    {

        return [
            [
                'name'    => 'kode',
                'input'    => 'text',
                'alias'    => 'Kode Urusan',
                'validasi'    => ['required', 'unique', 'min:1'],
            ],
            [
                'name'    => 'nama',
                'input'    => 'text',
                'alias'    => 'Nama Urusan',
                'validasi'    => ['required', 'unique', 'min:1'],
            ],
            [
                'name'    => 'warna',
                'input'    => 'warna',
                'alias'    => 'Warna',
                'default'    => '#006838',
                'validasi'    => ['required'],
            ],
            [
                'name'    => 'gambar',
                'input'    => 'image',
                'alias'    => 'Gambar (PNG)',
                'validasi'    => ['image', 'mimes:png,jpg,jpeg', 'max:2048'],
            ],
        ];
    }

    public function model()
    {
        return new Group();
    }
}
