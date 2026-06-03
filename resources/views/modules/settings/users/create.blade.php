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
                        display: flex; align-items: center; gap: 14px;
                    ">
                        <div
                            style="
                            width:46px; height:46px; border-radius:12px;
                            background:rgba(255,255,255,0.2);
                            display:flex; align-items:center; justify-content:center;
                            color:#fff; font-size:18px; flex-shrink:0;
                        ">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <div>
                            <h4 style="margin:0; font-size:1.05rem; font-weight:700; color:#fff;">
                                Novo Utilizador
                            </h4>
                            <p style="margin:0; font-size:0.8rem; color:rgba(255,255,255,0.8);">
                                Preenche os dados para criar um novo utilizador no sistema
                            </p>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        @if ($errors->any())
                            <div class="alert alert-danger d-flex gap-2 align-items-start mb-4"
                                style="border-radius:12px; font-size:0.88rem;">
                                <i class="fa-solid fa-circle-exclamation mt-1"></i>
                                <ul class="mb-0 ps-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('settings.user-roles.users.store') }}" method="POST">
                            @csrf

                            {{-- DADOS PESSOAIS --}}
                            <p class="form-section-label">
                                <i class="fa-solid fa-user me-1"></i> Dados Pessoais
                            </p>

                            <div class="row g-3 mb-4">

                                <div class="col-12">
                                    <label for="name" class="form-label fw-semibold" style="font-size:0.85rem;">
                                        Nome Completo <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-user input-icon"></i>
                                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                                            placeholder="Ex: João Silva"
                                            class="form-control @error('name') is-invalid @enderror" required autofocus>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="email" class="form-label fw-semibold" style="font-size:0.85rem;">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-envelope input-icon"></i>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                            placeholder="exemplo@dominio.com"
                                            class="form-control @error('email') is-invalid @enderror" required>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <hr class="form-divider">

                            {{-- SEGURANÇA --}}
                            <p class="form-section-label">
                                <i class="fa-solid fa-lock me-1"></i> Segurança
                            </p>

                            <div class="row g-3 mb-4">

                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold" style="font-size:0.85rem;">
                                        Palavra-passe <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-lock input-icon"></i>
                                        <input type="password" id="password" name="password"
                                            placeholder="Mínimo 8 caracteres"
                                            class="form-control @error('password') is-invalid @enderror"
                                            style="padding-right:40px;" required>
                                        <button type="button" class="input-icon-right" id="togglePassword">
                                            <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold"
                                        style="font-size:0.85rem;">
                                        Confirmar Palavra-passe <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-lock input-icon"></i>
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            placeholder="Repete a palavra-passe" class="form-control" required>
                                    </div>
                                </div>

                            </div>

                            <hr class="form-divider">

                            {{-- CONFIGURAÇÕES --}}
                            <p class="form-section-label">
                                <i class="fa-solid fa-sliders me-1"></i> Configurações
                            </p>

                            <div class="row g-3 mb-4">

                                <div class="col-md-8">
                                    <label for="province_id" class="form-label fw-semibold" style="font-size:0.85rem;">
                                        Província
                                    </label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-map-location-dot input-icon"></i>
                                        <select id="province_id" name="province_id"
                                            class="form-select @error('province_id') is-invalid @enderror">
                                            <option value="">— Seleciona uma província —</option>
                                            @foreach ($provinces as $province)
                                                <option value="{{ $province->id }}"
                                                    {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                                    {{ $province->province }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('province_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" style="font-size:0.85rem;">
                                        Estado
                                    </label>
                                    <label class="toggle-label" for="is_active">
                                        <span style="font-size:0.88rem; color: var(--text-secondary, #64748b);">
                                            Conta activa
                                        </span>
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" id="is_active" name="is_active" value="1"
                                            class="form-check-input" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                                    </label>
                                </div>

                            </div>

                            <hr class="form-divider">

                            {{-- ACTIONS --}}
                            <div class="d-flex align-items-center gap-2">

                                <button type="submit"
                                    class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                                    <i class="fa-solid fa-user-plus"></i>
                                    Criar Utilizador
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

        .input-icon-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: var(--text-muted, #94a3b8);
            pointer-events: none;
            z-index: 1;
        }

        .input-icon-wrap .form-control,
        .input-icon-wrap .form-select {
            padding-left: 36px;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .input-icon-right {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted, #94a3b8);
            font-size: 13px;
            padding: 0;
        }

        .toggle-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            border: 1px solid var(--border, #e2e8f0);
            border-radius: 10px;
            cursor: pointer;
            background: var(--card, #fff);
            height: 42px;
            margin: 0;
        }
    </style>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        togglePassword?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleIcon.className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        });
    </script>
@endsection
