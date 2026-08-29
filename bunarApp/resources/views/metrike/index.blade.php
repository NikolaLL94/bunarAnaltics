@extends('layouts.app')

@section('title', 'Kalkulacija uštede')

@section('content')

<div class="metrics-page">

    {{-- HEADER --}}
    <div class="metrics-header mb-4">

        <div>
            <h1 class="metrics-title">
                Kalkulacija uštede
            </h1>

            <p class="metrics-subtitle">
                Procena uštede korišćenjem vode iz bunara umesto gradske vode
            </p>
        </div>

    </div>


    {{-- FILTER --}}
    <div class="filter-card mb-4">

        <form method="GET"
              action="{{ route('metrike.index') }}">

            <div class="row g-3 align-items-end">

                {{-- Bunar --}}
                <div class="col-lg-3 col-md-6">

                    <label class="form-label">
                        Bunar
                    </label>

                    <select name="bunar_id"
                            class="form-select">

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
                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        Period od
                    </label>

                    <input type="date"
                           name="od"
                           value="{{ $od }}"
                           class="form-control">

                </div>


                {{-- Do --}}
                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        Period do
                    </label>

                    <input type="date"
                           name="do"
                           value="{{ $do }}"
                           class="form-control">

                </div>


                {{-- Cena --}}
                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        Cena gradske vode
                    </label>

                    <div class="input-group">

                        <input type="number"
                               step="0.01"
                               min="0"
                               name="cena_vode"
                               value="{{ $cenaGradskeVode }}"
                               class="form-control">

                        <span class="input-group-text">
                            RSD/m³
                        </span>

                    </div>

                </div>


                {{-- Dugme --}}
                <div class="col-lg-3">

                    <button type="submit"
                            class="btn btn-primary calculate-btn w-100">

                        <i class="bi bi-calculator"></i>

                        Izračunaj uštedu

                    </button>

                </div>

            </div>

        </form>

    </div>


    @if($rezultat)

        {{-- PERIOD --}}
        <div class="period-info mb-4">

            <div class="period-icon">
                <i class="bi bi-calendar-range"></i>
            </div>

            <div>

                <div class="period-label">
                    Izabrani period
                </div>

                <div class="period-value">

                    {{ $rezultat['datum_od']->format('d.m.Y') }}

                    <span>→</span>

                    {{ $rezultat['datum_do']->format('d.m.Y') }}

                </div>

            </div>

        </div>


        {{-- GLAVNE METRIKE --}}
        <div class="row g-3 mb-4">


            {{-- Prosečna potrošnja --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card">

                    <div class="metric-icon historical">
                        <i class="bi bi-bar-chart"></i>
                    </div>

                    <div>

                        <div class="metric-label">
                            Prosek gradske vode
                        </div>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['prosecna_msecna_potrosnja'],
                                2,
                                ',',
                                '.'
                            ) }}

                        </div>

                        <div class="metric-description">
                            m³ mesečno
                        </div>

                    </div>

                </div>

            </div>


            {{-- Bunar --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card">

                    <div class="metric-icon water">
                        <i class="bi bi-droplet-fill"></i>
                    </div>

                    <div>

                        <div class="metric-label">
                            Voda iz bunara
                        </div>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['ukupno_m3_bunar'],
                                2,
                                ',',
                                '.'
                            ) }}

                        </div>

                        <div class="metric-description">
                            m³ za period
                        </div>

                    </div>

                </div>

            </div>


            {{-- Pokrivenost --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card">

                    <div class="metric-icon coverage">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                    <div>

                        <div class="metric-label">
                            Zamenjeno bunarom
                        </div>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['ukupno_pokriveno_bunarom'],
                                2,
                                ',',
                                '.'
                            ) }}

                        </div>

                        <div class="metric-description">
                            m³ gradske vode
                        </div>

                    </div>

                </div>

            </div>


            {{-- Ušteda --}}
            <div class="col-xl-3 col-md-6">

                <div class="metric-card savings">

                    <div class="metric-icon money">
                        <i class="bi bi-piggy-bank"></i>
                    </div>

                    <div>

                        <div class="metric-label">
                            Procena uštede
                        </div>

                        <div class="metric-value">

                            {{ number_format(
                                $rezultat['usteda'],
                                0,
                                ',',
                                '.'
                            ) }}

                            <span class="metric-unit">
                                RSD
                            </span>

                        </div>

                        <div class="metric-description">

                            {{ number_format(
                                $rezultat['procenat_ustede'],
                                1,
                                ',',
                                '.'
                            ) }}%

                            ukupnog troška

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- PREGLED --}}
        <div class="data-card">

            <div class="data-card-header">

                <div class="section-title">

                    <div class="section-icon">
                        <i class="bi bi-table"></i>
                    </div>

                    <div>

                        <h5>
                            Mesečni pregled
                        </h5>

                        <p>
                            Projekcija potrošnje i uštede po mesecima
                        </p>

                    </div>

                </div>

            </div>


            <div class="table-responsive">

                <table class="modern-table">

                    <thead>

                        <tr>

                            <th>
                                Period
                            </th>

                            <th class="text-end">
                                Dana
                            </th>

                            <th class="text-end">
                                Protok
                            </th>

                            <th class="text-end">
                                Bunar
                            </th>

                            <th class="text-end">
                                Gradska voda
                            </th>

                            <th class="text-end">
                                Trošak gradske vode
                            </th>

                            <th class="text-end">
                                Ušteda
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($rezultat['mesecni_pregled'] as $mesec)

                        <tr>

                            {{-- Mesec --}}
                            <td>

                                <div class="month-main">

                                    {{ $mesec['naziv_meseca'] }}

                                </div>

                                <div class="month-year">

                                    {{ $mesec['godina'] }}

                                </div>

                            </td>


                            {{-- Dani --}}
                            <td class="text-end">

                                {{ $mesec['broj_dana'] }}

                            </td>


                            {{-- Protok --}}
                            <td class="text-end">

                                @if($mesec['protok_ls'] !== null)

                                    <strong>
                                        {{ number_format(
                                            $mesec['protok_ls'],
                                            2,
                                            ',',
                                            '.'
                                        ) }}
                                    </strong>

                                    <span class="unit">
                                        L/s
                                    </span>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Bunar --}}
                            <td class="text-end">

                                <strong>
                                    {{ number_format(
                                        $mesec['bunar_m3'],
                                        2,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>

                                <span class="unit">
                                    m³
                                </span>

                            </td>


                            {{-- Gradska voda --}}
                            <td class="text-end">

                                <strong>
                                    {{ number_format(
                                        $mesec['gradska_voda_m3'],
                                        2,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>

                                <span class="unit">
                                    m³
                                </span>

                            </td>


                            {{-- Trošak --}}
                            <td class="text-end">

                                <strong>
                                    {{ number_format(
                                        $mesec['gradska_voda_trosak'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>

                                <span class="unit">
                                    RSD
                                </span>

                            </td>


                            {{-- Ušteda --}}
                            <td class="text-end">

                                <div class="saving-value">

                                    {{ number_format(
                                        $mesec['usteda'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                    <span>
                                        RSD
                                    </span>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7">

                                <div class="empty-state">

                                    <div class="empty-icon">
                                        <i class="bi bi-bar-chart"></i>
                                    </div>

                                    <strong>
                                        Nema podataka
                                    </strong>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>


                    {{-- TOTAL --}}
                    <tfoot>

                        <tr>

                            <td>
                                <strong>
                                    UKUPNO
                                </strong>
                            </td>

                            <td></td>

                            <td></td>

                            <td class="text-end">

                                <strong>

                                    {{ number_format(
                                        $rezultat['ukupno_m3_bunar'],
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                    <span class="unit">
                                        m³
                                    </span>

                                </strong>

                            </td>

                            <td class="text-end">

                                <strong>

                                    {{ number_format(
                                        $rezultat['ukupno_m3_gradska_voda'],
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                    <span class="unit">
                                        m³
                                    </span>

                                </strong>

                            </td>

                            <td class="text-end">

                                <strong>

                                    {{ number_format(
                                        $rezultat['ukupan_trosak_gradske_vode'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                    <span class="unit">
                                        RSD
                                    </span>

                                </strong>

                            </td>

                            <td class="text-end">

                                <strong class="total-saving">

                                    {{ number_format(
                                        $rezultat['usteda'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                    <span>
                                        RSD
                                    </span>

                                </strong>

                            </td>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>


        {{-- OBJAŠNJENJE --}}
        {{-- OBJAŠNJENJE KALKULACIJE --}}
        <div class="calculation-section mt-4">

            <div class="calculation-header">

                <div class="calculation-header-icon">
                    <i class="bi bi-calculator"></i>
                </div>

                <div>
                    <h4>
                        Kako je obračunata ušteda?
                    </h4>

                    <p>
                        Kalkulacija se zasniva na istorijskoj potrošnji gradske vode
                        i procenjenoj količini vode koju bunar može da obezbedi.
                    </p>
                </div>

            </div>


            <div class="calculation-steps">


                {{-- 1 --}}
                <div class="calculation-step">

                    <div class="step-number">
                        1
                    </div>

                    <div class="step-content">

                        <h5>
                            Prosečna potrošnja gradske vode
                        </h5>

                        <p>
                            Koristi se istorijska potrošnja gradske vode iz perioda
                            pre korišćenja bunara. Na osnovu tih podataka računa se
                            <strong>prosečna mesečna potrošnja</strong>.
                        </p>

                        <div class="formula-box">

                            <span class="formula-label">
                                Prosečna mesečna potrošnja
                            </span>

                            <strong>
                                Ukupna istorijska potrošnja ÷ broj meseci
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- 2 --}}
                <div class="calculation-step">

                    <div class="step-number">
                        2
                    </div>

                    <div class="step-content">

                        <h5>
                            Protok bunara
                        </h5>

                        <p>
                            Za svaki mesec koristi se protok aktivan u tom periodu.
                            Protok je izražen u
                            <strong>litrima u sekundi (L/s)</strong>.
                        </p>

                    </div>

                </div>


                {{-- 3 --}}
                <div class="calculation-step">

                    <div class="step-number">
                        3
                    </div>

                    <div class="step-content">

                        <h5>
                            Vreme rada bunara
                        </h5>

                        <p>
                            Pretpostavlja se da bunar radi
                            <strong>7 sati dnevno</strong>.
                            Broj dana zavisi od konkretnog meseca
                            (28, 29, 30 ili 31 dan).
                        </p>

                        <div class="formula-box">

                            <span class="formula-label">
                                Vreme rada
                            </span>

                            <strong>
                                Broj dana u mesecu × 7 sati
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- 4 --}}
                <div class="calculation-step">

                    <div class="step-number">
                        4
                    </div>

                    <div class="step-content">

                        <h5>
                            Količina vode iz bunara
                        </h5>

                        <p>
                            Protok u L/s prvo se pretvara u količinu vode koja se
                            dobije za vreme rada bunara.
                        </p>

                        <div class="formula-box formula-main">

                            <span class="formula-label">
                                Obračun
                            </span>

                            <strong>
                                Protok × 3.600 × 7 × broj dana ÷ 1.000 = m³
                            </strong>

                        </div>

                        <div class="formula-explanation">

                            <div>
                                <strong>3.600</strong>
                                <span>sekundi u jednom satu</span>
                            </div>

                            <div>
                                <strong>7</strong>
                                <span>sati rada dnevno</span>
                            </div>

                            <div>
                                <strong>broj dana</strong>
                                <span>broj dana u konkretnom mesecu</span>
                            </div>

                            <div>
                                <strong>÷ 1.000</strong>
                                <span>pretvaranje litara u m³</span>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- 5 --}}
                <div class="calculation-step">

                    <div class="step-number">
                        5
                    </div>

                    <div class="step-content">

                        <h5>
                            Koliko gradske vode je zamenjeno?
                        </h5>

                        <p>
                            Količina vode koju je obezbedio bunar predstavlja količinu
                            gradske vode koju više nije potrebno kupovati, odnosno
                            količinu koja može biti
                            <strong>zamenjena vodom iz bunara</strong>.
                        </p>

                        <p>
                            Ako je bunar obezbedio manje vode od prosečne mesečne
                            potrošnje, računa se samo količina koju je bunar stvarno
                            obezbedio.
                        </p>

                        <div class="formula-box">

                            <span class="formula-label">
                                Zamenjena količina
                            </span>

                            <strong>
                                min(voda iz bunara, prosečna potrošnja)
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- 6 --}}
                <div class="calculation-step calculation-step-last">

                    <div class="step-number">
                        6
                    </div>

                    <div class="step-content">

                        <h5>
                            Vrednost uštede
                        </h5>

                        <p>
                            Na kraju se količina gradske vode koju je bunar zamenio
                            množi sa cenom gradske vode koju ste uneli u kalkulaciju.
                        </p>

                        <div class="formula-box formula-saving">

                            <span class="formula-label">
                                Konačna ušteda
                            </span>

                            <strong>
                                Zamenjena količina vode × cena gradske vode
                                = ušteda u RSD
                            </strong>

                        </div>

                    </div>

                </div>


            </div>

        </div>

 {{-- OBJAŠNJENJE2 --}}
        <div class="calculation-note mt-4">

            <div class="note-icon">
                <i class="bi bi-calculator"></i>
            </div>

            <div class="calculation-content">

                <strong class="calculation-title">
                    Kako je obračunata procenjena ušteda?
                </strong>

                <p class="calculation-intro">
                    Ušteda se procenjuje tako što se količina vode koju bi u
                    izabranom periodu obezbedio bunar upoređuje sa cenom iste
                    količine vode iz gradskog vodovoda.
                </p>


                <div class="calculation-steps">

                    {{-- KORAK 1 --}}
                    <div class="calculation-step">

                        <div class="step-number">
                            1
                        </div>

                        <div class="step-content">

                            <div class="step-title">
                                Prosečna potrošnja gradske vode
                            </div>

                            <div class="step-text">

                                Koristi se istorijska potrošnja gradske vode iz
                                perioda pre korišćenja bunara.

                                <br>

                                Na osnovu tih podataka računa se
                                <strong>prosečna mesečna potrošnja</strong>.

                            </div>

                            <div class="formula-box">

                                <span class="formula-label">
                                    Prosečna mesečna potrošnja
                                </span>

                                <strong>
                                    Ukupna istorijska potrošnja ÷ broj meseci
                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- KORAK 2 --}}
                    <div class="calculation-step">

                        <div class="step-number">
                            2
                        </div>

                        <div class="step-content">

                            <div class="step-title">
                                Protok bunara
                            </div>

                            <div class="step-text">

                                Za svaki mesec koristi se protok aktivan u tom
                                periodu.

                                <br>

                                Protok je izražen u
                                <strong>litrima u sekundi (L/s)</strong>.

                            </div>

                        </div>

                    </div>


                    {{-- KORAK 3 --}}
                    <div class="calculation-step">

                        <div class="step-number">
                            3
                        </div>

                        <div class="step-content">

                            <div class="step-title">
                                Vreme rada bunara
                            </div>

                            <div class="step-text">

                                Pretpostavlja se da bunar radi
                                <strong>7 sati dnevno</strong>.

                                <br>

                                Broj dana zavisi od konkretnog meseca
                                (28, 29, 30 ili 31 dan).

                            </div>

                            <div class="formula-box">

                                <span class="formula-label">
                                    Vreme rada
                                </span>

                                <strong>
                                    Broj dana u mesecu × 7 sati
                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- KORAK 4 --}}
                    <div class="calculation-step">

                        <div class="step-number">
                            4
                        </div>

                        <div class="step-content">

                            <div class="step-title">
                                Količina vode iz bunara
                            </div>

                            <div class="step-text">

                                Protok u L/s prvo se pretvara u količinu vode
                                koja se dobije za vreme rada bunara.

                            </div>

                            <div class="formula-box highlight">

                                <span class="formula-label">
                                    Obračun
                                </span>

                                <strong>
                                    Protok × 3.600 × 7 × broj dana ÷ 1.000 = m³
                                </strong>

                            </div>

                            <div class="formula-explanation">

                                <div>
                                    <strong>3.600</strong>
                                    <span>sekundi u jednom satu</span>
                                </div>

                                <div>
                                    <strong>7</strong>
                                    <span>sati rada dnevno</span>
                                </div>

                                <div>
                                    <strong>broj dana</strong>
                                    <span>broj dana u konkretnom mesecu</span>
                                </div>

                                <div>
                                    <strong>÷ 1.000</strong>
                                    <span>pretvaranje litara u m³</span>
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- KORAK 5 --}}
                    <div class="calculation-step">

                        <div class="step-number">
                            5
                        </div>

                        <div class="step-content">

                            <div class="step-title">
                                Koliko gradske vode je zamenjeno?
                            </div>

                            <div class="step-text">

                                Količina vode koju je obezbedio bunar predstavlja
                                količinu gradske vode koju više nije potrebno
                                kupovati, odnosno količinu koja može biti
                                <strong>zamenjena vodom iz bunara</strong>.

                                <br><br>

                                Ako je bunar obezbedio manje vode od prosečne
                                mesečne potrošnje, računa se samo količina koju
                                je bunar stvarno obezbedio.

                            </div>

                            <div class="formula-box">

                                <span class="formula-label">
                                    Zamenjena količina
                                </span>

                                <strong>
                                    min(voda iz bunara, prosečna potrošnja)
                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- KORAK 6 --}}
                    <div class="calculation-step">

                        <div class="step-number">
                            6
                        </div>

                        <div class="step-content">

                            <div class="step-title">
                                Vrednost uštede
                            </div>

                            <div class="step-text">

                                Na kraju se količina gradske vode koju je bunar
                                zamenio množi sa cenom gradske vode koju ste
                                uneli u kalkulaciju.

                            </div>

                            <div class="formula-box saving-formula">

                                <span class="formula-label">
                                    Konačna ušteda
                                </span>

                                <strong>
                                    Zamenjena količina vode × cena gradske vode
                                    = ušteda u RSD
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- PRIMER --}}
                <div class="calculation-example">

                    <div class="example-title">
                        <i class="bi bi-lightbulb"></i>
                        Primer obračuna
                    </div>

                    <p>

                        Ako bunar ima protok od
                        <strong>10 L/s</strong>,
                        radi
                        <strong>7 sati dnevno</strong>,
                        a mesec ima
                        <strong>30 dana</strong>:

                    </p>

                    <div class="example-formula">

                        10 × 3.600 × 7 × 30 ÷ 1.000

                        <span>=</span>

                        <strong>
                            7.560 m³
                        </strong>

                    </div>

                    <p>

                        To znači da bi bunar za taj mesec mogao da obezbedi
                        približno <strong>7.560 m³ vode</strong>.

                        Ako je cena gradske vode
                        <strong>{{ number_format($cenaGradskeVode, 2, ',', '.') }} RSD/m³</strong>,
                        potencijalna vrednost te količine vode iznosi:

                    </p>

                    <div class="example-result">

                        7.560 ×
                        {{ number_format($cenaGradskeVode, 2, ',', '.') }}

                        =

                        <strong>
                            {{ number_format(
                                7560 * $cenaGradskeVode,
                                0,
                                ',',
                                '.'
                            ) }}
                            RSD
                        </strong>

                    </div>

                    <small>
                        * Primer koristi protok od 10 L/s. Stvarni obračun za
                        svaki mesec koristi protok i broj dana koji odgovaraju
                        izabranom periodu.
                    </small>

                </div>


                <div class="calculation-footer">

                    <i class="bi bi-info-circle"></i>

                    <span>
                        Kalkulacija predstavlja procenu potencijalne uštede.
                        Troškovi rada bunara, električne energije, održavanja
                        i amortizacije nisu uključeni u ovu procenu.
                    </span>

                </div>

            </div>

        </div>

    @else

        {{-- EMPTY --}}
        <div class="empty-calculation">

            <div class="empty-calculation-icon">

                <i class="bi bi-calculator"></i>

            </div>

            <h4>
                Izaberite bunar i period
            </h4>

            <p>
                Unesite parametre iznad da biste dobili procenu
                količine vode iz bunara i ostvarene uštede.
            </p>

        </div>

    @endif

</div>


<style>

.metrics-page {
    max-width: 1500px;
    margin: 0 auto;
}


/* HEADER */

.metrics-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
}

.metrics-title {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -.5px;
    color: #111827;
}

.metrics-subtitle {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 14px;
}


/* FILTER */

.filter-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,.025);
}

.form-label {
    margin-bottom: 7px;
    color: #374151;
    font-size: 12px;
    font-weight: 600;
}

.form-control,
.form-select {
    min-height: 40px;
    border-color: #e5e7eb;
    border-radius: 9px;
    font-size: 13px;
}

.form-control:focus,
.form-select:focus {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(37,99,235,.08);
}

.input-group-text {
    background: #f9fafb;
    border-color: #e5e7eb;
    color: #6b7280;
    font-size: 12px;
}

.calculate-btn {
    min-height: 40px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}


/* PERIOD */

.period-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
}

.period-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
}

.period-label {
    color: #9ca3af;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: .04em;
}

.period-value {
    margin-top: 2px;
    color: #111827;
    font-size: 14px;
    font-weight: 600;
}

.period-value span {
    margin: 0 8px;
    color: #9ca3af;
}


/* METRIC CARDS */

.metric-card {
    min-height: 125px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 1px 2px rgba(0,0,0,.03);
}

.metric-icon {
    flex: 0 0 auto;
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.metric-icon.historical {
    background: #f3f4f6;
    color: #6b7280;
}

.metric-icon.water {
    background: #eff6ff;
    color: #2563eb;
}

.metric-icon.coverage {
    background: #f0fdf4;
    color: #16a34a;
}

.metric-icon.money {
    background: #f0fdf4;
    color: #16a34a;
}

.metric-label {
    color: #6b7280;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.metric-value {
    margin-top: 2px;
    color: #111827;
    font-size: 21px;
    font-weight: 700;
}

.metric-unit {
    font-size: 12px;
    font-weight: 600;
}

.metric-description {
    color: #9ca3af;
    font-size: 11px;
}


/* DATA CARD */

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
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-title h5 {
    margin: 0;
    color: #111827;
    font-size: 15px;
    font-weight: 700;
}

.section-title p {
    margin: 3px 0 0;
    color: #9ca3af;
    font-size: 12px;
}


/* TABLE */

.table-responsive {
    overflow-x: auto;
}

.modern-table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
}

.modern-table thead th {
    padding: 11px 18px;
    background: #fafafa;
    border-bottom: 1px solid #f0f0f0;
    color: #9ca3af;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    white-space: nowrap;
}

.modern-table tbody td {
    padding: 14px 18px;
    border-bottom: 1px solid #f3f4f6;
    color: #4b5563;
    font-size: 13px;
    white-space: nowrap;
}

.modern-table tbody tr:hover {
    background: #fafafa;
}

.modern-table tfoot td {
    padding: 15px 18px;
    background: #f8fafc;
    border-top: 1px solid #e5e7eb;
    color: #111827;
    font-size: 13px;
}

.month-main {
    color: #111827;
    font-weight: 700;
}

.month-year {
    margin-top: 2px;
    color: #9ca3af;
    font-size: 11px;
}

.unit {
    margin-left: 3px;
    color: #9ca3af;
    font-size: 11px;
}

.saving-value {
    color: #16a34a;
    font-weight: 700;
}

.saving-value span,
.total-saving span {
    color: #6b7280;
    font-size: 11px;
    font-weight: 600;
}

.total-saving {
    color: #16a34a;
}


/* NOTE */

.calculation-note {
    display: flex;
    gap: 13px;
    padding: 17px 19px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
}

.note-icon {
    flex: 0 0 auto;
    color: #2563eb;
    font-size: 17px;
}

.calculation-note strong {
    color: #374151;
    font-size: 13px;
}

.calculation-note p {
    margin: 5px 0 0;
    color: #6b7280;
    font-size: 12px;
    line-height: 1.6;
}


/* EMPTY */

.empty-calculation {
    min-height: 320px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 30px;
}

.empty-calculation-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-bottom: 15px;
}

.empty-calculation h4 {
    margin: 0;
    color: #374151;
    font-size: 16px;
    font-weight: 700;
}

.empty-calculation p {
    max-width: 480px;
    margin: 7px 0 0;
    color: #9ca3af;
    font-size: 13px;
    line-height: 1.5;
}


/* RESPONSIVE */

@media (max-width: 768px) {

    .metrics-title {
        font-size: 23px;
    }

    .filter-card {
        padding: 16px;
    }

    .metric-card {
        min-height: 105px;
        padding: 16px;
    }

    .data-card-header {
        padding: 16px;
    }

    .modern-table thead th,
    .modern-table tbody td,
    .modern-table tfoot td {
        padding-left: 12px;
        padding-right: 12px;
    }


/* ==============================
   CALCULATION EXPLANATION
============================== */

.calculation-note {
    display: flex;
    gap: 16px;
    padding: 22px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
}

.note-icon {
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.calculation-content {
    flex: 1;
    min-width: 0;
}

.calculation-title {
    display: block;
    color: #111827;
    font-size: 15px;
    font-weight: 700;
}

.calculation-intro {
    margin: 7px 0 20px;
    color: #6b7280;
    font-size: 13px;
    line-height: 1.6;
}


/* STEPS */

.calculation-steps {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.calculation-step {
    display: flex;
    gap: 14px;
    position: relative;
    padding-bottom: 22px;
}

.calculation-step:last-child {
    padding-bottom: 0;
}

.calculation-step:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 15px;
    top: 32px;
    bottom: 0;
    width: 1px;
    background: #dbe3ed;
}

.step-number {
    position: relative;
    z-index: 1;
    flex: 0 0 auto;
    width: 31px;
    height: 31px;
    border-radius: 50%;
    background: #fff;
    border: 1px solid #dbe3ed;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}

.step-content {
    flex: 1;
    min-width: 0;
}

.step-title {
    color: #111827;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 5px;
}

.step-text {
    color: #6b7280;
    font-size: 12px;
    line-height: 1.65;
}

.step-text strong {
    color: #374151;
}


/* FORMULA */

.formula-box {
    margin-top: 10px;
    padding: 11px 14px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.formula-label {
    color: #9ca3af;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.formula-box strong {
    color: #374151;
    font-size: 12px;
    text-align: right;
}

.formula-box.highlight {
    background: #eff6ff;
    border-color: #dbeafe;
}

.formula-box.highlight strong {
    color: #1d4ed8;
}

.saving-formula {
    background: #f0fdf4;
    border-color: #dcfce7;
}

.saving-formula strong {
    color: #15803d;
}


}

</style>

<style>

/* FORMULA EXPLANATION */

.formula-explanation {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-top: 9px;
}

.formula-explanation > div {
    padding: 9px 10px;
    background: rgba(255,255,255,.7);
    border-radius: 8px;
}

.formula-explanation strong {
    display: block;
    color: #374151;
    font-size: 12px;
}

.formula-explanation span {
    display: block;
    margin-top: 2px;
    color: #9ca3af;
    font-size: 10px;
    line-height: 1.4;
}


/* EXAMPLE */

.calculation-example {
    margin-top: 22px;
    padding: 16px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 11px;
}

.example-title {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #374151;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 9px;
}

.example-title i {
    color: #f59e0b;
}

.calculation-example p {
    margin: 6px 0;
    color: #6b7280;
    font-size: 12px;
    line-height: 1.6;
}

.example-formula {
    margin: 12px 0;
    padding: 12px;
    background: #f8fafc;
    border-radius: 8px;
    color: #374151;
    font-size: 13px;
    text-align: center;
    font-weight: 600;
}

.example-formula span {
    margin: 0 8px;
    color: #9ca3af;
}

.example-formula strong {
    color: #2563eb;
}

.example-result {
    margin-top: 10px;
    padding: 12px;
    background: #f0fdf4;
    border: 1px solid #dcfce7;
    border-radius: 8px;
    color: #374151;
    font-size: 13px;
    text-align: center;
}

.example-result strong {
    color: #15803d;
}

.calculation-example small {
    display: block;
    margin-top: 10px;
    color: #9ca3af;
    font-size: 10px;
    line-height: 1.5;
}


/* FOOTER */

.calculation-footer {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #e5e7eb;
    color: #9ca3af;
    font-size: 11px;
    line-height: 1.5;
}

.calculation-footer i {
    flex: 0 0 auto;
    margin-top: 1px;
    color: #6b7280;
}


/* RESPONSIVE */

@media (max-width: 768px) {

    .calculation-note {
        padding: 16px;
    }

    .formula-box {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }

    .formula-box strong {
        text-align: left;
    }

    .formula-explanation {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 480px) {

    .calculation-note {
        gap: 10px;
    }

    .note-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .formula-explanation {
        grid-template-columns: 1fr;
    }

}
</style>

<style>
/* ==========================================
   CALCULATION EXPLANATION
========================================== */

.calculation-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,.025);
}


/* HEADER */

.calculation-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
    background: #fff;
}

.calculation-header-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 auto;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;

    background: #eff6ff;
    color: #2563eb;

    font-size: 18px;
}

.calculation-header h4 {
    margin: 0;

    color: #111827;

    font-size: 16px;
    font-weight: 700;
}

.calculation-header p {
    margin: 4px 0 0;

    color: #9ca3af;

    font-size: 12px;
    line-height: 1.5;
}


/* STEPS */

.calculation-steps {
    padding: 4px 20px;
}

.calculation-step {
    display: flex;
    gap: 17px;

    padding: 22px 0;

    border-bottom: 1px solid #f3f4f6;
}

.calculation-step-last {
    border-bottom: 0;
}


/* NUMBER */

.step-number {
    width: 32px;
    height: 32px;

    flex: 0 0 auto;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-top: 1px;

    border-radius: 9px;

    background: #f3f4f6;
    color: #374151;

    font-size: 13px;
    font-weight: 700;
}


/* CONTENT */

.step-content {
    min-width: 0;
    flex: 1;
}

.step-content h5 {
    margin: 0 0 6px;

    color: #111827;

    font-size: 14px;
    font-weight: 700;
}

.step-content p {
    max-width: 900px;

    margin: 0 0 10px;

    color: #6b7280;

    font-size: 12px;
    line-height: 1.65;
}

.step-content p:last-of-type {
    margin-bottom: 10px;
}

.step-content strong {
    color: #374151;
}


/* FORMULA */

.formula-box {
    display: inline-flex;
    flex-direction: column;
    gap: 4px;

    margin-top: 3px;
    padding: 10px 13px;

    background: #f8fafc;

    border: 1px solid #e5e7eb;
    border-radius: 9px;
}

.formula-label {
    color: #9ca3af;

    font-size: 10px;
    font-weight: 700;

    text-transform: uppercase;
    letter-spacing: .04em;
}

.formula-box strong {
    color: #374151;

    font-size: 12px;
    font-weight: 700;
}

.formula-main {
    background: #eff6ff;
    border-color: #dbeafe;
}

.formula-main strong {
    color: #1d4ed8;
}

.formula-saving {
    background: #f0fdf4;
    border-color: #dcfce7;
}

.formula-saving strong {
    color: #15803d;
}


/* FORMULA EXPLANATION */

.formula-explanation {
    display: grid;

    grid-template-columns: repeat(4, minmax(130px, 1fr));

    gap: 8px;

    margin-top: 10px;
}

.formula-explanation > div {
    display: flex;
    flex-direction: column;
    gap: 2px;

    padding: 9px 10px;

    background: #fafafa;

    border: 1px solid #f0f0f0;

    border-radius: 8px;
}

.formula-explanation strong {
    color: #374151;

    font-size: 11px;
    font-weight: 700;
}

.formula-explanation span {
    color: #9ca3af;

    font-size: 10px;
    line-height: 1.4;
}


/* RESPONSIVE */

@media (max-width: 768px) {

    .calculation-header {
        padding: 16px;
    }

    .calculation-steps {
        padding: 2px 16px;
    }

    .calculation-step {
        gap: 12px;
        padding: 18px 0;
    }

    .step-number {
        width: 29px;
        height: 29px;

        border-radius: 8px;

        font-size: 12px;
    }

    .formula-explanation {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 480px) {

    .formula-explanation {
        grid-template-columns: 1fr;
    }

}
</style>

@endsection
