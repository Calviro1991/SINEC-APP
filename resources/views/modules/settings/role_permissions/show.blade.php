@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header">

                <h4 class="mb-0">
                    Permissões da Role
                </h4>

            </div>

            <div class="card-body">

                <h5>
                    {{ $role->name }}
                </h5>

                <p class="text-muted">
                    {{ $role->description }}
                </p>

                <hr>

                <div class="row">

                    @forelse($role->permissions as $permission)
                        <div class="col-md-4 mb-2">

                            <span class="badge bg-success">

                                {{ $permission->name }}

                            </span>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-warning">

                                Esta role não possui permissões atribuídas.

                            </div>

                        </div>
                    @endforelse

                </div>

                <hr>

                <a href="{{ route('settings.role-permissions.index') }}" class="btn btn-secondary">

                    Voltar

                </a>

            </div>

        </div>

    </div>
@endsection
