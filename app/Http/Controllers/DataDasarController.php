<?php

namespace App\Http\Controllers;

use App\Models\Element;
use App\Models\Group;
use App\Models\JenisData;
use App\Models\Unit;
use Illuminate\Http\Request;

class DataDasarController extends Controller
{
    public function jenisDataIndex()
    {
        $dataGroup = JenisData::withCount('hasElement')
            ->orderBy('nama')
            ->get();

        return view('data-dasar.list', [
            'title' => 'Daftar jenis data',
            'activeType' => 'jenis-data',
            'pageTitle' => 'Daftar jenis data',
            'pageDescription' => 'Jelajahi jenis data sektoral dan element data yang tersedia pada setiap jenis data.',
            'dataGroup' => $dataGroup,
            'dataUnitAll' => collect(),
        ]);
    }

    public function unitIndex()
    {
        $dataUnitAll = Unit::with('hasJenisUnit')
            ->withCount('hasElement')
            ->orderBy('nama')
            ->get();

        return view('data-dasar.list', [
            'title' => 'Daftar unit kerja',
            'activeType' => 'unit',
            'pageTitle' => 'Daftar unit kerja',
            'pageDescription' => 'Temukan unit kerja penyedia data beserta jumlah element data yang terhubung.',
            'dataGroup' => collect(),
            'dataUnitAll' => $dataUnitAll,
        ]);
    }

    public function urusan(Request $request, string $urusan)
    {
        $jenisData = JenisData::find($urusan);
        if ($jenisData) {
            $elements = $this->elementsQuery($request)->where('jenis_data_id', $jenisData->id)->get();

            return $this->renderDetail(
                $request,
                'jenis_data',
                $jenisData,
                $elements,
                'Urusan'
            );
        }

        $group = Group::findOrFail($urusan);
        $elements = $this->elementsQuery($request)->where('group_id', $group->id)->get();

        return $this->renderDetail(
            $request,
            'urusan',
            $group,
            $elements,
            'Urusan'
        );
    }

    public function group(Request $request, Group $group)
    {
        $elements = $this->elementsQuery($request)->where('group_id', $group->id)->get();

        return $this->renderDetail(
            $request,
            'urusan',
            $group,
            $elements,
            'Urusan'
        );
    }

    public function jenisData(Request $request, JenisData $jenisData)
    {
        $elements = $this->elementsQuery($request)->where('jenis_data_id', $jenisData->id)->get();

        return $this->renderDetail(
            $request,
            'jenis_data',
            $jenisData,
            $elements,
            'Urusan'
        );
    }

    public function unit(Request $request, Unit $unit)
    {
        $elements = $this->elementsQuery($request)->where('unit_id', $unit->id)->get();

        return $this->renderDetail(
            $request,
            'unit',
            $unit,
            $elements,
            'Unit kerja'
        );
    }

    private function elementsQuery(Request $request)
    {
        return Element::query()
            ->with(['hasUnit', 'hasGroup', 'hasJenisData'])
            ->withCount('hasSubElement')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->input('q'));

                $query->where(function ($nestedQuery) use ($keyword) {
                    $nestedQuery->where('nama', 'like', '%' . $keyword . '%')
                        ->orWhere('kode', 'like', '%' . $keyword . '%');
                });
            })
            ->orderBy('nama');
    }

    private function renderDetail(Request $request, string $type, $record, $elements, string $label)
    {
        $sections = $elements->groupBy('group_id')->map(function ($items) {
            $first = $items->first();
            $group = $first ? $first->hasGroup : null;

            return [
                'id' => $group->id ?? 'without-group',
                'name' => $group->nama ?? 'Urusan belum ditentukan',
                'code' => $group->kode ?? null,
                'color' => $group->warna ?? '#0f766e',
                'items' => $items,
            ];
        })->values();

        $totalSubElements = (int) $elements->sum('has_sub_element_count');
        $totalUnits = $elements->pluck('unit_id')->filter()->unique()->count();
        $totalGroups = $elements->pluck('group_id')->filter()->unique()->count();
        $accent = $type !== 'unit'
            ? ($record->warna ?: '#0f766e')
            : ($record->jenis_unit_warna ?: '#0f766e');

        return view('data-dasar.show', [
            'title' => $record->nama,
            'type' => $type,
            'label' => $label,
            'record' => $record,
            'elements' => $elements,
            'sections' => $sections,
            'totalElements' => $elements->count(),
            'totalSubElements' => $totalSubElements,
            'totalUnits' => $totalUnits,
            'totalGroups' => $totalGroups,
            'accent' => $accent,
            'query' => $request->input('q', ''),
        ]);
    }
}
