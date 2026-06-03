@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2>Permissions</h2>
                <p class="text-muted mb-0">
                    Gestão das permissões do sistema
                </p>
            </div>

            <a href="{{ route('settings.permissions.create') }}" class="btn btn-primary">

                <i class="fas fa-plus"></i>
                Nova Permission

            </a>

        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th>Permission</th>
                            <th>Descrição</th>
                            <th width="180">Ações</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($permissions as $permission)
                            <tr>

                                <td>
                                    <strong>
                                        {{ $permission->name }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $permission->description }}
                                </td>

                                <td>

                                    <a href="{{ route('settings.permissions.show', $permission) }}"
                                        class="btn btn-sm btn-info">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                    <a href="{{ route('settings.permissions.edit', $permission) }}"
                                        class="btn btn-sm btn-warning">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <form action="{{ route('settings.permissions.destroy', $permission) }}" method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Tem certeza que deseja eliminar esta permission?')"
                                            class="btn btn-sm btn-danger">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center">

                                    Nenhuma permission encontrada.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

                {{ $permissions->links() }}

            </div>

        </div>

    </div>
@endsection
