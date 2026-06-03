@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        {{-- HEADER --}}
        <div
            class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2>
                    Municípios
                    @if (isset($province))
                        <span class="text-muted">/ {{ $province->province }}</span>
                    @endif
                </h2>

                <div class="subtitle">
                    Gere todos os municípios do sistema ·
                    <strong>{{ $municipalities->total() }}</strong> registos
                </div>
            </div>
        </div>

        {{-- KPI CARDS --}}
        <div class="kpi-wrapper mb-4">

            <div class="kpi-card is-blue">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Total de Municípios</p>
                        <h3 class="kpi-value">{{ $totalMunicipalities ?? 0 }}</h3>
                        <span class="kpi-trend">Registos no sistema</span>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-green">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Novos este mês</p>
                        <h3 class="kpi-value">{{ $newThisMonth ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-yellow">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Actualizados (7 dias)</p>
                        <h3 class="kpi-value">{{ $recentlyUpdated ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-red">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Legados</p>
                        <h3 class="kpi-value">{{ $oldMunicipalities ?? 0 }}</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTERS --}}
        <div class="filters mb-4">

            <a href="{{ route('municipalities.create') }}"
                class="btn btn-primary d-inline-flex align-items-center gap-2 px-3">
                <i class="fa-solid fa-plus"></i>
                Novo Município
            </a>

            <form method="GET" action="{{ route('municipalities.index') }}" id="filtersForm">

                <div class="filters__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Pesquisar por município ou código"
                        value="{{ request('search') }}" autocomplete="off">
                </div>

                <div class="filters__pills">

                    {{-- PROVÍNCIA --}}
                    <label class="pill {{ request('province') ? 'is-active' : '' }}">
                        <span class="pill__label">Província</span>
                        <span class="pill__value">
                            {{ request('province') ? $provinces->firstWhere('id', request('province'))?->province : 'Todas' }}
                        </span>
                        <i class="fa-solid fa-chevron-down pill__chevron"></i>
                        <select name="province" onchange="this.form.submit()">
                            <option value="">Todas</option>
                            @foreach ($provinces as $province)
                                <option value="{{ $province->id }}"
                                    {{ request('province') == $province->id ? 'selected' : '' }}>
                                    {{ $province->province }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    {{-- LEGACY --}}
                    <label class="pill {{ request('legacy') ? 'is-active' : '' }}">
                        <span class="pill__label">Legacy</span>
                        <span class="pill__value">Filtro</span>
                        <i class="fa-solid fa-filter pill__chevron"></i>
                        <select name="legacy" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <option value="with">Com código</option>
                            <option value="without">Sem código</option>
                        </select>
                    </label>

                    {{-- LIMPAR --}}
                    @if (request()->hasAny(['search', 'province', 'legacy', 'created', 'updated']))
                        <a href="{{ route('municipalities.index') }}" class="filters__clear">
                            <i class="fa-solid fa-xmark"></i>
                            Limpar
                        </a>
                    @endif

                </div>

            </form>
        </div>

        {{-- TABLE --}}
        <div class="card">

            <table class="table data-table">

                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Município</th>
                        <th>Província</th>
                        <th>Legacy</th>
                        <th>Criado em</th>
                        <th class="text-end">Acções</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($municipalities as $municipality)
                        <tr>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $municipality->code ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('municipalities.communes.index', $municipality->id) }}"
                                    class="province-link">
                                    <i class="fa-solid fa-chevron-right"></i>
                                    <strong>{{ $municipality->name }}</strong>
                                </a>
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $municipality->province->province ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $municipality->old ? 'bg-danger' : 'bg-success' }}">
                                    {{ $municipality->old ? 'Sim' : 'Não' }}
                                </span>
                            </td>

                            <td>
                                {{ $municipality->created_at->format('d/m/Y') }}
                            </td>

                            <td class="text-end">

                                <div class="d-flex justify-content-end gap-2">

                                    <a href="{{ route('municipalities.show', $municipality->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('municipalities.edit', $municipality->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('municipalities.destroy', $municipality->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar registo?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fa-solid fa-circle-info me-2 text-muted"></i>
                                Nenhum município encontrado.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center p-3">

                <div class="text-muted small">
                    Mostrando {{ $municipalities->firstItem() ?? 0 }}
                    até {{ $municipalities->lastItem() ?? 0 }}
                    de {{ $municipalities->total() }} registos
                </div>

                <div>
                    {{ $municipalities->links() }}
                </div>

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
