@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header">

                <h4 class="mb-0">
                    Editar Permission
                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('settings.permissions.update', $permission) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('modules.settings.permissions.partials.form')

                    <div class="mt-3">

                        <button class="btn btn-primary">

                            Actualizar

                        </button>

                        <a href="{{ route('settings.permissions.index') }}" class="btn btn-secondary">

                            Cancelar

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection
