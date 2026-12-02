<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Element;
use App\Models\Gallery;
use App\Models\Group;
use App\Models\Infografik;
use App\Models\JenisData;
use App\Models\JenisUnit;
use App\Models\KategoriInfografik;
use App\Models\Legenda;
use App\Models\Satuan;
use App\Models\SubElement;
use App\Models\SubElementTahun;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    /**
     * Public models that are safe to search. Authentication and operational
     * models are intentionally not included here.
     */
    private function searchableModels(): array
    {
        return [
            'infografik' => [
                'model' => Infografik::class,
                'label' => 'Infografik',
                'icon' => 'fa-chart-pie',
                'columns' => ['judul', 'slug', 'isi_infografik'],
            ],
            'element' => [
                'model' => Element::class,
                'label' => 'Element Data',
                'icon' => 'fa-database',
                'columns' => ['kode', 'nama', 'keterangan', 'dokumentasi'],
            ],
            'sub_element' => [
                'model' => SubElement::class,
                'label' => 'Sub Element',
                'icon' => 'fa-list-ul',
                'columns' => ['kode', 'nama', 'keterangan', 'sumber_data', 'metode_perhitungan'],
            ],
            'unit' => [
                'model' => Unit::class,
                'label' => 'Unit Kerja',
                'icon' => 'fa-building',
                'columns' => ['nama', 'nama_singkat', 'keterangan', 'alamat', 'email'],
            ],
            'urusan' => [
                'model' => Group::class,
                'label' => 'Urusan',
                'icon' => 'fa-layer-group',
                'columns' => ['kode', 'nama', 'keterangan', 'dokumentasi'],
            ],
            'jenis_data' => [
                'model' => JenisData::class,
                'label' => 'Jenis Data',
                'icon' => 'fa-tags',
                'columns' => ['nama', 'keterangan'],
            ],
            'jenis_unit' => [
                'model' => JenisUnit::class,
                'label' => 'Jenis Unit',
                'icon' => 'fa-sitemap',
                'columns' => ['nama', 'keterangan'],
            ],
            'kategori_infografik' => [
                'model' => KategoriInfografik::class,
                'label' => 'Kategori Infografik',
                'icon' => 'fa-folder-open',
                'columns' => ['nama', 'slug'],
            ],
            'satuan' => [
                'model' => Satuan::class,
                'label' => 'Satuan',
                'icon' => 'fa-ruler-horizontal',
                'columns' => ['nama'],
            ],
            'legenda' => [
                'model' => Legenda::class,
                'label' => 'Legenda',
                'icon' => 'fa-palette',
                'columns' => ['nama', 'keterangan'],
            ],
            'gallery' => [
                'model' => Gallery::class,
                'label' => 'Galeri',
                'icon' => 'fa-images',
                'columns' => ['nama', 'deskripsi', 'gambar'],
            ],
            'banner' => [
                'model' => Banner::class,
                'label' => 'Banner',
                'icon' => 'fa-image',
                'columns' => ['nama', 'banner'],
            ],
            'nilai_data' => [
                'model' => SubElementTahun::class,
                'label' => 'Nilai Data',
                'icon' => 'fa-calendar-alt',
                'columns' => ['tahun', 'nilai'],
            ],
        ];
    }

    public function index(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        $selectedType = $request->get('type');
        $definitions = $this->searchableModels();
        $results = collect();

        if ($query !== '') {
            $activeDefinitions = $selectedType && isset($definitions[$selectedType])
                ? [$selectedType => $definitions[$selectedType]]
                : $definitions;

            foreach ($activeDefinitions as $type => $definition) {
                $model = new $definition['model'];
                $items = $model->newQuery()
                    ->where(function ($builder) use ($definition, $query) {
                        foreach ($definition['columns'] as $column) {
                            $builder->orWhere($column, 'like', '%' . $query . '%');
                        }
                    })
                    ->latest()
                    ->limit(15)
                    ->get();

                foreach ($items as $item) {
                    $results->push($this->formatResult($type, $definition, $item, $query));
                }
            }

            $results = $results->sortByDesc('date')->values()->take(100);
        }

        return view('search.index', [
            'title' => 'Pencarian Data',
            'query' => $query,
            'selectedType' => $selectedType,
            'models' => $definitions,
            'results' => $results,
        ]);
    }

    private function formatResult(string $type, array $definition, $item, string $query): array
    {
        $title = $item->judul ?? $item->nama ?? $item->kode ?? 'Data';
        $description = $item->isi_infografik
            ?? $item->keterangan
            ?? $item->deskripsi
            ?? $item->sumber_data
            ?? null;

        $url = route('search', ['q' => $query, 'type' => $type]);

        if ($type === 'infografik' && !empty($item->slug)) {
            $url = route('infografik.detail', $item->slug);
        } elseif ($type === 'element') {
            $url = route('kategorielement', ['element_id' => $item->id]);
        } elseif ($type === 'sub_element' && !empty($item->element_id)) {
            $url = route('kategorielement', ['element_id' => $item->element_id]);
        } elseif ($type === 'unit') {
            $url = route('element.index', ['unit_id' => $item->id]);
        } elseif ($type === 'urusan') {
            $url = route('data-dasar.group', $item->id);
        }

        return [
            'type' => $type,
            'label' => $definition['label'],
            'icon' => $definition['icon'],
            'title' => Str::limit((string) $title, 110),
            'description' => Str::limit(strip_tags((string) $description), 150),
            'url' => $url,
            'date' => optional($item->updated_at ?? $item->created_at)->timestamp ?? 0,
            'date_label' => optional($item->updated_at ?? $item->created_at)->translatedFormat('d M Y'),
        ];
    }
}
