<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('province')
            ->latest()
            ->paginate(15);

        $totalUsers    = User::count();
        $activeUsers   = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        $newThisMonth  = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('modules.settings.users.index', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'newThisMonth'
        ));
    }

    public function create()
    {
        $provinces = Province::orderBy('province')->get();

        return view('modules.settings.users.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'    => ['required', 'confirmed', Password::min(8)],
            'province_id' => ['nullable', 'exists:provinces,id'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($validated['password']),
            'province_id' => $validated['province_id'] ?? null,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('settings.user-roles.index')
            ->with('success', 'Utilizador criado com sucesso.');
    }

    public function show(string $id)
    {
        $user = User::with(['province', 'roles'])->findOrFail($id);

        return view('modules.settings.users.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user      = User::findOrFail($id);
        $provinces = Province::orderBy('province')->get();

        return view('modules.settings.users.edit', compact('user', 'provinces'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', "unique:users,email,{$id}"],
            'password'    => ['nullable', 'confirmed', Password::min(8)],
            'province_id' => ['nullable', 'exists:provinces,id'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data = [
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'province_id' => $validated['province_id'] ?? null,
            'is_active'   => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('settings.user-roles.users.index')
            ->with('success', 'Utilizador atualizado com sucesso.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()
                ->back()
                ->with('error', 'Não podes eliminar a tua própria conta.');
        }

        $user->delete();

        return redirect()
            ->route('settings.user-roles.users.index')
            ->with('success', 'Utilizador eliminado com sucesso.');
    }
}
