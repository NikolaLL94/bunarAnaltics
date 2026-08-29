@extends('layouts.app')

@section('title', 'Nova potrošnja')

@section('content')

<div class="page-header mb-4">

    <div class="d-flex align-items-center gap-3">

        <a href="{{ route('bunari.show', $bunar) }}"
           class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center"
           style="width: 42px; height: 42px;"
           title="Nazad">

            <i class="bi bi-arrow-left"></i>

        </a>

        <div>

            <div class="text-muted small mb-1">
                <i class="bi bi-droplet me-1"></i>
                {{ $bunar->lokacija }}
            </div>

            <h3 class="mb-0">
                Nova potrošnja
            </h3>

        </div>

    </div>

</div>


<div class="row">

    <div class="col-lg-8 col-xl-7">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-bottom px-4 py-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 44px; height: 44px; background: rgba(13, 110, 253, .08);">

                        <i class="bi bi-water text-primary fs-5"></i>

                    </div>

                    <div>

                        <h5 class="mb-1">
                            Mesečna potrošnja
                        </h5>

                        <div class="text-muted small">
                            Unesite podatke o potrošnji vode i kanalizacije
                        </div>

                    </div>

                </div>

            </div>


            <div class="card-body p-4">

                <form method="POST"
                      action="{{ route('potrosnja.store', $bunar) }}">

                    @csrf


                    {{-- Period --}}

                    <div class="section-label mb-3">
                        Period
                    </div>

                    <div class="row">

                        <div class="col-sm-6 mb-3">

                            <label class="form-label fw-semibold">
                                Godina
                            </label>

                            <input
                                type="number"
                                name="godina"
                                value="{{ old('godina', now()->year) }}"
                                class="form-control @error('godina') is-invalid @enderror"
                                min="2000"
                                max="2100"
                                required
                                autofocus
                            >

                            @error('godina')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-sm-6 mb-3">

                            <label class="form-label fw-semibold">
                                Mesec
                            </label>

                            <select
                                name="mesec"
                                class="form-select @error('mesec') is-invalid @enderror"
                                required
                            >

                                @foreach(\App\Models\Potrosnja::naziviMeseci() as $broj => $naziv)

                                    <option
                                        value="{{ $broj }}"
                                        @selected(old('mesec', now()->month) == $broj)
                                    >
                                        {{ $naziv }}
                                    </option>

                                @endforeach

                            </select>

                            @error('mesec')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- Potrošnja --}}

                    <div class="section-label mb-3 mt-2">
                        Potrošnja
                    </div>

                    <div class="row">

                        <div class="col-sm-6 mb-3">

                            <label class="form-label fw-semibold">
                                Utrošak vode
                            </label>

                            <div class="input-group">

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="utrosak_vode"
                                    value="{{ old('utrosak_vode') }}"
                                    class="form-control @error('utrosak_vode') is-invalid @enderror"
                                    placeholder="0,00"
                                    required
                                >

                                <span class="input-group-text">
                                    m³
                                </span>

                            </div>

                            @error('utrosak_vode')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-sm-6 mb-3">

                            <label class="form-label fw-semibold">
                                Utrošak kanalizacije
                            </label>

                            <div class="input-group">

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="utrosak_kanalizacije"
                                    value="{{ old('utrosak_kanalizacije') }}"
                                    class="form-control @error('utrosak_kanalizacije') is-invalid @enderror"
                                    placeholder="0,00"
                                    required
                                >

                                <span class="input-group-text">
                                    m³
                                </span>

                            </div>

                            @error('utrosak_kanalizacije')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- Cena --}}

                    <div class="section-label mb-3 mt-2">
                        Cena
                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Cena
                        </label>

                        <div class="input-group">

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="cena"
                                value="{{ old('cena') }}"
                                class="form-control @error('cena') is-invalid @enderror"
                                placeholder="0,00"
                                required
                            >

                            <span class="input-group-text">
                                RSD
                            </span>

                        </div>

                        <div class="form-text">
                            Ukupna cena potrošnje za ovaj mesec.
                        </div>

                        @error('cena')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">

                        <a href="{{ route('bunari.show', $bunar) }}"
                           class="btn btn-light border">

                            <i class="bi bi-x-lg me-1"></i>
                            Otkaži

                        </a>


                        <button type="submit"
                                class="btn btn-brand px-4">

                            <i class="bi bi-check-lg me-1"></i>
                            Sačuvaj potrošnju

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<style>

.section-label {
    font-size: 12px;
    font-weight: 700;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: .05em;
}

.input-group-text {
    background: #f9fafb;
    color: #6b7280;
    font-size: 13px;
}

</style>

@endsection
