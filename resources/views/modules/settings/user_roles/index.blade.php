@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        {{-- KPI CARDS --}}
        <div class="kpi-wrapper mb-4">

            <div class="kpi-card is-blue">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Total Utilizadores</p>
                        <h3 class="kpi-value">{{ $users->total() }}</h3>
                        <span class="kpi-trend">Registos no sistema</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-green">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Com Roles</p>
                        <h3 class="kpi-value">
                            {{ $users->filter(fn($u) => $u->roles->count() > 0)->count() }}
                        </h3>
                        <span class="kpi-trend">Roles atribuídos</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-red">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Sem Roles</p>
                        <h3 class="kpi-value">
                            {{ $users->filter(fn($u) => $u->roles->count() === 0)->count() }}
                        </h3>
                        <span class="kpi-trend">Por configurar</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-user-slash"></i>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-yellow">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Novos este Mês</p>
                        <h3 class="kpi-value">{{ $newThisMonth ?? 0 }}</h3>
                        <span class="kpi-trend">Criados recentemente</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-calendar-plus"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTERS --}}
        <div class="filters mb-3">

            <div class="d-flex gap-2">
                <a href="{{ route('settings.user-roles.users.create') }}"
                    class="btn btn-primary d-inline-flex align-items-center gap-2 px-3"
                    style="height:38px; white-space:nowrap;">
                    <i class="fa-solid fa-user-plus"></i>
                    Novo Utilizador
                </a>

                <a href="{{ route('settings.user-roles.create') }}" class="btn d-inline-flex align-items-center gap-2 px-3"
                    style="height:38px; white-space:nowrap; background:#f3f4f6; color:#374151; border-radius:12px;">
                    <i class="fa-solid fa-shield-halved"></i>
                    Atribuir Roles
                </a>
            </div>

            <form method="GET" id="filtersForm">

                <div class="filters__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Pesquisar por nome ou email..."
                        value="{{ request('search') }}" autocomplete="off">
                </div>

                <div class="filters__pills">

                    {{-- FILTRO ROLES --}}
                    <label class="pill {{ request('role') ? 'is-active' : '' }}">
                        <span class="pill__label">Role</span>
                        <span class="pill__value">
                            {{ request('role') ? $roles->firstWhere('id', request('role'))?->name ?? 'Filtro' : 'Todos' }}
                        </span>
                        <i class="fa-solid fa-shield-halved pill__chevron"></i>
                        <select name="role" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @foreach ($roles ?? [] as $role)
                                <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    {{-- LIMPAR --}}
                    @if (request()->hasAny(['search', 'role']))
                        <a href="{{ route('settings.user-roles.index') }}" class="filters__clear">
                            <i class="fa-solid fa-xmark"></i>
                            Limpar
                        </a>
                    @endif

                </div>

            </form>
        </div>

        {{-- TABLE --}}
        <div class="card">

            <table class="table data-table mb-0">
                <thead>
                    <tr>
                        <th>Utilizador</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Estado</th>
                        <th class="text-end">Acções</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div
                                        style="
                                        width:32px; height:32px; border-radius:50%;
                                        background:linear-gradient(135deg,#ef3d32,#f26a2e);
                                        display:flex; align-items:center; justify-content:center;
                                        color:#fff; font-size:11px; font-weight:700; flex-shrink:0;
                                    ">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <strong>{{ $user->name }}</strong>
                                </div>
                            </td>

                            <td style="color: var(--text-muted); font-size:0.85rem;">
                                {{ $user->email }}
                            </td>

                            <td>
                                @forelse ($user->roles as $role)
                                    <span class="badge bg-primary me-1">{{ $role->name }}</span>
                                @empty
                                    <span style="font-size:0.82rem; color:var(--text-muted);">
                                        Sem roles
                                    </span>
                                @endforelse
                            </td>

                            <td>
                                @if ($user->is_active)
                                    <span class="badge bg-success">
                                        <i class="fa-solid fa-circle-check me-1"></i>Activo
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fa-solid fa-circle-xmark me-1"></i>Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">

                                    <a href="{{ route('settings.user-roles.show', $user->id) }}"
                                        class="btn btn-sm btn-info text-white" title="Ver detalhes">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('settings.user-roles.edit', $user->id) }}"
                                        class="btn btn-sm btn-primary" title="Atribuir Roles">
                                        <i class="fa-solid fa-user-pen"></i>
                                    </a>

                                    <a href="{{ route('settings.user-roles.users.edit', $user->id) }}"
                                        class="btn btn-sm btn-warning" title="Editar Utilizador">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('settings.user-roles.users.destroy', $user->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Eliminar Utilizador"
                                            onclick="return confirm('Eliminar {{ addslashes($user->name) }}?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-2" style="color:var(--text-muted);">
                                    <i class="fa-solid fa-users" style="font-size:2rem; opacity:0.25;"></i>
                                    <span style="font-size:0.9rem;">Nenhum utilizador encontrado.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center px-3 py-2"
                style="border-top:1px solid var(--border);">
                <span class="text-muted small">
                    @if ($users->total() > 0)
                        A mostrar <strong>{{ $users->firstItem() }}</strong>–<strong>{{ $users->lastItem() }}</strong>
                        de <strong>{{ $users->total() }}</strong> registos
                    @else
                        Sem registos
                    @endif
                </span>
                {{ $users->links() }}
            </div>

        </div>

    </div>
@endsection

@section('scripts')
    <script>
        const searchInput = document.querySelector('.filters__search input');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', () => {
                clearTimeout(t);
                t = setTimeout(() => document.getElementById('filtersForm').submit(), 400);
            });
        }
    </script>
@endsection
