<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Municipality;
use Illuminate\Http\Request;

class CommuneController extends Controller
{
    /**
     * LISTAR COMUNAS
     * - /communes (todas)
     * - /municipalities/{municipality}/communes (filtrado)
     */
    public function index(Request $request, Municipality $municipality = null)
    {
        $query = Commune::with('municipality');

        /**
         * 🔥 FILTRO POR MUNICÍPIO (modo nested)
         */
        if ($municipality) {
            $query->where('municipality_id', $municipality->id);
        }

        /**
         * 🔍 SEARCH
         */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        /**
         * 🏷️ LEGACY FILTER
         */
        if ($request->filled('legacy')) {
            if ($request->legacy === 'with') {
                $query->where('old', true);
            }

            if ($request->legacy === 'without') {
                $query->where('old', false);
            }
        }

        /**
         * 📊 SORTING
         */
        match ($request->get('sort', 'newest')) {
            'oldest'    => $query->oldest(),
            'name_asc'  => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            'code_asc'  => $query->orderBy('code', 'asc'),
            'code_desc' => $query->orderBy('code', 'desc'),
            default     => $query->latest(),
        };

        /**
         * 📌 KPIs
         */
        $kpiBase = $municipality
            ? Commune::where('municipality_id', $municipality->id)
            : Commune::query();

        $totalCommunes = (clone $kpiBase)->count();

        $newThisMonth = (clone $kpiBase)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $recentlyUpdated = (clone $kpiBase)
            ->where('updated_at', '>=', now()->subDays(7))
            ->count();

        $oldCommunes = (clone $kpiBase)
            ->where('old', true)
            ->count();

        /**
         * 📄 PAGINATION
         */
        $communes = $query->paginate(10)->withQueryString();

        /**
         * 📍 AUX DATA
         */
        $municipalities = Municipality::orderBy('name')->get();

        return view('modules.provinces.municipies.comunes.index', compact(
            'communes',
            'municipalities',
            'municipality',
            'totalCommunes',
            'newThisMonth',
            'recentlyUpdated',
            'oldCommunes'
        ));
    }

    /**
     * CREATE FORM
     */
    public function create(Municipality $municipality = null)
    {
        $municipalities = Municipality::orderBy('name')->get();

        return view('modules.provinces.communes.create', compact(
            'municipalities',
            'municipality'
        ));
    }

    /**
     * STORE
     */
    public function store(Request $request, Municipality $municipality = null)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'code'            => 'nullable|string|max:50|unique:communes,code',
            'old'             => 'boolean',
            'municipality_id' => 'required|exists:municipalities,id',
        ]);

        $validated['old'] = $request->boolean('old');

        if ($municipality) {
            $validated['municipality_id'] = $municipality->id;
        }

        Commune::create($validated);

        return redirect()->route('communes.index')
            ->with('success', 'Comuna criada com sucesso.');
    }

    /**
     * SHOW
     */
    public function show(Municipality $municipality = null, string $id)
    {
        $commune = Commune::with('municipality')->findOrFail($id);

        return view('modules.provinces.communes.show', compact(
            'commune',
            'municipality'
        ));
    }

    /**
     * EDIT
     */
    public function edit(Municipality $municipality = null, string $id)
    {
        $commune = Commune::findOrFail($id);
        $municipalities = Municipality::orderBy('name')->get();

        return view('modules.provinces.communes.edit', compact(
            'commune',
            'municipalities',
            'municipality'
        ));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Municipality $municipality = null, string $id)
    {
        $commune = Commune::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'code'            => 'nullable|string|max:50|unique:communes,code,' . $commune->id,
            'old'             => 'boolean',
            'municipality_id' => 'required|exists:municipalities,id',
        ]);

        $validated['old'] = $request->boolean('old');

        $commune->update($validated);

        return redirect()->route('communes.index')
            ->with('success', 'Comuna actualizada com sucesso.');
    }

    /**
     * DELETE
     */
    public function destroy(Municipality $municipality = null, string $id)
    {
        $commune = Commune::findOrFail($id);
        $commune->delete();

        return redirect()->route('communes.index')
            ->with('success', 'Comuna eliminada com sucesso.');
    }
}
