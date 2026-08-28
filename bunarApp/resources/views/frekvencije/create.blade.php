@extends('layouts.app')

@section('title', 'Nova frekvencija')

@section('content')
    <div class="page-header">
        <a href="{{ route('bunari.show', $bunar) }}" class="text-muted small"><i class="bi bi-arrow-left"></i> Nazad na {{ $bunar->lokacija }}</a>
        <h3 class="mt-1">Nova frekvencija merenja</h3>
    </div>

    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('frekvencije.store', $bunar) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Frekvencija</label>
                    <input type="number" step="0.01" name="frekvencija" value="{{ old('frekvencija') }}" class="form-control" required autofocus>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Datum početka</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Datum završetka</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-control">
                        <div class="form-text">Ostavi prazno ako je frekvencija još uvek aktivna.</div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-lg me-1"></i> Sačuvaj
                    </button>
                    <a href="{{ route('bunari.show', $bunar) }}" class="btn btn-outline-secondary">Otkaži</a>
                </div>
            </form>
        </div>
    </div>
@endsection
