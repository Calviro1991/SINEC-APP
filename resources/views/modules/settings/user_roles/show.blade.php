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
                        display: flex; align-items: center; justify-content: space-between;
                    ">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div
                                style="
                                width:46px; height:46px; border-radius:12px;
                                background:rgba(255,255,255,0.2);
                                display:flex; align-items:center; justify-content:center;
                                color:#fff; font-size:18px; flex-shrink:0;
                            ">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <h4 style="margin:0; font-size:1.05rem; font-weight:700; color:#fff;">
                                    Detalhes do Utilizador
                                </h4>
                                <p style="margin:0; font-size:0.8rem; color:rgba(255,255,255,0.8);">
                                    Informação completa de <strong>{{ $user->name }}</strong>
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('settings.user-roles.users.edit', $user->id) }}"
                                class="btn btn-sm d-inline-flex align-items-center gap-1"
                                style="background:rgba(255,255,255,0.2); color:#fff; border-radius:10px; border:1px solid rgba(255,255,255,0.3);">
                                <i class="fa-solid fa-pen-to-square"></i>
                                Editar
                            </a>
                            <a href="{{ route('settings.user-roles.edit', $user->id) }}"
                                class="btn btn-sm d-inline-flex align-items-center gap-1"
                                style="background:rgba(255,255,255,0.2); color:#fff; border-radius:10px; border:1px solid rgba(255,255,255,0.3);">
                                <i class="fa-solid fa-user-pen"></i>
                                Roles
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        {{-- PERFIL --}}
                        <div
                            style="
                            display:flex; align-items:center; gap:16px;
                            padding:20px;
                            background:var(--bg-soft,#f8fafc);
                            border:1px solid var(--border,#e2e8f0);
                            border-radius:14px;
                            margin-bottom:24px;
                        ">
                            <div
                                style="
                                width:60px; height:60px; border-radius:50%;
                                background:linear-gradient(135deg,#ef3d32,#f26a2e);
                                display:flex; align-items:center; justify-content:center;
                                color:#fff; font-size:20px; font-weight:700; flex-shrink:0;
                            ">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:1.1rem; font-weight:700; color:var(--text-primary,#0f172a);">
                                    {{ $user->name }}
                                </div>
                                <div style="font-size:0.85rem; color:var(--text-muted,#94a3b8); margin-top:2px;">
                                    {{ $user->email }}
                                </div>
                                <div style="margin-top:8px; display:flex; gap:6px; flex-wrap:wrap;">
                                    @if ($user->is_active)
                                        <span class="badge bg-success">
                                            <i class="fa-solid fa-circle-check me-1"></i>Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>Inactivo
                                        </span>
                                    @endif
                                    @forelse ($user->roles as $role)
                                        <span class="badge bg-primary">{{ $role->name }}</span>
                                    @empty
                                        <span class="badge bg-secondary">Sem roles</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        {{-- DADOS PESSOAIS --}}
                        <p class="form-section-label">
                            <i class="fa-solid fa-user me-1"></i> Dados Pessoais
                        </p>

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-solid fa-user me-1"></i> Nome
                                    </span>
                                    <span class="info-field__value">{{ $user->name }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-solid fa-envelope me-1"></i> Email
                                    </span>
                                    <span class="info-field__value">{{ $user->email }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-solid fa-map-location-dot me-1"></i> Província
                                    </span>
                                    <span class="info-field__value">
                                        {{ $user->province?->province ?? '—' }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-solid fa-toggle-on me-1"></i> Estado
                                    </span>
                                    <span class="info-field__value">
                                        {{ $user->is_active ? 'Conta Activa' : 'Conta Inactiva' }}
                                    </span>
                                </div>
                            </div>

                        </div>

                        <hr class="form-divider">

                        {{-- ROLES --}}
                        <p class="form-section-label">
                            <i class="fa-solid fa-shield-halved me-1"></i> Permissões & Roles
                        </p>

                        <div class="row g-3 mb-4">
                            @forelse ($user->roles as $role)
                                <div class="col-md-4">
                                    <div
                                        style="
                                        display:flex; align-items:flex-start; gap:10px;
                                        padding:12px 14px;
                                        border:1.5px solid #ef3d32;
                                        border-radius:12px;
                                        background:#fff8f7;
                                    ">
                                        <div
                                            style="
                                            width:32px; height:32px; border-radius:8px;
                                            background:linear-gradient(135deg,#ef3d32,#f26a2e);
                                            display:flex; align-items:center; justify-content:center;
                                            color:#fff; font-size:13px; flex-shrink:0;
                                        ">
                                            <i class="fa-solid fa-key"></i>
                                        </div>
                                        <div>
                                            <div style="font-size:0.88rem; font-weight:700; color:#1f2937;">
                                                {{ $role->name }}
                                            </div>
                                            <div style="font-size:0.78rem; color:#9ca3af; line-height:1.3;">
                                                {{ $role->description ?? 'Sem descrição' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div
                                        style="
                                        padding:20px; text-align:center;
                                        border:1px dashed var(--border,#e2e8f0);
                                        border-radius:12px;
                                        color:var(--text-muted,#94a3b8);
                                        font-size:0.88rem;
                                    ">
                                        <i class="fa-solid fa-shield-halved mb-2 d-block"
                                            style="font-size:1.5rem; opacity:0.3;"></i>
                                        Nenhum role atribuído.
                                        <a href="{{ route('settings.user-roles.edit', $user->id) }}"
                                            style="color:#ef3d32; text-decoration:none; font-weight:600;">
                                            Atribuir agora
                                        </a>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <hr class="form-divider">

                        {{-- SISTEMA --}}
                        <p class="form-section-label">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Informação do Sistema
                        </p>

                        <div class="row g-3 mb-4">

                            <div class="col-md-4">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-regular fa-calendar me-1"></i> Criado em
                                    </span>
                                    <span class="info-field__value">
                                        {{ $user->created_at->format('d/m/Y \à\s H:i') }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-regular fa-pen-to-square me-1"></i> Atualizado em
                                    </span>
                                    <span class="info-field__value">
                                        {{ $user->updated_at->format('d/m/Y \à\s H:i') }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-field">
                                    <span class="info-field__label">
                                        <i class="fa-regular fa-clock me-1"></i> Último Acesso
                                    </span>
                                    <span class="info-field__value">
                                        {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y \à\s H:i') : '—' }}
                                    </span>
                                </div>
                            </div>

                        </div>

                        <hr class="form-divider">

                        {{-- ACTIONS --}}
                        <div class="d-flex align-items-center gap-2">

                            <a href="{{ route('settings.user-roles.users.edit', $user->id) }}"
                                class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                                <i class="fa-solid fa-pen-to-square"></i>
                                Editar Utilizador
                            </a>

                            <a href="{{ route('settings.user-roles.edit', $user->id) }}"
                                class="btn d-inline-flex align-items-center gap-2 px-3"
                                style="background:#f3f4f6; color:#374151; border-radius:12px;">
                                <i class="fa-solid fa-user-pen"></i>
                                Gerir Roles
                            </a>

                            <a href="{{ route('settings.user-roles.index') }}"
                                class="btn d-inline-flex align-items-center gap-2 px-3"
                                style="background:#f3f4f6; color:#374151; border-radius:12px;">
                                <i class="fa-solid fa-arrow-left"></i>
                                Voltar
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <style>
        .form-section-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted, #94a3b8);
            margin-bottom: 14px;
        }

        .form-divider {
            border-color: var(--border, #e2e8f0);
            margin: 1.5rem 0;
        }

        .info-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 12px 14px;
            background: var(--bg-soft, #f8fafc);
            border: 1px solid var(--border, #e2e8f0);
            border-radius: 10px;
        }

        .info-field__label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted, #94a3b8);
        }

        .info-field__value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-primary, #0f172a);
        }
    </style>
@endsection
