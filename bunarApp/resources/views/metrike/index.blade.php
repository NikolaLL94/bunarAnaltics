@extends('layouts.app')

@section('title', 'Metrike i ušteda')

@section('content')

<div class="metrics-page">

    {{-- Header --}}
    <div class="metrics-header">

        <div>
            <a href="{{ route('bunari.index') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Bunari
            </a>

            <div class="d-flex align-items-center gap-3 mt-3">

                <div class="metrics-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div>
                    <h1>Metrike i ušteda</h1>

                    <p>
                        Analiza potrošnje vode i finansijske koristi korišćenja bunara.
                    </p>
                </div>

            </div>
        </div>

    </div>


    {{-- Filter --}}
    <div class="filter-card">

        <div class="filter-header">

            <div>
                <h5>
                    <i class="bi bi-sliders me-2"></i>
                    Parametri obračuna
                </h5>

                <span>
                    Izaberite bunar i period koji želite da analizirate.
                </span>
            </div>

        </div>


        <form method="GET" action="{{ route('metrike.index') }}">

            <div class="row g-3">

                {{-- Bunar --}}
                <div class="col-lg-3 col-md-6">

                    <label class="form-label">
                        Bunar
                    </label>

                    <select name="bunar_id" class="form-select" required>

                        <option value="">
                            Izaberite bunar
                        </option>

                        @foreach($bunari as $bunar)

                            <option value="{{ $bunar->id }}"
                                @selected($bunarId == $bunar->id)>

                                {{ $bunar->lokacija }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Od --}}
                <div class="col-lg-3 col-md-6">

                    <label class="form-label">
                        Od datuma
                    </label>

                    <input
                        type="date"
                        name="od"
                        value="{{ $od }}"
                        class="form-control"
                        required
                    >

                </div>


                {{-- Do --}}
                <div class="col-lg-3 col-md-6">

                    <label class="form-label">
                        Do datuma
                    </label>

                    <input
                        type="date"
                        name="do"
                        value="{{ $do }}"
                        class="form-control"
                        required
                    >

                </div>


                {{-- Cena --}}
                <div class="col-lg-3 col-md-6">

                    <label class="form-label">
                        Cena gradske vode
                        <span class="text-muted">(RSD/m³)</span>
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="cena_vode"
                            value="{{ $cenaGradskeVode }}"
                            class="form-control"
                            required
                        >

                        <span class="input-group-text">
                            RSD/m³
                        </span>

                    </div>

                </div>

            </div>


            <div class="filter-footer">

                <div class="filter-info">
                    <i class="bi bi-info-circle"></i>

                    Obračun se vrši na osnovu istorije frekvencija bunara.
                </div>

                <button class="btn btn-primary calculate-btn">

                    <i class="bi bi-calculator me-2"></i>

                    Izračunaj

                </button>

            </div>

        </form>

    </div>


    @if($rezultat)

        {{-- Selected period --}}
        <div class="period-banner">

            <div>

                <span class="period-label">
                    ANALIZIRANI PERIOD
                </span>

                <strong>
                    {{ $rezultat['datum_od']->format('d.m.Y') }}
                    —
                    {{ $rezultat['datum_do']->format('d.m.Y') }}
                </strong>

            </div>

            <div class="period-bunar">

                <i class="bi bi-droplet-fill"></i>

                {{ $rezultat['bunar']->lokacija }}

            </div>

        </div>


        {{-- Main metrics --}}
        <div class="row g-3 mb-4">

            {{-- Water --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card">

                    <div class="metric-card-icon water">
                        <i class="bi bi-droplet-fill"></i>
                    </div>

                    <div>

                        <span class="metric-label">
                            UKUPNA KOLIČINA VODE
                        </span>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['ukupno_m3'],
                                0,
                                ',',
                                '.'
                            ) }}

                            <small>m³</small>

                        </div>

                        <span class="metric-description">
                            procenjena količina iz bunara
                        </span>

                    </div>

                </div>

            </div>


            {{-- City water --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card">

                    <div class="metric-card-icon city">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div>

                        <span class="metric-label">
                            GRADSKA VODA
                        </span>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['trosak_gradske_vode'],
                                0,
                                ',',
                                '.'
                            ) }}

                            <small>RSD</small>

                        </div>

                        <span class="metric-description">
                            potencijalni trošak
                        </span>

                    </div>

                </div>

            </div>


            {{-- Well --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card">

                    <div class="metric-card-icon well">
                        <i class="bi bi-water"></i>
                    </div>

                    <div>

                        <span class="metric-label">
                            TROŠAK BUNARA
                        </span>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['trosak_bunara'],
                                0,
                                ',',
                                '.'
                            ) }}

                            <small>RSD</small>

                        </div>

                        <span class="metric-description">
                            trenutno bez troška energije
                        </span>

                    </div>

                </div>

            </div>


            {{-- Savings --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card savings">

                    <div class="metric-card-icon saving">
                        <i class="bi bi-piggy-bank-fill"></i>
                    </div>

                    <div>

                        <span class="metric-label">
                            OSTVARENA UŠTEDA
                        </span>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['usteda'],
                                0,
                                ',',
                                '.'
                            ) }}

                            <small>RSD</small>

                        </div>

                        <span class="metric-description">
                            {{ number_format($rezultat['procenat_ustede'], 1, ',', '.') }}%
                            potencijalnog troška
                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- Monthly overview --}}
        <div class="data-card mb-4">

            <div class="data-card-header">

                <div class="section-title">

                    <div class="section-icon flow">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div>

                        <h5>Mesečni pregled</h5>

                        <p>
                            Procena količine vode i potencijalne uštede po mesecima.
                        </p>

                    </div>

                </div>

            </div>


            <div class="table-responsive">

                <table class="modern-table">

                    <thead>

                        <tr>
                            <th>Period</th>
                            <th>Količina vode</th>
                            <th>Cena gradske vode</th>
                            <th>Ušteda</th>
                        </tr>

                    </thead>

                    <tbody>

                    @foreach($rezultat['mesecni_pregled'] as $mesec)

                        <tr>

                            <td>

                                <div class="month-cell">

                                    <strong>
                                        {{ $mesec['naziv_meseca'] }}
                                    </strong>

                                    <span>
                                        {{ $mesec['godina'] }}
                                    </span>

                                </div>

                            </td>

                            <td>

                                <strong class="water-number">

                                    {{ number_format(
                                        $mesec['kolicina_m3'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                    <small>m³</small>

                                </strong>

                            </td>

                            <td>

                                {{ number_format(
                                    $mesec['cena_gradske_vode'],
                                    0,
                                    ',',
                                    '.'
                                ) }}

                                RSD

                            </td>

                            <td>

                                <span class="saving-value">

                                    <i class="bi bi-arrow-down-circle"></i>

                                    {{ number_format(
                                        $mesec['usteda'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                    RSD

                                </span>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Frequency details --}}
        <div class="data-card">

            <div class="data-card-header">

                <div class="section-title">

                    <div class="section-icon frequency">

                        <i class="bi bi-arrow-repeat"></i>

                    </div>

                    <div>

                        <h5>Uticaj frekvencije</h5>

                        <p>
                            Obračun po periodima različite frekvencije.
                        </p>

                    </div>

                </div>

            </div>


            <div class="table-responsive">

                <table class="modern-table">

                    <thead>

                        <tr>
                            <th>Period</th>
                            <th>Frekvencija</th>
                            <th>Dana</th>
                            <th>Sati</th>
                            <th>Protok</th>
                            <th>Količina</th>
                        </tr>

                    </thead>

                    <tbody>

                    @foreach($rezultat['detalji_frekvencije'] as $detalj)

                        <tr>

                            <td>

                                <span class="date-range">

                                    {{ $detalj['od'] }}

                                    <i class="bi bi-arrow-right"></i>

                                    {{ $detalj['do'] }}

                                </span>

                            </td>

                            <td>

                                <span class="frequency-badge">

                                    {{ number_format(
                                        $detalj['frekvencija'],
                                        1,
                                        ',',
                                        '.'
                                    ) }}

                                    L/s

                                </span>

                            </td>

                            <td>
                                {{ $detalj['broj_dana'] }}
                            </td>

                            <td>
                                {{ number_format(
                                    $detalj['sati'],
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                            <td>

                                {{ number_format(
                                    $detalj['m3_po_satu'],
                                    2,
                                    ',',
                                    '.'
                                ) }}

                                m³/h

                            </td>

                            <td>

                                <strong>

                                    {{ number_format(
                                        $detalj['kolicina_m3'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                    m³

                                </strong>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>


    @else

        {{-- Empty state --}}
        <div class="metrics-empty">

            <div class="empty-icon">

                <i class="bi bi-bar-chart-line"></i>

            </div>

            <h3>Izračunajte uštedu</h3>

            <p>
                Izaberite bunar, period i cenu gradske vode
                kako biste dobili detaljan obračun.
            </p>

        </div>

    @endif

</div>


<style>

.metrics-page {
    max-width: 1500px;
    margin: 0 auto;
}


/* Header */

.metrics-header {
    margin-bottom: 28px;
}

.metrics-icon {
    width: 54px;
    height: 54px;
    border-radius: 15px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #eff6ff;
    color: #2563eb;

    font-size: 22px;
}

.metrics-header h1 {
    margin: 0;

    font-size: 28px;
    font-weight: 700;

    color: #111827;
    letter-spacing: -.5px;
}

.metrics-header p {
    margin: 5px 0 0;

    color: #6b7280;
    font-size: 14px;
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


/* Filter */

.filter-card {
    background: #fff;

    border: 1px solid #e5e7eb;
    border-radius: 16px;

    box-shadow: 0 2px 5px rgba(0,0,0,.025);

    margin-bottom: 22px;
}

.filter-header {
    padding: 20px 22px;

    border-bottom: 1px solid #f0f0f0;
}

.filter-header h5 {
    margin: 0;

    font-size: 15px;
    font-weight: 700;

    color: #111827;
}

.filter-header span {
    display: block;

    margin-top: 4px;

    color: #9ca3af;
    font-size: 12px;
}

.filter-card form {
    padding: 20px 22px;
}

.form-label {
    font-size: 12px;
    font-weight: 700;

    color: #374151;

    margin-bottom: 7px;
}

.form-control,
.form-select {
    border-radius: 9px;
    border-color: #e5e7eb;

    min-height: 42px;

    font-size: 13px;
}

.form-control:focus,
.form-select:focus {
    border-color: #93c5fd;

    box-shadow: 0 0 0 3px rgba(59,130,246,.10);
}

.input-group-text {
    background: #f9fafb;

    border-color: #e5e7eb;

    color: #6b7280;

    font-size: 12px;
}

.filter-footer {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 15px;

    margin-top: 18px;
    padding-top: 18px;

    border-top: 1px solid #f0f0f0;
}

.filter-info {
    color: #9ca3af;

    font-size: 12px;

    display: flex;
    align-items: center;

    gap: 7px;
}

.calculate-btn {
    border-radius: 9px;

    padding: 9px 18px;

    font-size: 13px;
    font-weight: 600;
}


/* Period */

.period-banner {
    background: #111827;

    color: white;

    border-radius: 14px;

    padding: 17px 20px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 18px;
}

.period-label {
    display: block;

    color: #9ca3af;

    font-size: 10px;
    font-weight: 700;

    letter-spacing: .08em;

    margin-bottom: 3px;
}

.period-banner strong {
    font-size: 15px;
}

.period-bunar {
    display: flex;
    align-items: center;
    gap: 8px;

    color: #d1d5db;

    font-size: 13px;
}


/* Metrics */

.metric-card {
    background: #fff;

    border: 1px solid #e5e7eb;
    border-radius: 14px;

    padding: 20px;

    display: flex;
    align-items: center;

    gap: 15px;

    min-height: 125px;

    box-shadow: 0 2px 5px rgba(0,0,0,.025);
}

.metric-card.savings {
    border-color: #bbf7d0;
    background: #fafffb;
}

.metric-card-icon {
    width: 46px;
    height: 46px;

    flex: 0 0 46px;

    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 19px;
}

.metric-card-icon.water {
    background: #eff6ff;
    color: #2563eb;
}

.metric-card-icon.city {
    background: #f3f4f6;
    color: #4b5563;
}

.metric-card-icon.well {
    background: #f0fdf4;
    color: #16a34a;
}

.metric-card-icon.saving {
    background: #dcfce7;
    color: #16a34a;
}

.metric-label {
    display: block;

    color: #9ca3af;

    font-size: 10px;
    font-weight: 700;

    letter-spacing: .05em;
}

.metric-value {
    margin-top: 2px;

    color: #111827;

    font-size: 22px;
    font-weight: 700;

    line-height: 1.2;
}

.metric-value small {
    font-size: 12px;
    font-weight: 600;

    color: #6b7280;
}

.savings .metric-value {
    color: #15803d;
}

.metric-description {
    display: block;

    margin-top: 4px;

    color: #9ca3af;

    font-size: 11px;
}


/* Cards */

.data-card {
    background: #fff;

    border: 1px solid #e5e7eb;
    border-radius: 16px;

    overflow: hidden;

    box-shadow: 0 2px 5px rgba(0,0,0,.025);
}

.data-card-header {
    padding: 19px 20px;

    border-bottom: 1px solid #f0f0f0;

    display: flex;
    align-items: center;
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

.section-icon.flow {
    background: #eff6ff;
    color: #2563eb;
}

.section-icon.frequency {
    background: #f0fdf4;
    color: #16a34a;
}

.section-title h5 {
    margin: 0;

    font-size: 15px;
    font-weight: 700;

    color: #111827;
}

.section-title p {
    margin: 3px 0 0;

    color: #9ca3af;

    font-size: 12px;
}


/* Tables */

.modern-table {
    width: 100%;

    border-collapse: collapse;
}

.modern-table thead th {
    padding: 11px 18px;

    background: #fafafa;

    color: #9ca3af;

    font-size: 10px;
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

.month-cell {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.month-cell strong {
    color: #111827;
}

.month-cell span {
    color: #9ca3af;
    font-size: 11px;
}

.water-number {
    color: #2563eb;
}

.water-number small {
    color: #9ca3af;
    font-weight: 500;
}

.saving-value {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    color: #15803d;

    font-weight: 600;
}

.frequency-badge {
    display: inline-flex;

    align-items: center;

    padding: 5px 8px;

    border-radius: 7px;

    background: #f0fdf4;

    color: #15803d;

    font-size: 11px;

    font-weight: 700;
}

.date-range {
    display: inline-flex;

    align-items: center;

    gap: 7px;

    color: #4b5563;
}


/* Empty */

.metrics-empty {
    background: #fff;

    border: 1px dashed #d1d5db;

    border-radius: 16px;

    min-height: 300px;

    display: flex;

    flex-direction: column;

    justify-content: center;
    align-items: center;

    text-align: center;

    padding: 30px;
}

.metrics-empty .empty-icon {
    width: 54px;
    height: 54px;

    border-radius: 14px;

    background: #f9fafb;

    color: #9ca3af;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 22px;

    margin-bottom: 14px;
}

.metrics-empty h3 {
    margin: 0;

    color: #374151;

    font-size: 17px;
}

.metrics-empty p {
    max-width: 430px;

    margin: 6px 0 0;

    color: #9ca3af;

    font-size: 13px;
}


@media (max-width: 768px) {

    .metrics-header h1 {
        font-size: 24px;
    }

    .filter-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .calculate-btn {
        width: 100%;
    }

    .period-banner {
        align-items: flex-start;
        flex-direction: column;

        gap: 12px;
    }

    .modern-table thead th,
    .modern-table tbody td {
        padding-left: 12px;
        padding-right: 12px;
    }

}

</style>

@endsection
