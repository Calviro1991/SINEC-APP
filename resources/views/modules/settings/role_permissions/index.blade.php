@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2>Role Permissions</h2>
                <p class="text-muted mb-0">
                    Gestão das permissões atribuídas às roles
                </p>
            </div>

        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Descrição</th>
                            <th>Permissões</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($roles as $role)
                            <tr>

                                <td>
                                    <strong>{{ $role->name }}</strong>
                                </td>

                                <td>
                                    {{ $role->description }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $role->permissions->count() }}
                                    </span>
                                </td>

                                <td>

                                    <a href="{{ route('settings.role-permissions.show', $role) }}"
                                        class="btn btn-sm btn-info">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                    <a href="{{ route('settings.role-permissions.edit', $role) }}"
                                        class="btn btn-sm btn-warning">

                                        <i class="fas fa-key"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center">

                                    Nenhuma role encontrada.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
