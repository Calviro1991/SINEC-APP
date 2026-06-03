@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card">

                    {{-- HEADER --}}
                    <div
                        style="
                        padding: 20px 24px;
                        background: linear-gradient(90deg, #ef3d32 0%, #f26a2e 45%, #f4d42b 100%);
                        border-radius: 14px 14px 0 0;
                        display: flex;
                        align-items: center;
                        gap: 14px;
                    ">
                        <div
                            style="
                            width: 46px; height: 46px;
                            border-radius: 12px;
                            background: rgba(255,255,255,0.2);
                            display: flex; align-items: center; justify-content: center;
                            color: #fff; font-size: 18px; flex-shrink: 0;
                        ">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <h4 style="margin:0; font-size:1.05rem; font-weight:700; color:#fff;">
                                Atribuir Roles ao Utilizador
                            </h4>
                            <p style="margin:0; font-size:0.8rem; color:rgba(255,255,255,0.8);">
                                Define as permissões de acesso para este utilizador
                            </p>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        {{-- USER INFO --}}
                        <div
                            style="
                            display: flex;
                            align-items: center;
                            gap: 14px;
                            padding: 14px 16px;
                            background: var(--bg-soft, #f8fafc);
                            border: 1px solid var(--border, #e2e8f0);
                            border-radius: 12px;
                            margin-bottom: 24px;
                        ">
                            <div
                                style="
                                width: 42px; height: 42px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, #ef3d32, #f26a2e);
                                display: flex; align-items: center; justify-content: center;
                                color: #fff; font-size: 15px; font-weight: 700;
                                flex-shrink: 0;
                            ">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div style="min-width:0;">
                                <div style="font-weight:700; font-size:0.95rem; color: var(--text-primary, #0f172a);">
                                    {{ $user->name }}
                                </div>
                                <div style="font-size:0.82rem; color: var(--text-muted, #94a3b8);">
                                    {{ $user->email }}
                                </div>
                            </div>
                            <div style="margin-left:auto;">
                                <span class="badge bg-secondary" style="font-size:0.75rem;">
                                    {{ $user->roles->pluck('name')->join(', ') ?: 'Sem roles' }}
                                </span>
                            </div>
                        </div>

                        {{-- FORM --}}
                        <form action="{{ route('settings.user-roles.update', $user) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <label
                                style="font-size:0.82rem; font-weight:600; color: var(--text-secondary, #64748b); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:12px; display:block;">
                                <i class="fa-solid fa-shield-halved me-1"></i>
                                Permissões Disponíveis
                            </label>

                            {{-- ROLES GRID --}}
                            <div class="row g-3 mb-4">
                                @foreach ($roles as $role)
                                    <div class="col-md-4">
                                        <label class="role-card" for="role_{{ $role->id }}">

                                            <input type="checkbox" class="role-card__checkbox" name="roles[]"
                                                value="{{ $role->name }}" id="role_{{ $role->id }}"
                                                {{ $user->hasRole($role->name) ? 'checked' : '' }}>

                                            <div class="role-card__icon">
                                                <i class="fa-solid fa-key"></i>
                                            </div>

                                            <div class="role-card__body">
                                                <strong class="role-card__name">{{ $role->name }}</strong>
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

                            <hr style="border-color: var(--border, #e2e8f0); margin: 1.5rem 0;">

                            {{-- ACTIONS --}}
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
        .role-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px;
            border: 1.5px solid var(--border, #e2e8f0);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.18s ease;
            position: relative;
            background: #fff;
            height: 100%;
            margin: 0;
        }

        .role-card:hover {
            border-color: #f26a2e;
            box-shadow: 0 4px 12px rgba(242, 106, 46, 0.1);
        }

        .role-card__checkbox {
            display: none;
        }

        .role-card:has(.role-card__checkbox:checked) {
            border-color: #ef3d32;
            background: #fff8f7;
        }

        .role-card__checkbox:checked+.role-card__icon {
            background: linear-gradient(135deg, #ef3d32, #f26a2e);
            color: #fff;
        }

        .role-card:has(.role-card__checkbox:checked) .role-card__check {
            opacity: 1;
            color: #ef3d32;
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
            transition: all 0.18s ease;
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
            transition: all 0.18s ease;
            flex-shrink: 0;
            color: #ef3d32;
        }
    </style>
@endsection
