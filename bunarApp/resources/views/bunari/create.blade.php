@extends('layouts.app')

@section('title', 'Novi bunar')

@section('content')

{{-- Header --}}
<div class="page-header mb-4">
    <div class="d-flex align-items-center gap-3">

        <a href="{{ route('bunari.index') }}"
           class="back-button"
           title="Nazad">

            <i class="bi bi-arrow-left"></i>

        </a>

        <div>

            <div class="page-eyebrow">
                <i class="bi bi-droplet me-1"></i>
                Bunari
            </div>

            <h3 class="page-title mb-0">
                Novi bunar
            </h3>

        </div>

    </div>
</div>


{{-- Form --}}
<div class="row">

    <div class="col-lg-7 col-xl-6">

        <div class="form-card">

            {{-- Card header --}}
            <div class="form-card-header">

                <div class="form-section-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>

                <div>
                    <h5>Podaci o bunaru</h5>

                    <p>
                        Unesite osnovne podatke za novi bunar.
                    </p>
                </div>

            </div>


            {{-- Card body --}}
            <div class="form-card-body">

                <form method="POST" action="{{ route('bunari.store') }}">

                    @csrf


                    {{-- Lokacija --}}
                    <div class="mb-4">

                        <label for="lokacija" class="form-label fw-semibold">
                            Lokacija
                        </label>

                        <div class="input-group modern-input-group">

                            <span class="input-group-text">
                                <i class="bi bi-geo-alt"></i>
                            </span>

                            <input
                                type="text"
                                id="lokacija"
                                name="lokacija"
                                value="{{ old('lokacija') }}"
                                class="form-control @error('lokacija') is-invalid @enderror"
                                placeholder="npr. Bunar Severna zona 1"
                                required
                                autofocus
                            >

                        </div>

                        @error('lokacija')

                            <div class="form-error">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>

                        @else

                            <div class="form-help">
                                <i class="bi bi-info-circle me-1"></i>
                                Unesite naziv lokacije ili objekta na kome se bunar nalazi.
                            </div>

                        @enderror

                    </div>


                    {{-- Actions --}}
                    <div class="form-actions">

                        <a href="{{ route('bunari.index') }}"
                           class="btn btn-light border">

                            <i class="bi bi-x-lg me-1"></i>

                            Otkaži

                        </a>

                        <button type="submit"
                                class="btn btn-brand px-4">

                            <i class="bi bi-check-lg me-1"></i>

                            Sačuvaj bunar

                        </button>

                    </div>

                </form>

            </div>

        </div>


        {{-- Info --}}
        <div class="form-info">

            <div class="form-info-icon">
                <i class="bi bi-lightbulb"></i>
            </div>

            <div>
                <strong>Šta dalje?</strong>

                <p>
                    Nakon kreiranja bunara možete dodati frekvencije
                    merenja i mesečne podatke o protoku.
                </p>
            </div>

        </div>

    </div>

</div>


<style>

    /* ================================
       PAGE HEADER
    ================================= */

    .page-header {
        margin-bottom: 24px;
    }

    .back-button {
        width: 42px;
        height: 42px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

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


    .page-eyebrow {
        color: #9ca3af;
        font-size: 12px;
        font-weight: 600;

        margin-bottom: 3px;
    }

    .page-title {
        color: #111827;
        font-size: 25px;
        font-weight: 700;

        letter-spacing: -.4px;
    }


    /* ================================
       FORM CARD
    ================================= */

    .form-card {
        background: #fff;

        border: 1px solid #e5e7eb;

        border-radius: 16px;

        overflow: hidden;

        box-shadow:
            0 2px 5px rgba(0,0,0,.025);
    }


    .form-card-header {
        padding: 20px 24px;

        display: flex;
        align-items: center;

        gap: 13px;

        border-bottom: 1px solid #f0f0f0;
    }


    .form-section-icon {
        width: 44px;
        height: 44px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 12px;

        background: #eff6ff;
        color: #2563eb;

        font-size: 19px;
    }


    .form-card-header h5 {
        margin: 0;

        color: #111827;

        font-size: 15px;
        font-weight: 700;
    }


    .form-card-header p {
        margin: 3px 0 0;

        color: #9ca3af;

        font-size: 12px;
    }


    /* ================================
       FORM BODY
    ================================= */

    .form-card-body {
        padding: 24px;
    }


    .form-label {
        color: #374151;

        font-size: 13px;
    }


    .modern-input-group {
        border-radius: 9px;
        overflow: hidden;
    }


    .modern-input-group .input-group-text {
        background: #f9fafb;

        border-color: #e5e7eb;

        color: #9ca3af;

        padding-left: 13px;
        padding-right: 13px;
    }


    .modern-input-group .form-control {
        border-color: #e5e7eb;

        padding: 10px 12px;

        font-size: 13px;

        box-shadow: none;
    }


    .modern-input-group .form-control:focus {
        border-color: #93c5fd;

        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }


    .modern-input-group:focus-within .input-group-text {
        border-color: #93c5fd;

        color: #2563eb;

        background: #f8fbff;
    }


    .form-help {
        margin-top: 8px;

        color: #9ca3af;

        font-size: 12px;

        line-height: 1.5;
    }


    .form-error {
        margin-top: 8px;

        color: #dc2626;

        font-size: 12px;
    }


    /* ================================
       ACTIONS
    ================================= */

    .form-actions {
        padding-top: 20px;

        border-top: 1px solid #f0f0f0;

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 10px;
    }


    .form-actions .btn {
        border-radius: 9px;

        font-size: 13px;
        font-weight: 600;

        padding: 9px 14px;
    }


    /* ================================
       INFO BOX
    ================================= */

    .form-info {
        margin-top: 14px;

        padding: 14px 16px;

        display: flex;
        align-items: flex-start;

        gap: 12px;

        background: #f9fafb;

        border: 1px solid #f0f0f0;

        border-radius: 12px;
    }


    .form-info-icon {
        width: 32px;
        height: 32px;

        flex: 0 0 auto;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        background: #fff;

        color: #9ca3af;

        font-size: 14px;
    }


    .form-info strong {
        display: block;

        color: #374151;

        font-size: 12px;

        margin-bottom: 2px;
    }


    .form-info p {
        margin: 0;

        color: #9ca3af;

        font-size: 12px;

        line-height: 1.5;
    }


    /* ================================
       MOBILE
    ================================= */

    @media (max-width: 576px) {

        .page-title {
            font-size: 22px;
        }

        .form-card-header {
            padding: 17px;
        }

        .form-card-body {
            padding: 18px;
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
