<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->paginate(10);

        return view('modules.settings.user_roles.index', compact('users'));
    }

    public function create()
    {
        $users = User::with('roles')->get();
        $roles = Role::all();

        return view('modules.settings.user_roles.create', compact('users', 'roles'));
    }
    public function show(string $id)
    {
        $user = User::with('roles')->findOrFail($id);

        return view('modules.settings.user_roles.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::all();

        return view('modules.settings.user_roles.edit', compact('user', 'roles'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        $user = User::findOrFail($id);

        $user->syncRoles($request->roles ?? []);

        return redirect()
            ->route('settings.user-roles.index')
            ->with('success', 'Roles atualizadas com sucesso!');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->syncRoles([]);

        return back()->with('success', 'Roles removidas com sucesso!');
    }
}
