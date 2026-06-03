@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="card">

                    {{-- HEADER --}}
                    <div class="card-header-custom">

                        <div class="d-flex align-items-center gap-3">

                            <div class="navbar-bottom-icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>

                            <div>
                                <h4 class="mb-0" style="font-size:1.1rem; font-weight:700; color:#1f2937;">
                                    Atribuir Roles ao Utilizador
                                </h4>
                                <p class="mb-0" style="font-size:0.82rem; color:#6b7280;">
                                    Seleciona o utilizador e define as permissões de acesso
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="card-body p-4">

                        {{-- SELECT USER --}}
                        <div class="mb-4">

                            <label class="form-label fw-600" style="font-size:0.85rem; color:#374151; font-weight:600;">
                                <i class="fa-solid fa-user me-1 text-muted"></i>
                                Selecionar Utilizador
                            </label>

                            <select name="user_id" class="form-select" required
                                style="border-radius:10px; border-color:#e5e7eb; font-size:0.9rem;">
                                <option value="">— Escolhe um utilizador —</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}">
                                        {{ $u->name }} ({{ $u->email }})
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <hr style="border-color:#f3f4f6; margin: 1.5rem 0;">

                        {{-- FORM --}}
                        <form action="{{ route('settings.user-roles.update', 0) }}" method="POST">

                            @csrf
                            @method('PUT')

                            {{-- LABEL ROLES --}}
                            <label class="form-label" style="font-size:0.85rem; color:#374151; font-weight:600;">
                                <i class="fa-solid fa-shield-halved me-1 text-muted"></i>
                                Permissões de Acesso
                            </label>

                            {{-- ROLES GRID --}}
                            <div class="row g-3 mb-4">

                                @foreach ($roles as $role)
                                    <div class="col-md-4">

                                        <label class="role-card" for="role_{{ $role->id }}">

                                            <input type="checkbox" class="role-card__checkbox" name="roles[]"
                                                value="{{ $role->name }}" id="role_{{ $role->id }}">

                                            <div class="role-card__icon">
                                                <i class="fa-solid fa-key"></i>
                                            </div>

                                            <div class="role-card__body">
                                                <strong class="role-card__name">
                                                    {{ $role->name }}
                                                </strong>
                                                <span class="role-card__desc">
                                                    {{ $role->description ?? 'Sem descrição' }}
                                                </span>
                                            </div>

                                            <div class="role-card__check">
                                                <i class="fa-solid fa-circle-check"></i>
                                            </div>

                                        </label>

                                    </div>
                                @endforeach

                            </div>

                            <hr style="border-color:#f3f4f6; margin: 1.5rem 0;">

                            {{-- BOTÕES --}}
                            <div class="d-flex align-items-center gap-2">

                                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Guardar Alterações
                                </button>

                                <a href="{{ route('settings.user-roles.index') }}"
                                    class="btn d-inline-flex align-items-center gap-2 px-3"
                                    style="background:#f3f4f6; color:#374151; border-radius:12px;">
                                    <i class="fa-solid fa-xmark"></i>
                                    Cancelar
                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <style>
        .card-header-custom {
            padding: 20px 24px;
            border-bottom: 1px solid #f3f4f6;
            background: linear-gradient(90deg, #ef3d32 0%, #f26a2e 45%, #f4d42b 100%);
            border-radius: 12px 12px 0 0;
        }

        .card-header-custom h4,
        .card-header-custom p {
            color: #fff !important;
        }

        .card-header-custom .navbar-bottom-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        /* ROLE CARD */
        .role-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
            position: relative;
            background: #fff;
            height: 100%;
        }

        .role-card:hover {
            border-color: #f26a2e;
            box-shadow: 0 4px 12px rgba(242, 106, 46, 0.1);
        }

        .role-card__checkbox {
            display: none;
        }

        .role-card__checkbox:checked~.role-card__check {
            opacity: 1;
            color: #ef3d32;
        }

        .role-card__checkbox:checked+.role-card__icon {
            background: linear-gradient(135deg, #ef3d32, #f26a2e);
            color: #fff;
        }

        .role-card:has(.role-card__checkbox:checked) {
            border-color: #ef3d32;
            background: #fff8f7;
        }

        .role-card__icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #f3f4f6;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
            transition: 0.2s;
        }

        .role-card__body {
            flex: 1;
            min-width: 0;
        }

        .role-card__name {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 2px;
        }

        .role-card__desc {
            display: block;
            font-size: 0.78rem;
            color: #9ca3af;
            line-height: 1.3;
        }

        .role-card__check {
            font-size: 16px;
            opacity: 0;
            transition: 0.2s;
            flex-shrink: 0;
        }
    </style>
@endsection
