<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Group;
use App\Models\JenisUnit;
use App\Models\JenisData;
use App\Models\Unit;
use App\Models\SubElementTahun;
use App\Models\KategoriInfografik;
use App\Models\Infografik;
use App\Models\Element;
use App\Models\PageVisit;
use App\Services\CkanService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

    private CkanService $ckanService;

    public function __construct(CkanService $ckanService)
    {
        $this->ckanService = $ckanService;
    }

    public function index()
    {
        $title = "Dashboard";

        $anggota = 0;
        $pegawai = 0;
        $rapat = 0;
        $jenisRapat = 0;

        $tahun = (int) (SubElementTahun::query()
            ->whereNotNull('tahun')
            ->max('tahun') ?: Carbon::now()->year);

        $dataJenisUnit = JenisUnit::withCount('hasUnit')->get();
        foreach ($dataJenisUnit as $jenisUnit) {
            $jenisUnit->setAttribute('total', $jenisUnit->has_unit_count);
        }

        $dataUnit = Unit::withCount('hasElement')
            ->orderBy('updated_at', 'desc')
            ->limit(7)
            ->get();

        $totalUnit = Unit::count();
        $totalElement = Element::count();
        $totalInfografik = Infografik::count();

        $unitIds = $dataUnit->pluck('id')->toArray();
        $nilaiTerakhir = [];
        if (!empty($unitIds)) {
            $nilaiTerakhirData = DB::table('sub_element_tahun')
                ->select('element.unit_id', 'sub_element_tahun.nilai', 'sub_element_tahun.updated_at')
                ->join('sub_element', 'sub_element_tahun.sub_element_id', '=', 'sub_element.id')
                ->join('element', 'sub_element.element_id', '=', 'element.id')
                ->whereIn('element.unit_id', $unitIds)
                ->get()
                ->groupBy('unit_id')
                ->map(function ($items) {
                    return $items->sortByDesc('updated_at')->first()->nilai ?? 0;
                })
                ->toArray();

            $nilaiTerakhir = $nilaiTerakhirData;
        }

        foreach ($dataUnit as $unit) {
            $unit->setAttribute('total_element', $unit->has_element_count);
            $unit->setAttribute('nilai_terakhir', $nilaiTerakhir[$unit->id] ?? 0);
        }

        $dataGroup = JenisData::orderBy('nama')->get();
        foreach ($dataGroup as $jenisData) {
            $jenisData->setAttribute(
                'public_element_count',
                Element::where('jenis_data_id', $jenisData->id)->count()
            );
        }
        $dataGroupsForChart = Group::orderBy('nama')->get();
        $dataGroupsForChart->each(function ($group) {
            $group->element_count = Element::where('group_id', $group->id)->count();
        });
        $groupIds = $dataGroupsForChart->pluck('id')->toArray();

        $dataUnitAll = Unit::with(['hasJenisUnit'])
            ->withCount('hasElement')
            ->orderBy('nama')
            ->get();

        $unitFilledMap = [];
        $grafikGroup = [];
        $allUnitsData = [];
        $unitIds = $dataUnitAll->pluck('id')->toArray();
        if (!empty($unitIds)) {
            $filledCounts = SubElementTahun::select(
                'unit.id as unit_id',
                DB::raw('COUNT(DISTINCT sub_element.id) as total_filled')
            )
                ->join('sub_element', 'sub_element_tahun.sub_element_id', '=', 'sub_element.id')
                ->join('element', 'sub_element.element_id', '=', 'element.id')
                ->join('unit', 'element.unit_id', '=', 'unit.id')
                ->whereIn('unit.id', $unitIds)
                ->groupBy('unit.id')
                ->get()
                ->keyBy('unit_id');

            foreach ($dataUnitAll as $unit) {
                $filled = $filledCounts->get($unit->id);
                $unit->total_filled = $filled ? (int) $filled->total_filled : 0;
            }
            $topUnits = SubElementTahun::select(
                'unit.id as unit_id',
                'unit.nama_singkat as unit_nama',
                'unit.nama as unit_nama_full',
                DB::raw('COUNT(DISTINCT sub_element.id) as total_filled')
            )
                ->join('sub_element', 'sub_element_tahun.sub_element_id', '=', 'sub_element.id')
                ->join('element', 'sub_element.element_id', '=', 'element.id')
                ->join('unit', 'element.unit_id', '=', 'unit.id')
                ->whereIn('unit.id', $unitIds)
                ->groupBy('unit.id', 'unit.nama_singkat', 'unit.nama')
                ->orderByDesc('total_filled')
                ->limit(10)
                ->get();

            foreach ($topUnits as $unit) {
                $grafikGroup[] = [
                    'country' => $unit->unit_nama ?: $unit->unit_nama_full,
                    'visits' => (int) $unit->total_filled,
                ];
            }

            // Get ALL units for the list (sorted by count desc)
            $allUnits = SubElementTahun::select(
                'unit.id as unit_id',
                'unit.nama_singkat as unit_nama',
                'unit.nama as unit_nama_full',
                DB::raw('COUNT(DISTINCT sub_element.id) as total_filled')
            )
                ->join('sub_element', 'sub_element_tahun.sub_element_id', '=', 'sub_element.id')
                ->join('element', 'sub_element.element_id', '=', 'element.id')
                ->join('unit', 'element.unit_id', '=', 'unit.id')
                ->whereIn('unit.id', $unitIds)
                ->groupBy('unit.id', 'unit.nama_singkat', 'unit.nama')
                ->orderByDesc('total_filled')
                ->get();

            $rank = 1;
            foreach ($allUnits as $unit) {
                $allUnitsData[] = [
                    'rank' => $rank++,
                    'nama' => $unit->unit_nama ?: $unit->unit_nama_full,
                    'total' => (int) $unit->total_filled,
                ];
            }
        }

        $aduanCount = 0;
        $pekerjaanCount = 0;
        $rekananCount = 0;

        $sismutVisitorTotals = PageVisit::getTotals(['daily', 'monthly', 'yearly']);

        $sismutChartData = collect([
            'daily' => 'Harian',
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
        ])->map(function ($label, $key) use ($sismutVisitorTotals) {
            return [
                'period' => $label,
                'visitors' => (float) ($sismutVisitorTotals[$key] ?? 0),
            ];
        })->values()->all();

        $ckanVisitors = $this->ckanService->getVisitorStats();
        $ckanVisitorTotals = collect($ckanVisitors)->map(function ($items) {
            return optional($items)->sum('count') ?? 0;
        })->all();

        $ckanChartData = collect([
            'daily' => 'Harian',
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
        ])->map(function ($label, $key) use ($ckanVisitorTotals) {
            return [
                'period' => $label,
                'visitors' => (float) ($ckanVisitorTotals[$key] ?? 0),
            ];
        })->values()->all();

        $tahunGrafik = $tahun;

        $imageBanner = '';
        $banner = Banner::inRandomOrder()->first();
        if ($banner && $banner->banner) {
            $imageBanner = $banner->banner;
        }

        $kategoriInfografik = KategoriInfografik::with(['infografik' => function ($query) {
            $query->with('thumbnail')->orderBy('created_at', 'desc')->limit(6);
        }])->get();

        $infografikTerbaru = Infografik::with(['kategoriInfografik'])
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('home.index', compact(
            'title',
            'pegawai',
            'pekerjaanCount',
            'grafikGroup',
            'allUnitsData',
            'rekananCount',
            'dataUnit',
            'dataUnitAll',
            'dataGroup',
            'dataJenisUnit',
            'anggota',
            'aduanCount',
            'rapat',
            'jenisRapat',
            'ckanVisitors',
            'ckanVisitorTotals',
            'ckanChartData',
            'sismutChartData',
            'tahunGrafik',
            'imageBanner',
            'kategoriInfografik',
            'infografikTerbaru',
            'totalUnit',
            'totalElement',
            'totalInfografik',
            'dataGroupsForChart'
        ));
    }
}
