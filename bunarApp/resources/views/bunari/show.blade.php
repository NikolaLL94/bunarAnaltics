@extends('layouts.app')

@section('title', $bunar->lokacija)

@section('content')

    {{-- Header --}}
    <div class="bunar-header mb-4">
        <div>
            <a href="{{ route('bunari.index') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Bunari
            </a>

            <div class="d-flex align-items-center gap-3 mt-3">
                <div class="bunar-icon">
                    <i class="bi bi-droplet-fill"></i>
                </div>

                <div>
                    <h1 class="bunar-title">{{ $bunar->lokacija }}</h1>

                    <div class="bunar-subtitle">
                        <span class="status-dot"></span>
                        Bunar #{{ $bunar->id }}
                    </div>
                </div>
            </div>
        </div>

        <div class="header-actions">

            <a href="{{ route('bunari.edit', $bunar) }}"
               class="btn btn-light border">
                <i class="bi bi-pencil me-1"></i>
                Izmeni
            </a>

            <form action="{{ route('bunari.destroy', $bunar) }}"
                  method="POST"
                  onsubmit="return confirm('Obrisati bunar i sve povezane podatke?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>
                    Obriši
                </button>

            </form>

        </div>
    </div>


    {{-- Overview --}}
    <div class="row g-3 mb-4">

        {{-- Frekvencije --}}
        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-icon frequency">
                    <i class="bi bi-arrow-repeat"></i>
                </div>

                <div>
                    <div class="stat-label">
                        Frekvencije
                    </div>

                    <div class="stat-value">
                        {{ $bunar->frekvencije->count() }}
                    </div>

                    <div class="stat-description">
                        zapisa merenja
                    </div>
                </div>

            </div>
        </div>


        {{-- Protok --}}
        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-icon flow">
                    <i class="bi bi-water"></i>
                </div>

                <div>
                    <div class="stat-label">
                        Protok
                    </div>

                    <div class="stat-value">
                        {{ $bunar->protoci->total() }}
                    </div>

                    <div class="stat-description">
                        mesečnih zapisa
                    </div>
                </div>

            </div>
        </div>


        {{-- Status --}}
        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-icon calendar">
                    <i class="bi bi-calendar3"></i>
                </div>

                <div>
                    <div class="stat-label">
                        Status
                    </div>

                    <div class="stat-value stat-active">
                        Aktivan
                    </div>

                    <div class="stat-description">
                        bunar je u upotrebi
                    </div>
                </div>

            </div>
        </div>

    </div>


    {{-- Main content --}}
    <div class="row g-4">


        {{-- FREKVENCIJE --}}
        <div class="col-xl-6">

            <div class="data-card">

                <div class="data-card-header">

                    <div class="section-title">

                        <div class="section-icon frequency">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>

                        <div>
                            <h5>Frekvencije merenja</h5>

                            <p>
                                Istorija podešavanja frekvencije
                            </p>
                        </div>

                    </div>


                    <a href="{{ route('frekvencije.create', $bunar) }}"
                       class="btn btn-primary btn-add">

                        <i class="bi bi-plus-lg"></i>
                        <span>Dodaj</span>

                    </a>

                </div>


                <div class="table-responsive">

                    <table class="modern-table">

                        <thead>
                        <tr>
                            <th>Frekvencija</th>
                            <th>Početak</th>
                            <th>Završetak</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                        </thead>


                        <tbody>

                        @forelse($bunar->frekvencije as $f)

                            <tr>

                                <td>
                                    <div class="frequency-value">
                                        {{ rtrim(rtrim(number_format($f->frekvencija, 2, ',', '.'), '0'), ',') }}
                                    </div>
                                </td>


                                <td>
                                    <span class="date-value">
                                        {{ $f->start_date->format('d.m.Y') }}
                                    </span>
                                </td>


                                <td>

                                    @if($f->end_date)

                                        <span class="date-value">
                                            {{ $f->end_date->format('d.m.Y') }}
                                        </span>

                                    @else

                                        <span class="active-badge">
                                            <span></span>
                                            Aktivna
                                        </span>

                                    @endif

                                </td>


                                <td class="text-end">

                                    <div class="row-actions">

                                        <a href="{{ route('frekvencije.edit', [$bunar, $f]) }}"
                                           class="action-btn edit"
                                           title="Izmeni">

                                            <i class="bi bi-pencil"></i>

                                        </a>


                                        <form action="{{ route('frekvencije.destroy', [$bunar, $f]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Obrisati ovu frekvenciju?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete"
                                                    title="Obriši">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </div>

                                        <strong>Nema frekvencija</strong>

                                        <span>
                                            Dodajte prvu frekvenciju merenja.
                                        </span>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>



        {{-- PROTOK --}}
        <div class="col-xl-6">

            <div class="data-card">

                <div class="data-card-header">

                    <div class="section-title">

                        <div class="section-icon flow">
                            <i class="bi bi-water"></i>
                        </div>

                        <div>
                            <h5>Protok</h5>

                            <p>
                                Mesečni podaci o protoku
                            </p>
                        </div>

                    </div>


                    <a href="{{ route('protok.create', $bunar) }}"
                       class="btn btn-primary btn-add">

                        <i class="bi bi-plus-lg"></i>
                        <span>Dodaj</span>

                    </a>

                </div>


                <div class="table-responsive">

                    <table class="modern-table">

                        <thead>
                        <tr>
                            <th>Godina</th>
                            <th>Mesec</th>
                            <th>Dana</th>
                            <th>Sati</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                        </thead>


                        <tbody>

                        @forelse($bunar->protoci as $p)

                            <tr>

                                <td>
                                    <span class="year-value">
                                        {{ $p->godina }}
                                    </span>
                                </td>


                                <td>
                                    <span class="month-value">
                                        {{ \App\Models\Protok::naziviMeseci()[$p->mesec] }}
                                    </span>
                                </td>


                                <td>
                                    {{ $p->broj_dana }}
                                </td>


                                <td>
                                    {{ $p->broj_sati }}
                                </td>


                                <td class="text-end">

                                    <div class="row-actions">

                                        <a href="{{ route('protok.edit', [$bunar, $p]) }}"
                                           class="action-btn edit"
                                           title="Izmeni">

                                            <i class="bi bi-pencil"></i>

                                        </a>


                                        <form action="{{ route('protok.destroy', [$bunar, $p]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Obrisati ovaj zapis protoka?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete"
                                                    title="Obriši">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            <i class="bi bi-water"></i>
                                        </div>

                                        <strong>Nema podataka o protoku</strong>

                                        <span>
                                            Dodajte prvi mesečni zapis.
                                        </span>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if($bunar->protoci->hasPages())

                    <div class="pagination-wrapper">

                        <div class="pagination-info">
                            Prikazano
                            <strong>{{ $bunar->protoci->firstItem() }}</strong>
                            –
                            <strong>{{ $bunar->protoci->lastItem() }}</strong>
                            od
                            <strong>{{ $bunar->protoci->total() }}</strong>
                        </div>


                        <nav aria-label="Paginacija protoka">

                            <ul class="pagination pagination-sm mb-0">

                                {{-- Previous --}}
                                @if ($bunar->protoci->onFirstPage())

                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="bi bi-chevron-left"></i>
                                        </span>
                                    </li>

                                @else

                                    <li class="page-item">
                                        <a class="page-link"
                                           href="{{ $bunar->protoci->previousPageUrl() }}">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    </li>

                                @endif


                                {{-- Pages --}}
                                @foreach ($bunar->protoci->getUrlRange(
                                    max(1, $bunar->protoci->currentPage() - 2),
                                    min($bunar->protoci->lastPage(), $bunar->protoci->currentPage() + 2)
                                ) as $page => $url)

                                    @if ($page == $bunar->protoci->currentPage())

                                        <li class="page-item active">
                                            <span class="page-link">
                                                {{ $page }}
                                            </span>
                                        </li>

                                    @else

                                        <li class="page-item">
                                            <a class="page-link"
                                               href="{{ $url }}">
                                                {{ $page }}
                                            </a>
                                        </li>

                                    @endif

                                @endforeach


                                {{-- Next --}}
                                @if ($bunar->protoci->hasMorePages())

                                    <li class="page-item">
                                        <a class="page-link"
                                           href="{{ $bunar->protoci->nextPageUrl() }}">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>

                                @else

                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="bi bi-chevron-right"></i>
                                        </span>
                                    </li>

                                @endif

                            </ul>

                        </nav>

                    </div>

                @endif

            </div>

        </div>

    </div>



    {{-- Styles --}}
    <style>

        .bunar-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
        }


        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }


        .back-link:hover {
            color: #111827;
        }


        .bunar-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            font-size: 22px;
        }


        .bunar-title {
            margin: 0;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #111827;
        }


        .bunar-subtitle {
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 7px;
            color: #6b7280;
            font-size: 13px;
        }


        .status-dot {
            width: 7px;
            height: 7px;
            background: #22c55e;
            border-radius: 50%;
        }


        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }


        .header-actions form {
            margin: 0;
        }


        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            height: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,.03);
        }


        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }


        .stat-icon.frequency,
        .section-icon.frequency {
            background: #f0fdf4;
            color: #16a34a;
        }


        .stat-icon.flow,
        .section-icon.flow {
            background: #eff6ff;
            color: #2563eb;
        }


        .stat-icon.calendar {
            background: #faf5ff;
            color: #9333ea;
        }


        .stat-label {
            color: #6b7280;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
        }


        .stat-value {
            margin-top: 1px;
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }


        .stat-active {
            color: #16a34a;
            font-size: 18px;
        }


        .stat-description {
            color: #9ca3af;
            font-size: 12px;
        }


        .data-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
            height: 100%;
        }


        .data-card-header {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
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


        .btn-add {
            border-radius: 9px;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
        }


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
            padding: 15px 18px;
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


        .frequency-value {
            font-size: 15px;
            font-weight: 700;
            color: #111827;
        }


        .date-value {
            color: #4b5563;
        }


        .year-value {
            font-weight: 600;
            color: #374151;
        }


        .month-value {
            font-weight: 600;
            color: #111827;
        }


        .active-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 7px;
            background: #f0fdf4;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
        }


        .active-badge span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
        }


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
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all .15s ease;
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


        .empty-state {
            min-height: 190px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #9ca3af;
            gap: 4px;
        }


        .empty-state strong {
            color: #4b5563;
            font-size: 14px;
        }


        .empty-state span {
            font-size: 12px;
        }


        .empty-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f9fafb;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            font-size: 18px;
        }


        /* ==============================
           PAGINATION
        ============================== */

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 18px;
            border-top: 1px solid #f0f0f0;
            background: #fff;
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


        .pagination {
            display: flex;
            align-items: center;
            gap: 4px;
        }


        .pagination .page-item {
            margin: 0;
        }


        .pagination .page-link {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px !important;
            border: 1px solid #e5e7eb;

            background: #fff;
            color: #6b7280;

            font-size: 12px;
            font-weight: 600;

            box-shadow: none;
        }


        .pagination .page-link:hover {
            background: #f9fafb;
            color: #111827;
            border-color: #d1d5db;
        }


        .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }


        .pagination .page-item.disabled .page-link {
            background: #f9fafb;
            color: #d1d5db;
            border-color: #f0f0f0;
        }


        @media (max-width: 768px) {

            .bunar-header {
                align-items: flex-start;
                flex-direction: column;
            }


            .header-actions {
                width: 100%;
            }


            .header-actions .btn {
                flex: 1;
            }


            .bunar-title {
                font-size: 23px;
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
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }


            .pagination-info {
                order: 2;
            }


            .pagination {
                order: 1;
            }

        }

    </style>

@endsection
