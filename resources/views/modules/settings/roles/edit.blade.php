@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header">
                <h4 class="mb-0">
                    Editar Role
                </h4>
            </div>

            <div class="card-body">

                <form action="{{ route('settings.roles.update', $role) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('modules.settings.roles.partials.form')

                    <div class="mt-3">

                        <button class="btn btn-primary">

                            Actualizar

                        </button>

                        <a href="{{ route('settings.roles.index') }}" class="btn btn-secondary">

                            Cancelar

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection
