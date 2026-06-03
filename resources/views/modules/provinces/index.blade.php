@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        {{-- KPI CARDS --}}
        <div class="kpi-wrapper mb-4">

            <div class="kpi-card is-blue">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Total de Províncias</p>
                        <h3 class="kpi-value">{{ $totalProvinces ?? 0 }}</h3>
                        <span class="kpi-trend">Registos no sistema</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-earth-africa"></i>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-green">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Novas este Mês</p>
                        <h3 class="kpi-value">{{ $newThisMonth ?? 0 }}</h3>
                        <span class="kpi-trend">
                            <i class="fa-solid fa-circle-up"></i>
                            Criadas em {{ now()->translatedFormat('F') }}
                        </span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-calendar-plus"></i>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-yellow">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Actualizadas (7 dias)</p>
                        <h3 class="kpi-value">{{ $recentlyUpdated ?? 0 }}</h3>
                        <span class="kpi-trend">Edições na última semana</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-red">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Legadas</p>
                        <h3 class="kpi-value">{{ $oldProvinces ?? 0 }}</h3>
                        <span class="kpi-trend">Marcadas como antigas</span>
                    </div>
                    <div class="kpi-icon">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTERS --}}
        <div class="filters mb-3">

            <a href="{{ route('provinces.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3"
                style="height:38px; white-space:nowrap;">
                <i class="fa-solid fa-plus"></i>
                Nova Província
            </a>

            <form method="GET" action="{{ route('provinces.index') }}" id="filtersForm">

                <div class="filters__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Pesquisar por província, código ou descrição"
                        value="{{ request('search') }}" autocomplete="off">
                </div>

                <div class="filters__pills">

                    @php
                        $sortLabels = [
                            'newest' => 'Recentes',
                            'oldest' => 'Antigos',
                            'updated' => 'Editados',
                            'name_asc' => 'Nome A-Z',
                            'name_desc' => 'Nome Z-A',
                            'code_asc' => 'Cód. A-Z',
                            'code_desc' => 'Cód. Z-A',
                        ];
                    @endphp

                    {{-- LEGACY --}}
                    <label class="pill {{ request('legacy') ? 'is-active' : '' }}">
                        <span class="pill__label">Legacy</span>
                        <span class="pill__value">
                            {{ request('legacy') == 'with' ? 'Com código' : (request('legacy') == 'without' ? 'Sem código' : 'Todos') }}
                        </span>
                        <i class="fa-solid fa-filter pill__chevron"></i>
                        <select name="legacy" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <option value="with" {{ request('legacy') == 'with' ? 'selected' : '' }}>Com código antigo
                            </option>
                            <option value="without" {{ request('legacy') == 'without' ? 'selected' : '' }}>Sem código
                                antigo</option>
                        </select>
                    </label>

                    {{-- CREATED --}}
                    <label class="pill {{ request('created') ? 'is-active' : '' }}">
                        <span class="pill__label">Criado</span>
                        <span class="pill__value">
                            {{ request('created') ? ucfirst(request('created')) : 'Sempre' }}
                        </span>
                        <i class="fa-solid fa-calendar pill__chevron"></i>
                        <select name="created" onchange="this.form.submit()">
                            <option value="">Sempre</option>
                            <option value="today" {{ request('created') == 'today' ? 'selected' : '' }}>Hoje</option>
                            <option value="week" {{ request('created') == 'week' ? 'selected' : '' }}>Semana</option>
                            <option value="month" {{ request('created') == 'month' ? 'selected' : '' }}>Mês</option>
                            <option value="year" {{ request('created') == 'year' ? 'selected' : '' }}>Ano</option>
                        </select>
                    </label>

                    {{-- UPDATED --}}
                    <label class="pill {{ request('updated') ? 'is-active' : '' }}">
                        <span class="pill__label">Editado</span>
                        <span class="pill__value">
                            {{ request('updated') ? ucfirst(request('updated')) : 'Sempre' }}
                        </span>
                        <i class="fa-solid fa-clock pill__chevron"></i>
                        <select name="updated" onchange="this.form.submit()">
                            <option value="">Sempre</option>
                            <option value="today" {{ request('updated') == 'today' ? 'selected' : '' }}>Hoje</option>
                            <option value="week" {{ request('updated') == 'week' ? 'selected' : '' }}>Semana</option>
                            <option value="month" {{ request('updated') == 'month' ? 'selected' : '' }}>Mês</option>
                            <option value="year" {{ request('updated') == 'year' ? 'selected' : '' }}>Ano</option>
                        </select>
                    </label>

                    {{-- SORT --}}
                    <label class="pill {{ request('sort') && request('sort') !== 'newest' ? 'is-active' : '' }}">
                        <span class="pill__label">Ordenar</span>
                        <span class="pill__value">
                            {{ $sortLabels[request('sort', 'newest')] ?? 'Recentes' }}
                        </span>
                        <i class="fa-solid fa-sort pill__chevron"></i>
                        <select name="sort" onchange="this.form.submit()">
                            @foreach ($sortLabels as $val => $label)
                                <option value="{{ $val }}"
                                    {{ request('sort', 'newest') == $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    {{-- CLEAR --}}
                    @if (request()->hasAny(['search', 'legacy', 'created', 'updated']) || request('sort', 'newest') !== 'newest')
                        <a href="{{ route('provinces.index') }}" class="filters__clear">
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
                        <th>Código</th>
                        <th>Descrição</th>
                        <th>Província</th>
                        <th>Estado</th>
                        <th>Criado em</th>
                        <th class="text-end">Acções</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($provinces as $province)
                        <tr>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $province->code_province }}
                                </span>
                            </td>

                            <td style="color: var(--text-muted); font-size:0.85rem;">
                                {{ $province->description ?? '—' }}
                            </td>

                            <td>
                                <a href="{{ route('provinces.municipalities.index', $province->id) }}"
                                    class="province-link">
                                    <i class="fa-solid fa-chevron-right"></i>
                                    <strong>{{ $province->province }}</strong>
                                </a>
                            </td>

                            <td>
                                @if ($province->old)
                                    <span class="badge bg-danger">
                                        <i class="fa-solid fa-box-archive me-1"></i>Legado
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="fa-solid fa-circle-check me-1"></i>Activo
                                    </span>
                                @endif
                            </td>

                            <td style="font-size:0.85rem; color: var(--text-muted);">
                                <i class="fa-regular fa-calendar me-1"></i>
                                {{ $province->created_at->format('d/m/Y') }}
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">

                                    <a href="{{ route('provinces.show', $province->id) }}" class="btn btn-sm btn-info"
                                        title="Ver detalhes">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('provinces.edit', $province->id) }}" class="btn btn-sm btn-warning"
                                        title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('provinces.destroy', $province->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Eliminar"
                                            onclick="return confirm('Eliminar {{ addslashes($province->province) }}?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-2"
                                    style="color: var(--text-muted);">
                                    <i class="fa-solid fa-earth-africa" style="font-size:2.2rem; opacity:0.25;"></i>
                                    <span style="font-size:0.9rem;">Nenhuma província encontrada.</span>
                                    @if (request()->hasAny(['search', 'legacy', 'created', 'updated']))
                                        <a href="{{ route('provinces.index') }}" class="filters__clear mt-1">
                                            <i class="fa-solid fa-xmark"></i> Limpar filtros
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center px-3 py-2"
                style="border-top: 1px solid var(--border);">

                <span class="text-muted small">
                    @if ($provinces->total() > 0)
                        A mostrar
                        <strong>{{ $provinces->firstItem() }}</strong>–<strong>{{ $provinces->lastItem() }}</strong>
                        de <strong>{{ $provinces->total() }}</strong> registos
                    @else
                        Sem registos
                    @endif
                </span>

                {{ $provinces->links() }}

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
