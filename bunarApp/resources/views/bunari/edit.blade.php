@extends('layouts.app')

@section('title', 'Izmena bunara')

@section('content')

{{-- Header --}}
<div class="edit-header mb-4">

    <div class="d-flex align-items-center gap-3">

        <a href="{{ route('bunari.show', $bunar) }}"
           class="back-button"
           title="Nazad na bunar">

            <i class="bi bi-arrow-left"></i>

        </a>

        <div>

            <a href="{{ route('bunari.show', $bunar) }}"
               class="breadcrumb-link">

                <i class="bi bi-droplet me-1"></i>
                {{ $bunar->lokacija }}

            </a>

            <h1 class="edit-title">
                Izmena bunara
            </h1>

            <p class="edit-subtitle">
                Izmenite osnovne podatke o bunaru.
            </p>

        </div>

    </div>

</div>


{{-- Content --}}
<div class="row">

    <div class="col-lg-8 col-xl-7">

        <div class="edit-card">

            {{-- Card header --}}
            <div class="edit-card-header">

                <div class="section-title">

                    <div class="section-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <div>

                        <h5>
                            Podaci o bunaru
                        </h5>

                        <p>
                            Osnovne informacije
                        </p>

                    </div>

                </div>

            </div>


            {{-- Form --}}
            <div class="edit-card-body">

                <form method="POST"
                      action="{{ route('bunari.update', $bunar) }}">

                    @csrf
                    @method('PUT')


                    {{-- Lokacija --}}
                    <div class="form-section">

                        <label for="lokacija"
                               class="form-label">

                            Lokacija

                        </label>

                        <div class="input-wrapper">

                            <div class="input-icon">

                                <i class="bi bi-geo-alt"></i>

                            </div>

                            <input
                                type="text"
                                id="lokacija"
                                name="lokacija"
                                value="{{ old('lokacija', $bunar->lokacija) }}"
                                class="form-control modern-input @error('lokacija') is-invalid @enderror"
                                placeholder="Unesite lokaciju bunara"
                                required
                                autofocus
                            >

                        </div>


                        @error('lokacija')

                            <div class="form-error">

                                <i class="bi bi-exclamation-circle"></i>

                                {{ $message }}

                            </div>

                        @else

                            <div class="form-help">

                                <i class="bi bi-info-circle me-1"></i>

                                Unesite naziv lokacije ili objekta na kome se bunar nalazi.

                            </div>

                        @enderror

                    </div>


                    {{-- Current value --}}
                    <div class="current-value">

                        <div class="current-value-icon">

                            <i class="bi bi-check2-circle"></i>

                        </div>

                        <div>

                            <div class="current-value-label">
                                Trenutna lokacija
                            </div>

                            <div class="current-value-text">
                                {{ $bunar->lokacija }}
                            </div>

                        </div>

                    </div>


                    {{-- Actions --}}
                    <div class="form-actions">

                        <a href="{{ route('bunari.show', $bunar) }}"
                           class="btn btn-light border cancel-button">

                            <i class="bi bi-x-lg me-1"></i>

                            Otkaži

                        </a>


                        <button type="submit"
                                class="btn btn-brand save-button">

                            <i class="bi bi-check-lg me-1"></i>

                            Sačuvaj izmene

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


{{-- Page styles --}}
<style>

    .edit-header {
        display: flex;
        align-items: center;
    }


    .back-button {
        width: 44px;
        height: 44px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 12px;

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
        transform: translateX(-1px);
    }


    .breadcrumb-link {
        display: inline-flex;
        align-items: center;

        color: #6b7280;

        font-size: 13px;
        font-weight: 500;

        text-decoration: none;

        margin-bottom: 4px;
    }


    .breadcrumb-link:hover {
        color: #111827;
    }


    .edit-title {
        margin: 0;

        font-size: 27px;
        font-weight: 700;

        letter-spacing: -.5px;

        color: #111827;
    }


    .edit-subtitle {
        margin: 4px 0 0;

        color: #9ca3af;

        font-size: 13px;
    }


    /* Card */

    .edit-card {
        background: #fff;

        border: 1px solid #e5e7eb;

        border-radius: 16px;

        overflow: hidden;

        box-shadow: 0 2px 5px rgba(0,0,0,.025);
    }


    .edit-card-header {
        padding: 20px;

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

        font-size: 17px;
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


    /* Body */

    .edit-card-body {
        padding: 24px;
    }


    .form-section {
        margin-bottom: 22px;
    }


    .form-label {
        display: block;

        margin-bottom: 8px;

        font-size: 13px;
        font-weight: 600;

        color: #374151;
    }


    .input-wrapper {
        display: flex;

        position: relative;
    }


    .input-icon {
        width: 46px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f9fafb;

        border: 1px solid #d1d5db;
        border-right: 0;

        border-radius: 10px 0 0 10px;

        color: #9ca3af;

        flex-shrink: 0;
    }


    .modern-input {
        height: 46px;

        border-radius: 0 10px 10px 0;

        border-left: 0;

        font-size: 14px;

        color: #111827;

        box-shadow: none;
    }


    .modern-input:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }


    .modern-input.is-invalid {
        border-color: #dc3545;
    }


    .form-help {
        margin-top: 8px;

        color: #9ca3af;

        font-size: 12px;
    }


    .form-error {
        display: flex;
        align-items: center;
        gap: 6px;

        margin-top: 8px;

        color: #dc3545;

        font-size: 12px;
        font-weight: 500;
    }


    /* Current value */

    .current-value {
        display: flex;
        align-items: center;

        gap: 12px;

        padding: 13px 14px;

        margin-bottom: 24px;

        border-radius: 11px;

        background: #f9fafb;

        border: 1px solid #f0f0f0;
    }


    .current-value-icon {
        width: 34px;
        height: 34px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        background: #f0fdf4;
        color: #16a34a;

        font-size: 16px;

        flex-shrink: 0;
    }


    .current-value-label {
        color: #9ca3af;

        font-size: 11px;
        font-weight: 600;

        text-transform: uppercase;

        letter-spacing: .04em;
    }


    .current-value-text {
        margin-top: 2px;

        color: #374151;

        font-size: 13px;
        font-weight: 600;
    }


    /* Actions */

    .form-actions {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        padding-top: 20px;

        border-top: 1px solid #f0f0f0;
    }


    .cancel-button {
        border-radius: 9px;

        padding: 9px 14px;

        font-size: 13px;
        font-weight: 600;

        color: #6b7280;
    }


    .cancel-button:hover {
        color: #111827;
        background: #f9fafb;
    }


    .save-button {
        border-radius: 9px;

        padding: 9px 18px;

        font-size: 13px;
        font-weight: 600;
    }


    /* Mobile */

    @media (max-width: 768px) {

        .edit-title {
            font-size: 23px;
        }


        .edit-card-body {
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
