@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Roles</h2>
                <p class="text-muted mb-0">
                    Gestão dos perfis de acesso do sistema
                </p>
            </div>

            <a href="{{ route('settings.roles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Nova Role
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Permissões</th>
                            <th width="180">Ações</th>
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

                                    <a href="{{ route('settings.roles.show', $role) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('settings.roles.edit', $role) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('settings.roles.destroy', $role) }}" method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Tem certeza?')" class="btn btn-sm btn-danger">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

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

                {{ $roles->links() }}

            </div>
        </div>

    </div>
@endsection
