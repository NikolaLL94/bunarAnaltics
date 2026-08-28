@extends('layouts.app')

@section('title', 'Novi bunar')

@section('content')
    <div class="page-header">
        <h3>Novi bunar</h3>
    </div>

    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('bunari.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Lokacija</label>
                    <input type="text" name="lokacija" value="{{ old('lokacija') }}" class="form-control" placeholder="npr. Bunar Severna zona 1" required autofocus>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-lg me-1"></i> Sačuvaj
                    </button>
                    <a href="{{ route('bunari.index') }}" class="btn btn-outline-secondary">Otkaži</a>
                </div>
            </form>
        </div>
    </div>
@endsection
