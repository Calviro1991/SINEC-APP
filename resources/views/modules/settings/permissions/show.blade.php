@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header">

                <h4 class="mb-0">
                    Detalhes da Permission
                </h4>

            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label class="fw-bold">
                        Nome
                    </label>

                    <div>
                        {{ $permission->name }}
                    </div>

                </div>

                <div class="mb-3">

                    <label class="fw-bold">
                        Descrição
                    </label>

                    <div>
                        {{ $permission->description }}
                    </div>

                </div>

                <div class="mb-3">

                    <label class="fw-bold">
                        Guard
                    </label>

                    <div>
                        {{ $permission->guard_name }}
                    </div>

                </div>

                <a href="{{ route('settings.permissions.index') }}" class="btn btn-secondary">

                    Voltar

                </a>

            </div>

        </div>

    </div>
@endsection
