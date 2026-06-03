<?php

namespace App\Http\Controllers;

use App\Models\Municipality;
use App\Models\Province;
use Illuminate\Http\Request;

class MunicipalityController extends Controller
{
    public function index(Request $request, $provinceId = null)
    {
        $province = $provinceId ? Province::findOrFail($provinceId) : null;

        $query = Municipality::with('province');

        /*
        |-----------------------------------
        | SCOPE POR PROVÍNCIA
        |-----------------------------------
        */
        if ($province) {
            $query->where('province_id', $province->id);
        }

        /*
        |-----------------------------------
        | SEARCH (agora com scope limpo)
        |-----------------------------------
        */
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        /*
        |-----------------------------------
        | PROVÍNCIA FILTER (quando global)
        |-----------------------------------
        */
        if (!$province && $request->filled('province')) {
            $query->where('province_id', $request->province);
        }

        /*
        |-----------------------------------
        | LEGACY FILTER
        |-----------------------------------
        */
        if ($request->filled('legacy')) {
            $query->when($request->legacy === 'with', fn($q) => $q->where('old', true))
                ->when($request->legacy === 'without', fn($q) => $q->where('old', false));
        }

        /*
        |-----------------------------------
        | SORT LIMPO
        |-----------------------------------
        */
        match ($request->get('sort', 'newest')) {
            'oldest'    => $query->oldest(),
            'updated'   => $query->orderBy('updated_at', 'desc'),
            'name_asc'  => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            'code_asc'  => $query->orderBy('code', 'asc'),
            'code_desc' => $query->orderBy('code', 'desc'),
            default     => $query->latest(),
        };

        /*
        |-----------------------------------
        | KPI BASE
        |-----------------------------------
        */
        $base = $province
            ? Municipality::where('province_id', $province->id)
            : Municipality::query();

        $totalMunicipalities = (clone $base)->count();

        $newThisMonth = (clone $base)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $recentlyUpdated = (clone $base)
            ->where('updated_at', '>=', now()->subDays(7))
            ->count();

        $oldMunicipalities = (clone $base)
            ->where('old', true)
            ->count();

        /*
        |-----------------------------------
        | RESULTADO
        |-----------------------------------
        */
        $municipalities = $query->paginate(15)->withQueryString();

        $provinces = Province::orderBy('province')->get();

        return view('modules.provinces.municipies.index', compact(
            'municipalities',
            'provinces',
            'province',
            'totalMunicipalities',
            'newThisMonth',
            'recentlyUpdated',
            'oldMunicipalities'
        ));
    }

    /*
    |-----------------------------------
    | CREATE
    |-----------------------------------
    */
    public function create($provinceId = null)
    {
        $province = $provinceId ? Province::findOrFail($provinceId) : null;
        $provinces = Province::orderBy('province')->get();

        return view('modules.provinces.municipies.create', compact('provinces', 'province'));
    }

    /*
    |-----------------------------------
    | STORE
    |-----------------------------------
    */
    public function store(Request $request, $provinceId = null)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50|unique:municipalities,code',
            'old'         => 'boolean',
            'province_id' => 'required|exists:provinces,id',
        ]);

        $validated['old'] = $request->boolean('old');

        if ($provinceId) {
            $validated['province_id'] = $provinceId;
        }

        Municipality::create($validated);

        return redirect()
            ->route($provinceId ? 'provinces.municipalities.index' : 'municipalities.index', $provinceId)
            ->with('success', 'Município criado com sucesso.');
    }

    /*
    |-----------------------------------
    | SHOW
    |-----------------------------------
    */
    public function show($provinceId = null, $id)
    {
        $municipality = Municipality::with('province')->findOrFail($id);

        return view('modules.provinces.municipies.show', compact('municipality'));
    }

    /*
    |-----------------------------------
    | EDIT
    |-----------------------------------
    */
    public function edit($provinceId = null, $id)
    {
        $municipality = Municipality::findOrFail($id);
        $provinces = Province::orderBy('province')->get();

        return view('modules.provinces.municipies.edit', compact('municipality', 'provinces'));
    }

    /*
    |-----------------------------------
    | UPDATE
    |-----------------------------------
    */
    public function update(Request $request, $provinceId = null, $id)
    {
        $municipality = Municipality::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50|unique:municipalities,code,' . $municipality->id,
            'old'         => 'boolean',
            'province_id' => 'required|exists:provinces,id',
        ]);

        $validated['old'] = $request->boolean('old');

        $municipality->update($validated);

        return redirect()
            ->route($provinceId ? 'provinces.municipalities.index' : 'municipalities.index', $provinceId)
            ->with('success', 'Município actualizado com sucesso.');
    }

    /*
    |-----------------------------------
    | DELETE
    |-----------------------------------
    */
    public function destroy($provinceId = null, $id)
    {
        Municipality::findOrFail($id)->delete();

        return redirect()
            ->route($provinceId ? 'provinces.municipalities.index' : 'municipalities.index', $provinceId)
            ->with('success', 'Município eliminado com sucesso.');
    }
}
