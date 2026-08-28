@extends('layouts.app')

@section('title', 'Novi protok')

@section('content')

{{-- Header --}}
<div class="page-header mb-4">
    <div class="d-flex align-items-center gap-3">

        <a href="{{ route('bunari.show', $bunar) }}"
           class="back-button"
           title="Nazad">

            <i class="bi bi-arrow-left"></i>

        </a>

        <div>

            <div class="text-muted small mb-1">
                <i class="bi bi-droplet me-1"></i>
                {{ $bunar->lokacija }}
            </div>

            <h3 class="mb-0">Novi zapis protoka</h3>

        </div>

    </div>
</div>


<div class="row">

    <div class="col-lg-7 col-xl-6">

        <div class="form-card">

            {{-- Card header --}}
            <div class="form-card-header">

                <div class="form-icon">
                    <i class="bi bi-water"></i>
                </div>

                <div>
                    <h5>Mesečni protok</h5>

                    <p>
                        Unesite podatke o korišćenju bunara za izabrani mesec.
                    </p>
                </div>

            </div>


            {{-- Form --}}
            <div class="form-card-body">

                <form method="POST"
                      action="{{ route('protok.store', $bunar) }}">

                    @csrf


                    {{-- Period --}}
                    <div class="form-section">

                        <div class="section-heading">

                            <div class="section-heading-icon">
                                <i class="bi bi-calendar3"></i>
                            </div>

                            <div>
                                <strong>Period</strong>
                                <span>Izaberite godinu i mesec</span>
                            </div>

                        </div>


                        <div class="row">

                            {{-- Godina --}}
                            <div class="col-sm-6 mb-4">

                                <label for="godina"
                                       class="form-label">

                                    Godina

                                    <span class="required">*</span>

                                </label>

                                <div class="input-with-icon">

                                    <i class="bi bi-calendar-event"></i>

                                    <input
                                        type="number"
                                        id="godina"
                                        name="godina"
                                        min="2000"
                                        max="2100"
                                        value="{{ old('godina', now()->year) }}"
                                        class="@error('godina') is-invalid @enderror"
                                        placeholder="2026"
                                        required
                                        autofocus
                                    >

                                </div>

                                @error('godina')

                                    <div class="field-error">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Mesec --}}
                            <div class="col-sm-6 mb-4">

                                <label for="mesec"
                                       class="form-label">

                                    Mesec

                                    <span class="required">*</span>

                                </label>

                                <div class="select-with-icon">

                                    <i class="bi bi-calendar3"></i>

                                    <select
                                        id="mesec"
                                        name="mesec"
                                        class="@error('mesec') is-invalid @enderror"
                                        required
                                    >

                                        @foreach(\App\Models\Protok::naziviMeseci() as $broj => $naziv)

                                            <option
                                                value="{{ $broj }}"
                                                @selected(old('mesec', now()->month) == $broj)
                                            >
                                                {{ $naziv }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                @error('mesec')

                                    <div class="field-error">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- Usage --}}
                    <div class="form-section">

                        <div class="section-heading">

                            <div class="section-heading-icon flow">
                                <i class="bi bi-clock-history"></i>
                            </div>

                            <div>
                                <strong>Vreme rada</strong>
                                <span>Koliko dugo je bunar radio</span>
                            </div>

                        </div>


                        <div class="row">

                            {{-- Dani --}}
                            <div class="col-sm-6 mb-4">

                                <label for="broj_dana"
                                       class="form-label">

                                    Broj dana

                                    <span class="required">*</span>

                                </label>

                                <div class="input-with-icon">

                                    <i class="bi bi-calendar2-week"></i>

                                    <input
                                        type="number"
                                        id="broj_dana"
                                        name="broj_dana"
                                        min="0"
                                        max="31"
                                        value="{{ old('broj_dana') }}"
                                        class="@error('broj_dana') is-invalid @enderror"
                                        placeholder="npr. 25"
                                        required
                                    >

                                    <span class="input-unit">
                                        dana
                                    </span>

                                </div>

                                @error('broj_dana')

                                    <div class="field-error">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>

                                @else

                                    <div class="field-help">
                                        Broj dana tokom kojih je bunar radio.
                                    </div>

                                @enderror

                            </div>


                            {{-- Sati --}}
                            <div class="col-sm-6 mb-4">

                                <label for="broj_sati"
                                       class="form-label">

                                    Broj sati

                                    <span class="required">*</span>

                                </label>

                                <div class="input-with-icon">

                                    <i class="bi bi-clock"></i>

                                    <input
                                        type="number"
                                        id="broj_sati"
                                        name="broj_sati"
                                        min="0"
                                        value="{{ old('broj_sati') }}"
                                        class="@error('broj_sati') is-invalid @enderror"
                                        placeholder="npr. 180"
                                        required
                                    >

                                    <span class="input-unit">
                                        sati
                                    </span>

                                </div>

                                @error('broj_sati')

                                    <div class="field-error">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>

                                @else

                                    <div class="field-help">
                                        Ukupan broj radnih sati u mesecu.
                                    </div>

                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- Info --}}
                    <div class="info-box">

                        <div class="info-icon">
                            <i class="bi bi-info-circle"></i>
                        </div>

                        <div>

                            <strong>Podaci o protoku</strong>

                            <p>
                                Ovaj zapis predstavlja broj dana i sati
                                rada bunara tokom izabranog meseca.
                                Podaci se kasnije koriste za obračun
                                količine vode i ostvarene uštede.
                            </p>

                        </div>

                    </div>


                    {{-- Actions --}}
                    <div class="form-actions">

                        <a href="{{ route('bunari.show', $bunar) }}"
                           class="btn btn-light border">

                            <i class="bi bi-x-lg me-1"></i>

                            Otkaži

                        </a>

                        <button type="submit"
                                class="btn btn-brand px-4">

                            <i class="bi bi-check-lg me-1"></i>

                            Sačuvaj protok

                        </button>

                    </div>

                </form>

            </div>

        </div>


        {{-- Current well --}}
        <div class="current-info">

            <i class="bi bi-droplet-fill"></i>

            <span>
                Zapis se dodaje za bunar
                <strong>{{ $bunar->lokacija }}</strong>
            </span>

        </div>

    </div>

</div>


<style>

    /* --------------------------------
       Header
    -------------------------------- */

    .back-button {
        width: 42px;
        height: 42px;

        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #fff;
        border: 1px solid #e5e7eb;

        color: #6b7280;
        text-decoration: none;

        transition: all .15s ease;
    }

    .back-button:hover {
        background: #f9fafb;
        color: #111827;
        border-color: #d1d5db;
    }


    /* --------------------------------
       Card
    -------------------------------- */

    .form-card {
        background: #fff;

        border: 1px solid #e5e7eb;
        border-radius: 16px;

        overflow: hidden;

        box-shadow:
            0 2px 5px rgba(0,0,0,.025);
    }


    .form-card-header {
        display: flex;
        align-items: center;
        gap: 14px;

        padding: 20px 24px;

        border-bottom: 1px solid #f0f0f0;
    }


    .form-icon {
        width: 44px;
        height: 44px;

        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #eff6ff;
        color: #2563eb;

        font-size: 20px;
    }


    .form-card-header h5 {
        margin: 0;

        font-size: 16px;
        font-weight: 700;

        color: #111827;
    }


    .form-card-header p {
        margin: 3px 0 0;

        font-size: 12px;
        color: #9ca3af;
    }


    .form-card-body {
        padding: 24px;
    }


    /* --------------------------------
       Sections
    -------------------------------- */

    .form-section {
        margin-bottom: 8px;
    }


    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;

        margin-bottom: 18px;
    }


    .section-heading-icon {
        width: 32px;
        height: 32px;

        border-radius: 9px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f9fafb;
        color: #6b7280;

        font-size: 14px;
    }


    .section-heading-icon.flow {
        background: #eff6ff;
        color: #2563eb;
    }


    .section-heading strong {
        display: block;

        font-size: 13px;
        font-weight: 700;

        color: #374151;
    }


    .section-heading span {
        display: block;

        margin-top: 1px;

        font-size: 11px;

        color: #9ca3af;
    }


    /* --------------------------------
       Labels
    -------------------------------- */

    .form-label {
        margin-bottom: 8px;

        font-size: 13px;
        font-weight: 600;

        color: #374151;
    }


    .required {
        color: #ef4444;
    }


    /* --------------------------------
       Inputs
    -------------------------------- */

    .input-with-icon,
    .select-with-icon {
        position: relative;

        display: flex;
        align-items: center;
    }


    .input-with-icon > i,
    .select-with-icon > i {
        position: absolute;

        left: 13px;

        color: #9ca3af;

        font-size: 15px;

        z-index: 2;

        pointer-events: none;
    }


    .input-with-icon input,
    .select-with-icon select {

        width: 100%;
        height: 44px;

        padding-left: 40px;
        padding-right: 12px;

        border: 1px solid #dfe3e8;
        border-radius: 9px;

        background: #fff;

        color: #111827;

        font-size: 13px;

        transition:
            border-color .15s ease,
            box-shadow .15s ease;
    }


    .input-with-icon input:focus,
    .select-with-icon select:focus {

        border-color: #86b7fe;

        box-shadow:
            0 0 0 3px rgba(13,110,253,.08);

        outline: none;
    }


    .input-with-icon input.is-invalid,
    .select-with-icon select.is-invalid {

        border-color: #ef4444;
    }


    .input-with-icon input.is-invalid:focus,
    .select-with-icon select.is-invalid:focus {

        box-shadow:
            0 0 0 3px rgba(239,68,68,.08);
    }


    .select-with-icon select {

        appearance: auto;

        cursor: pointer;
    }


    .input-unit {
        position: absolute;

        right: 12px;

        font-size: 11px;
        font-weight: 600;

        color: #9ca3af;

        pointer-events: none;
    }


    /* --------------------------------
       Help / errors
    -------------------------------- */

    .field-help {
        margin-top: 7px;

        font-size: 11px;
        line-height: 1.5;

        color: #9ca3af;
    }


    .field-error {

        display: flex;
        align-items: center;
        gap: 5px;

        margin-top: 7px;

        font-size: 11px;

        color: #dc2626;
    }


    /* --------------------------------
       Info box
    -------------------------------- */

    .info-box {

        display: flex;
        gap: 12px;

        padding: 13px 14px;

        margin-top: 4px;
        margin-bottom: 24px;

        border-radius: 10px;

        background: #f8fafc;
        border: 1px solid #eef0f3;
    }


    .info-icon {

        width: 28px;
        height: 28px;

        flex-shrink: 0;

        border-radius: 8px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #eff6ff;
        color: #2563eb;

        font-size: 13px;
    }


    .info-box strong {

        display: block;

        margin-bottom: 2px;

        font-size: 12px;
        font-weight: 700;

        color: #374151;
    }


    .info-box p {

        margin: 0;

        font-size: 11px;
        line-height: 1.5;

        color: #9ca3af;
    }


    /* --------------------------------
       Actions
    -------------------------------- */

    .form-actions {

        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 10px;

        padding-top: 20px;

        border-top: 1px solid #f0f0f0;
    }


    .form-actions .btn {

        border-radius: 9px;

        font-size: 13px;
        font-weight: 600;
    }


    /* --------------------------------
       Current well
    -------------------------------- */

    .current-info {

        display: flex;
        align-items: center;
        gap: 8px;

        padding: 12px 4px;

        color: #9ca3af;

        font-size: 11px;
    }


    .current-info i {
        color: #60a5fa;
    }


    .current-info strong {

        color: #374151;

        font-weight: 600;
    }


    /* --------------------------------
       Mobile
    -------------------------------- */

    @media (max-width: 576px) {

        .form-card-header {
            padding: 17px;
        }

        .form-card-body {
            padding: 17px;
        }

        .form-actions {

            flex-direction: column-reverse;

            align-items: stretch;
        }

        .form-actions .btn {
            width: 100%;
        }

    }

</style>

@endsection
