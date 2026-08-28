@extends('layouts.app')

@section('title', 'Izmena bunara')

@section('content')
<div class="page-header mb-4"> <div class="d-flex align-items-center gap-3"> <a href="{{ route('bunari.show', $bunar) }}"
            class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center"
            style="width: 42px; height: 42px;"
            title="Nazad"> <i class="bi bi-arrow-left"></i> </a>

        <div>
            <div class="text-muted small mb-1">
                <i class="bi bi-droplet me-1"></i>
                Bunar
            </div>

            <h3 class="mb-0">Izmena bunara</h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 col-xl-6">
        <div class="card border-0 shadow-sm">

            {{-- Header --}}
            <div class="card-header bg-white border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 44px; height: 44px; background: rgba(13, 110, 253, .08);">
                        <i class="bi bi-pencil-square text-primary fs-5"></i>
                    </div>

                    <div>
                        <h5 class="mb-1">Podaci o bunaru</h5>
                        <div class="text-muted small">
                            Izmenite osnovne podatke bunara
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="card-body p-4">
                <form method="POST" action="{{ route('bunari.update', $bunar) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="lokacija" class="form-label fw-semibold">
                            Lokacija
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-geo-alt text-muted"></i>
                            </span>

                            <input
                                type="text"
                                id="lokacija"
                                name="lokacija"
                                value="{{ old('lokacija', $bunar->lokacija) }}"
                                class="form-control border-start-0 @error('lokacija') is-invalid @enderror"
                                placeholder="Unesite lokaciju bunara"
                                required
                                autofocus
                            >
                        </div>

                        @error('lokacija')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @else
                            <div class="form-text mt-2">
                                Unesite naziv lokacije ili objekta na kome se bunar nalazi.
                            </div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('bunari.show', $bunar) }}"
                           class="btn btn-light border">
                            <i class="bi bi-x-lg me-1"></i>
                            Otkaži
                        </a>

                        <button type="submit" class="btn btn-brand px-4">
                            <i class="bi bi-check-lg me-1"></i>
                            Sačuvaj izmene
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Current value --}}
        <div class="mt-3 px-1 text-muted small">
            <i class="bi bi-info-circle me-1"></i>
            Trenutna lokacija:
            <strong class="text-dark">{{ $bunar->lokacija }}</strong>
        </div>
    </div>
</div>

@endsection
