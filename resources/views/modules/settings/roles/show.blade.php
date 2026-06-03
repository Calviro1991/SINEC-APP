@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="card shadow-sm border-0">

            <div class="card-header">
                <h4>
                    Detalhes da Role
                </h4>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label class="fw-bold">
                        Nome
                    </label>

                    <div>
                        {{ $role->name }}
                    </div>

                </div>

                <div class="mb-3">

                    <label class="fw-bold">
                        Descrição
                    </label>

                    <div>
                        {{ $role->description }}
                    </div>

                </div>

                <div class="mb-3">

                    <label class="fw-bold">
                        Permissões
                    </label>

                    <div>

                        @forelse($role->permissions as $permission)
                            <span class="badge bg-success">
                                {{ $permission->name }}
                            </span>

                        @empty

                            <span class="text-muted">
                                Sem permissões atribuídas
                            </span>
                        @endforelse

                    </div>

                </div>

                <a href="{{ route('settings.roles.index') }}" class="btn btn-secondary">

                    Voltar

                </a>

            </div>

        </div>

    </div>
@endsection
