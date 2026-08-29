@extends('layouts.app')

@section('title', 'Bunari')

@section('content')

{{-- Header --}}
<div class="bunar-header">
    <div>
        <div class="eyebrow">
            <i class="bi bi-droplet-fill"></i>
            Upravljanje vodnim resursima
        </div>

        <h1 class="page-title">Bunari</h1>

        <p class="page-subtitle">
            Pregled bunara, frekvencija merenja i mesečnih protoka.
        </p>
    </div>

    <a href="{{ route('bunari.create') }}" class="btn btn-primary btn-add-main">
        <i class="bi bi-plus-lg"></i>
        <span>Novi bunar</span>
    </a>
</div>


{{-- Search --}}
<div class="search-card mb-4">

    <form method="GET" action="{{ route('bunari.index') }}">

        <div class="search-wrapper">

            <div class="search-icon">
                <i class="bi bi-search"></i>
            </div>

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="search-input"
                placeholder="Pretražite bunare po lokaciji..."
            >

            @if(request('q'))
                <a href="{{ route('bunari.index') }}" class="clear-search" title="Poništi pretragu">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif

            <button type="submit" class="btn btn-primary search-button">
                Pretraži
            </button>

        </div>

    </form>

</div>


{{-- Summary --}}
<div class="summary-row mb-4">

    <div class="summary-item">

        <div class="summary-icon wells">
            <i class="bi bi-droplet-fill"></i>
        </div>

        <div>
            <div class="summary-label">Ukupno bunara</div>
            <div class="summary-value">{{ $bunari->total() }}</div>
        </div>

    </div>

    @if(request('q'))
        <div class="search-result-info">
            <i class="bi bi-funnel"></i>
            Rezultati za:
            <strong>"{{ request('q') }}"</strong>
        </div>
    @endif

</div>


{{-- Wells table --}}
<div class="data-card">

    <div class="data-card-header">

        <div class="section-title">

            <div class="section-icon">
                <i class="bi bi-droplet-fill"></i>
            </div>

            <div>
                <h5>Lista bunara</h5>
                <p>
                    {{ $bunari->count() }}
                    {{ $bunari->count() === 1 ? 'bunar' : 'bunara' }}
                    na ovoj stranici
                </p>
            </div>

        </div>

    </div>


    <div class="table-responsive">

        <table class="modern-table">

            <thead>

                <tr>
                    <th>Bunar</th>
                    <th>Lokacija</th>
                    <th>Frekvencije</th>
                    <th>Protok</th>
                    <th>Status</th>
                    <th class="text-end">Akcije</th>
                </tr>

            </thead>

            <tbody>

            @forelse($bunari as $bunar)

                <tr>

                    {{-- ID --}}
                    <td>

                        <div class="well-id">
                            #{{ $bunar->id }}
                        </div>

                    </td>


                    {{-- Location --}}
                    <td>

                        <a
                            href="{{ route('bunari.show', $bunar) }}"
                            class="location-link"
                        >

                            <div class="location-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>

                            <div>

                                <div class="location-name">
                                    {{ $bunar->lokacija }}
                                </div>

                                <div class="location-subtitle">
                                    Otvori detalje bunara
                                </div>

                            </div>

                        </a>

                    </td>


                    {{-- Frequencies --}}
                    <td>

                        <div class="metric-cell">

                            <div class="metric-icon frequency">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>

                            <div>
                                <div class="metric-value">
                                    {{ $bunar->frekvencije_count }}
                                </div>

                                <div class="metric-label">
                                    {{ $bunar->frekvencije_count === 1 ? 'zapis' : 'zapisa' }}
                                </div>
                            </div>

                        </div>

                    </td>


                    {{-- Flow --}}
                    <td>

                        <div class="metric-cell">

                            <div class="metric-icon flow">
                                <i class="bi bi-water"></i>
                            </div>

                            <div>
                                <div class="metric-value">
                                    {{ $bunar->potrosnje_count }}
                                </div>

                                <div class="metric-label">
                                    {{ $bunar->potrosnje_count === 1 ? 'zapis' : 'zapisa' }}
                                </div>
                            </div>

                        </div>

                    </td>


                    {{-- Status --}}
                    <td>

                        <span class="status-badge">
                            <span class="status-dot"></span>
                            Aktivan
                        </span>

                    </td>


                    {{-- Actions --}}
                    <td class="text-end">

                        <div class="row-actions">

                            <a
                                href="{{ route('bunari.show', $bunar) }}"
                                class="action-btn view"
                                title="Pregled"
                            >
                                <i class="bi bi-eye"></i>
                            </a>

                            <a
                                href="{{ route('bunari.edit', $bunar) }}"
                                class="action-btn edit"
                                title="Izmeni"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('bunari.destroy', $bunar) }}"
                                method="POST"
                                onsubmit="return confirm('Obrisati bunar {{ $bunar->lokacija }} i sve povezane podatke?');"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="action-btn delete"
                                    title="Obriši"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6">

                        <div class="empty-state">

                            <div class="empty-icon">
                                <i class="bi bi-droplet"></i>
                            </div>

                            @if(request('q'))

                                <strong>Nema rezultata</strong>

                                <span>
                                    Nije pronađen bunar koji odgovara pretrazi.
                                </span>

                                <a
                                    href="{{ route('bunari.index') }}"
                                    class="btn btn-sm btn-outline-secondary mt-2"
                                >
                                    <i class="bi bi-x-lg me-1"></i>
                                    Poništi pretragu
                                </a>

                            @else

                                <strong>Nema unetih bunara</strong>

                                <span>
                                    Dodajte prvi bunar kako biste počeli sa praćenjem podataka.
                                </span>

                                <a
                                    href="{{ route('bunari.create') }}"
                                    class="btn btn-sm btn-primary mt-2"
                                >
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Dodaj prvi bunar
                                </a>

                            @endif

                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}
    @if($bunari->hasPages())

        <div class="pagination-wrapper">

            <div class="pagination-info">

                Prikazano
                <strong>{{ $bunari->firstItem() }}</strong>
                –
                <strong>{{ $bunari->lastItem() }}</strong>
                od
                <strong>{{ $bunari->total() }}</strong>

            </div>

            <div class="custom-pagination">
                {{ $bunari->links() }}
            </div>

        </div>

    @endif

</div>


{{-- Page styles --}}
<style>

    /* =========================
       HEADER
    ========================= */

    .bunar-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
        margin-bottom: 28px;
    }

    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .eyebrow i {
        color: #2563eb;
    }

    .page-title {
        margin: 0;
        font-size: 28px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.6px;
        color: #111827;
    }

    .page-subtitle {
        margin: 6px 0 0;
        color: #9ca3af;
        font-size: 13px;
    }

    .btn-add-main {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 9px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================
       SEARCH
    ========================= */

    .search-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 12px;
        box-shadow: 0 2px 5px rgba(0,0,0,.025);
    }

    .search-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 42px;
    }

    .search-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        background: #f9fafb;
        border-radius: 9px;
    }

    .search-input {
        flex: 1;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        padding: 8px 4px;
        font-size: 13px;
        color: #111827;
    }

    .search-input::placeholder {
        color: #9ca3af;
    }

    .clear-search {
        color: #9ca3af;
        text-decoration: none;
        font-size: 15px;
        padding: 5px;
    }

    .clear-search:hover {
        color: #6b7280;
    }

    .search-button {
        border-radius: 9px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================
       SUMMARY
    ========================= */

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .summary-item {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
    }

    .summary-label {
        color: #9ca3af;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .summary-value {
        color: #111827;
        font-size: 20px;
        font-weight: 750;
        line-height: 1.2;
    }

    .search-result-info {
        color: #9ca3af;
        font-size: 12px;
    }

    .search-result-info i {
        margin-right: 4px;
    }

    .search-result-info strong {
        color: #4b5563;
    }


    /* =========================
       DATA CARD
    ========================= */

    .data-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,.025);
    }

    .data-card-header {
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f0f0f0;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
    }

    .section-title h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .section-title p {
        margin: 3px 0 0;
        font-size: 12px;
        color: #9ca3af;
    }


    /* =========================
       TABLE
    ========================= */

    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table thead th {
        padding: 11px 18px;
        background: #fafafa;
        color: #9ca3af;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
        border-bottom: 1px solid #f0f0f0;
    }

    .modern-table tbody td {
        padding: 14px 18px;
        color: #4b5563;
        font-size: 13px;
        border-bottom: 1px solid #f3f4f6;
        white-space: nowrap;
    }

    .modern-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .modern-table tbody tr {
        transition: background .15s ease;
    }

    .modern-table tbody tr:hover {
        background: #fafafa;
    }


    /* =========================
       WELL
    ========================= */

    .well-id {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 28px;
        padding: 0 8px;
        border-radius: 7px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        color: #6b7280;
        font-size: 11px;
        font-weight: 700;
    }

    .location-link {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        text-decoration: none;
        color: inherit;
    }

    .location-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .location-name {
        color: #111827;
        font-size: 13px;
        font-weight: 700;
    }

    .location-link:hover .location-name {
        color: #2563eb;
    }

    .location-subtitle {
        margin-top: 2px;
        color: #9ca3af;
        font-size: 11px;
    }


    /* =========================
       METRICS
    ========================= */

    .metric-cell {
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    .metric-icon {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .metric-icon.frequency {
        background: #f0fdf4;
        color: #16a34a;
    }

    .metric-icon.flow {
        background: #eff6ff;
        color: #2563eb;
    }

    .metric-value {
        color: #111827;
        font-weight: 700;
        line-height: 1.1;
    }

    .metric-label {
        margin-top: 2px;
        color: #9ca3af;
        font-size: 10px;
    }


    /* =========================
       STATUS
    ========================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #22c55e;
    }


    /* =========================
       ACTIONS
    ========================= */

    .row-actions {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .row-actions form {
        margin: 0;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all .15s ease;
    }

    .action-btn.view {
        color: #2563eb;
    }

    .action-btn.view:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .action-btn.edit {
        color: #6b7280;
    }

    .action-btn.edit:hover {
        background: #f3f4f6;
        color: #111827;
    }

    .action-btn.delete {
        color: #ef4444;
    }

    .action-btn.delete:hover {
        background: #fef2f2;
        border-color: #fecaca;
    }


    /* =========================
       EMPTY STATE
    ========================= */

    .empty-state {
        min-height: 270px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #9ca3af;
        gap: 5px;
    }

    .empty-state strong {
        color: #374151;
        font-size: 14px;
    }

    .empty-state span {
        max-width: 340px;
        font-size: 12px;
    }

    .empty-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #f9fafb;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
        font-size: 21px;
    }


    /* =========================
       PAGINATION
    ========================= */

    .pagination-wrapper {
        padding: 14px 18px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .pagination-info {
        color: #9ca3af;
        font-size: 12px;
        white-space: nowrap;
    }

    .pagination-info strong {
        color: #4b5563;
        font-weight: 600;
    }

    .custom-pagination nav {
        display: flex;
        align-items: center;
    }

    .custom-pagination .pagination {
        margin: 0;
        gap: 4px;
    }

    .custom-pagination .page-item {
        margin: 0;
    }

    .custom-pagination .page-link {
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
        border-radius: 8px !important;
        background: #fff;
        color: #6b7280;
        font-size: 12px;
        text-decoration: none;
        box-shadow: none;
    }

    .custom-pagination .page-link:hover {
        background: #f9fafb;
        color: #111827;
        border-color: #d1d5db;
    }

    .custom-pagination .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .custom-pagination .page-item.disabled .page-link {
        background: #fafafa;
        color: #d1d5db;
        border-color: #f0f0f0;
    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 768px) {

        .bunar-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-add-main {
            width: 100%;
            justify-content: center;
        }

        .search-wrapper {
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1 1 calc(100% - 50px);
        }

        .search-button {
            width: 100%;
            margin-top: 4px;
        }

        .summary-row {
            align-items: flex-start;
            flex-direction: column;
        }

        .data-card-header {
            padding: 16px;
        }

        .modern-table thead th,
        .modern-table tbody td {
            padding-left: 12px;
            padding-right: 12px;
        }

        .pagination-wrapper {
            align-items: flex-start;
            flex-direction: column;
        }

        .custom-pagination {
            width: 100%;
            overflow-x: auto;
        }

    }

</style>

@endsection
