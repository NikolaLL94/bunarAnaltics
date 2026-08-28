@extends('layouts.app')

@section('title', 'Nova frekvencija')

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

            <h3 class="mb-0">Nova frekvencija</h3>

        </div>

    </div>
</div>


<div class="row">

    <div class="col-lg-7 col-xl-6">

        <div class="form-card">

            {{-- Card header --}}
            <div class="form-card-header">

                <div class="form-icon">
                    <i class="bi bi-arrow-repeat"></i>
                </div>

                <div>
                    <h5>Frekvencija merenja</h5>

                    <p>
                        Dodajte novu frekvenciju za ovaj bunar.
                    </p>
                </div>

            </div>


            {{-- Form --}}
            <div class="form-card-body">

                <form method="POST"
                      action="{{ route('frekvencije.store', $bunar) }}">

                    @csrf


                    {{-- Frekvencija --}}
                    <div class="mb-4">

                        <label for="frekvencija"
                               class="form-label">

                            Frekvencija

                            <span class="required">*</span>

                        </label>

                        <div class="input-with-icon">

                            <i class="bi bi-arrow-repeat"></i>

                            <input
                                type="number"
                                id="frekvencija"
                                name="frekvencija"
                                step="0.01"
                                min="0"
                                value="{{ old('frekvencija') }}"
                                class="@error('frekvencija') is-invalid @enderror"
                                placeholder="npr. 8.5"
                                required
                                autofocus
                            >

                            <span class="input-unit">
                                merenja
                            </span>

                        </div>

                        @error('frekvencija')

                            <div class="field-error">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </div>

                        @else

                            <div class="field-help">
                                Unesite broj merenja koji se obavlja u toku jednog dana.
                            </div>

                        @enderror

                    </div>


                    {{-- Dates --}}
                    <div class="row">

                        {{-- Start --}}
                        <div class="col-sm-6 mb-4">

                            <label for="start_date"
                                   class="form-label">

                                Datum početka

                                <span class="required">*</span>

                            </label>

                            <div class="input-with-icon">

                                <i class="bi bi-calendar3"></i>

                                <input
                                    type="date"
                                    id="start_date"
                                    name="start_date"
                                    value="{{ old('start_date') }}"
                                    class="@error('start_date') is-invalid @enderror"
                                    required
                                >

                            </div>

                            @error('start_date')

                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- End --}}
                        <div class="col-sm-6 mb-4">

                            <label for="end_date"
                                   class="form-label">

                                Datum završetka

                            </label>

                            <div class="input-with-icon">

                                <i class="bi bi-calendar-check"></i>

                                <input
                                    type="date"
                                    id="end_date"
                                    name="end_date"
                                    value="{{ old('end_date') }}"
                                    class="@error('end_date') is-invalid @enderror"
                                >

                            </div>

                            @error('end_date')

                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </div>

                            @else

                                <div class="field-help">
                                    Ostavite prazno ako je frekvencija aktivna.
                                </div>

                            @enderror

                        </div>

                    </div>


                    {{-- Info --}}
                    <div class="info-box">

                        <div class="info-icon">
                            <i class="bi bi-info-circle"></i>
                        </div>

                        <div>
                            <strong>Aktivna frekvencija</strong>

                            <p>
                                Ako ne unesete datum završetka,
                                ova frekvencija će se smatrati aktivnom
                                sve dok ne unesete novu vrednost.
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

                            Sačuvaj frekvenciju

                        </button>

                    </div>

                </form>

            </div>

        </div>


        {{-- Current well --}}
        <div class="current-info">

            <i class="bi bi-droplet-fill"></i>

            <span>
                Frekvencija se dodaje za bunar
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
       Form card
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

        background: #f0fdf4;
        color: #16a34a;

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

    .input-with-icon {
        position: relative;
        display: flex;
        align-items: center;
    }


    .input-with-icon > i {
        position: absolute;
        left: 13px;

        color: #9ca3af;

        font-size: 15px;

        z-index: 2;
    }


    .input-with-icon input {
        width: 100%;

        height: 44px;

        padding-left: 40px;
        padding-right: 12px;

        border: 1px solid #dfe3e8;
        border-radius: 9px;

        color: #111827;

        font-size: 13px;

        background: #fff;

        transition:
            border-color .15s ease,
            box-shadow .15s ease;
    }


    .input-with-icon input:focus {
        border-color: #86b7fe;

        box-shadow:
            0 0 0 3px rgba(13,110,253,.08);

        outline: none;
    }


    .input-with-icon input.is-invalid {
        border-color: #ef4444;
    }


    .input-with-icon input.is-invalid:focus {
        box-shadow:
            0 0 0 3px rgba(239,68,68,.08);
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
       Current info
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
