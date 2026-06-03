@extends('layouts.dashboard')

@section('content')
    <div class="container py-4">

        {{-- HEADER --}}
        <div
            class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2>
                    Comunas
                    @if (isset($municipality))
                        - {{ $municipality->name }}
                    @endif
                </h2>

                <div class="subtitle">
                    @if (isset($municipality))
                        Comunas do município de <strong>{{ $municipality->name }}</strong>
                    @else
                        Gere todas as comunas do sistema
                    @endif
                </div>
            </div>

            <a href="#" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3">
                <i class="fa-solid fa-plus"></i>
                Nova Comuna
            </a>
        </div>

        {{-- KPI CARDS --}}
        <div class="kpi-wrapper mb-4">

            <div class="kpi-card is-blue">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Total de Comunas</p>
                        <h3 class="kpi-value">{{ $totalCommunes ?? 0 }}</h3>
                        <span class="kpi-trend">Registos no sistema</span>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-green">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Novas este Mês</p>
                        <h3 class="kpi-value">{{ $newThisMonth ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-yellow">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Actualizadas (7 dias)</p>
                        <h3 class="kpi-value">{{ $recentlyUpdated ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="kpi-card is-red">
                <div class="kpi-content">
                    <div>
                        <p class="kpi-label">Legadas</p>
                        <h3 class="kpi-value">{{ $oldCommunes ?? 0 }}</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTERS --}}
        <div class="filters mb-4">
            <form method="GET" id="filtersForm">

                {{-- SEARCH --}}
                <div class="filters__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Pesquisar por comuna ou código"
                        value="{{ request('search') }}" autocomplete="off">
                </div>

                <div class="filters__pills">

                    {{-- LEGACY --}}
                    <label class="pill {{ request('legacy') ? 'is-active' : '' }}">
                        <span class="pill__label">Legacy</span>
                        <span class="pill__value">
                            {{ request('legacy') == 'with'
                                ? 'Com código antigo'
                                : (request('legacy') == 'without'
                                    ? 'Sem código antigo'
                                    : 'Todos') }}
                        </span>
                        <i class="fa-solid fa-filter pill__chevron"></i>
                        <select name="legacy" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <option value="with">Com código antigo</option>
                            <option value="without">Sem código antigo</option>
                        </select>
                    </label>

                    {{-- SORT --}}
                    <label class="pill {{ request('sort') && request('sort') !== 'newest' ? 'is-active' : '' }}">
                        <span class="pill__label">Ordenar</span>
                        <span class="pill__value">
                            {{ request('sort') == 'oldest'
                                ? 'Antigos'
                                : (request('sort') == 'name_asc'
                                    ? 'Nome A-Z'
                                    : (request('sort') == 'name_desc'
                                        ? 'Nome Z-A'
                                        : (request('sort') == 'code_asc'
                                            ? 'Código A-Z'
                                            : (request('sort') == 'code_desc'
                                                ? 'Código Z-A'
                                                : 'Recentes')))) }}
                        </span>
                        <i class="fa-solid fa-sort pill__chevron"></i>
                        <select name="sort" onchange="this.form.submit()">
                            <option value="newest">Recentes</option>
                            <option value="oldest">Antigos</option>
                            <option value="name_asc">Nome A-Z</option>
                            <option value="name_desc">Nome Z-A</option>
                            <option value="code_asc">Código A-Z</option>
                            <option value="code_desc">Código Z-A</option>
                        </select>
                    </label>

                    {{-- LIMPAR --}}
                    @if (request()->hasAny(['search', 'legacy', 'sort']))
                        <a href="" class="filters__clear">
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
                        <th>Nome</th>
                        <th>Município</th>
                        <th>Legacy</th>
                        <th>Criado em</th>
                        <th class="text-end">Acções</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($communes as $commune)
                        <tr>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $commune->code ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $commune->name }}</strong>
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $commune->municipality->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $commune->old ? 'bg-danger' : 'bg-success' }}">
                                    {{ $commune->old ? 'Sim' : 'Não' }}
                                </span>
                            </td>

                            <td>
                                {{ $commune->created_at->format('d/m/Y') }}
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">

                                    <a href="#" class="btn btn-sm btn-info">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="#" class="btn btn-sm btn-warning">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST" action="#">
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
                                Nenhuma comuna encontrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center p-3">

                <div class="text-muted small">
                    Mostrando {{ $communes->firstItem() ?? 0 }}
                    até {{ $communes->lastItem() ?? 0 }}
                    de {{ $communes->total() }} registos
                </div>

                <div>
                    {{ $communes->links() }}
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
