@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header">

                <h4 class="mb-0">
                    Gerir Permissões da Role
                </h4>

            </div>

            <div class="card-body">

                <div class="mb-4">

                    <h5>{{ $role->name }}</h5>

                    <p class="text-muted">
                        {{ $role->description }}
                    </p>

                </div>

                <form action="{{ route('settings.role-permissions.update', $role) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        @foreach ($permissions as $permission)
                            <div class="col-md-4 mb-3">

                                <div class="form-check">

                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="permission_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>

                                    <label class="form-check-label" for="permission_{{ $permission->id }}">

                                        <strong>
                                            {{ $permission->name }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $permission->description }}
                                        </small>

                                    </label>

                                </div>

                            </div>
                        @endforeach

                    </div>

                    <hr>

                    <button type="submit" class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Guardar Alterações

                    </button>

                    <a href="{{ route('settings.role-permissions.index') }}" class="btn btn-secondary">

                        Cancelar

                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
