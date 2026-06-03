<?php

namespace App\Http\Controllers;

use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Province::query();

        /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('province', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('code_province', 'like', "%{$search}%");
            });
        }

        /*
    |--------------------------------------------------------------------------
    | LEGACY FILTER
    |--------------------------------------------------------------------------
    */
        if ($request->legacy == 'with') {

            $query->where('old', 1);
        } elseif ($request->legacy == 'without') {

            $query->where('old', 0);
        }

        /*
    |--------------------------------------------------------------------------
    | CREATED FILTER
    |--------------------------------------------------------------------------
    */
        if ($request->created) {

            match ($request->created) {

                'today' => $query->whereDate('created_at', today()),

                'week' => $query->whereBetween(
                    'created_at',
                    [now()->startOfWeek(), now()->endOfWeek()]
                ),

                'month' => $query->whereMonth(
                    'created_at',
                    now()->month
                ),

                'year' => $query->whereYear(
                    'created_at',
                    now()->year
                ),

                default => null
            };
        }

        /*
    |--------------------------------------------------------------------------
    | UPDATED FILTER
    |--------------------------------------------------------------------------
    */
        if ($request->updated) {

            match ($request->updated) {

                'today' => $query->whereDate('updated_at', today()),

                'week' => $query->whereBetween(
                    'updated_at',
                    [now()->startOfWeek(), now()->endOfWeek()]
                ),

                'month' => $query->whereMonth(
                    'updated_at',
                    now()->month
                ),

                'year' => $query->whereYear(
                    'updated_at',
                    now()->year
                ),

                default => null
            };
        }

        /*
    |--------------------------------------------------------------------------
    | SORT
    |--------------------------------------------------------------------------
    */
        switch ($request->sort) {

            case 'oldest':
                $query->oldest();
                break;

            case 'updated':
                $query->orderByDesc('updated_at');
                break;

            case 'name_asc':
                $query->orderBy('province');
                break;

            case 'name_desc':
                $query->orderByDesc('province');
                break;

            case 'code_asc':
                $query->orderBy('code_province');
                break;

            case 'code_desc':
                $query->orderByDesc('code_province');
                break;

            default:
                $query->latest();
                break;
        }

        /*
    |--------------------------------------------------------------------------
    | DATA
    |--------------------------------------------------------------------------
    */
        $provinces = $query
            ->paginate(10)
            ->withQueryString();

        /*
    |--------------------------------------------------------------------------
    | KPI CARDS
    |--------------------------------------------------------------------------
    */
        $totalProvinces = Province::count();

        $newThisMonth = Province::whereMonth(
            'created_at',
            now()->month
        )->count();

        $recentlyUpdated = Province::where(
            'updated_at',
            '>=',
            now()->subDays(7)
        )->count();

        $oldProvinces = Province::where('old', 1)->count();

        return view('modules.provinces.index', compact(
            'provinces',
            'totalProvinces',
            'newThisMonth',
            'recentlyUpdated',
            'oldProvinces'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('modules.provinces.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'province' => 'required|max:255',
            'description' => 'nullable',
            'code_province' => 'required|unique:provinces,code_province',
            'old' => 'nullable'
        ]);

        Province::create([
            'province' => $request->province,
            'description' => $request->description,
            'code_province' => $request->code_province,
            'old' => $request->old ? 1 : 0,
        ]);

        return redirect()
            ->route('provinces.index')
            ->with('success', 'Província cadastrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $province = Province::findOrFail($id);

        return view('modules.provinces.show', compact('province'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $province = Province::findOrFail($id);

        return view('modules.provinces.edit', compact('province'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $province = Province::findOrFail($id);

        $request->validate([
            'province' => 'required|max:255',
            'description' => 'nullable',
            'code_province' => 'required|unique:provinces,code_province,' . $province->id,
            'old' => 'nullable'
        ]);

        $province->update([
            'province' => $request->province,
            'description' => $request->description,
            'code_province' => $request->code_province,
            'old' => $request->old ? 1 : 0,
        ]);

        return redirect()
            ->route('provinces.index')
            ->with('success', 'Província atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $province = Province::findOrFail($id);

        $province->delete();

        return redirect()
            ->route('provinces.index')
            ->with('success', 'Província removida com sucesso!');
    }
}
