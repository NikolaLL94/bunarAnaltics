@extends('layouts.app')

@section('title', 'Izmena protoka')

@section('content')
    <div class="page-header">
        <a href="{{ route('bunari.show', $bunar) }}" class="text-muted small"><i class="bi bi-arrow-left"></i> Nazad na {{ $bunar->lokacija }}</a>
        <h3 class="mt-1">Izmena zapisa protoka</h3>
    </div>

    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('protok.update', [$bunar, $protok]) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Godina</label>
                        <input type="number" name="godina" value="{{ old('godina', $protok->godina) }}" class="form-control" required autofocus>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Mesec</label>
                        <select name="mesec" class="form-select" required>
                            @foreach(\App\Models\Protok::naziviMeseci() as $broj => $naziv)
                                <option value="{{ $broj }}" @selected(old('mesec', $protok->mesec) == $broj)>{{ $naziv }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Broj dana</label>
                        <input type="number" name="broj_dana" value="{{ old('broj_dana', $protok->broj_dana) }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Broj sati</label>
                        <input type="number" name="broj_sati" value="{{ old('broj_sati', $protok->broj_sati) }}" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-lg me-1"></i> Sačuvaj izmene
                    </button>
                    <a href="{{ route('bunari.show', $bunar) }}" class="btn btn-outline-secondary">Otkaži</a>
                </div>
            </form>
        </div>
    </div>
@endsection
