@extends('layouts.app')

@section('title', 'Bunari')

@section('content')
    <div class="d-flex justify-content-between align-items-center page-header flex-wrap gap-2">
        <div>
            <h3 class="mb-0">Bunari</h3>
            <p class="text-muted mb-0">Pregled svih bunara, njihovih frekvencija i protoka.</p>
        </div>
        <a href="{{ route('bunari.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg me-1"></i> Novi bunar
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('bunari.index') }}" class="row g-2">
                <div class="col-sm-8 col-md-6">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Pretraga po lokaciji...">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i> Pretraži
                    </button>
                </div>
                @if(request('q'))
                    <div class="col-auto">
                        <a href="{{ route('bunari.index') }}" class="btn btn-link text-decoration-none">Poništi</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lokacija</th>
                        <th>Frekvencije</th>
                        <th>Zapisi protoka</th>
                        <th class="text-end">Akcije</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bunari as $bunar)
                        <tr>
                            <td>{{ $bunar->id }}</td>
                            <td>
                                <a href="{{ route('bunari.show', $bunar) }}" class="fw-semibold text-dark">
                                    <i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $bunar->lokacija }}
                                </a>
                            </td>
                            <td><span class="badge badge-soft">{{ $bunar->frekvencije_count }}</span></td>
                            <td><span class="badge badge-soft">{{ $bunar->protoci_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('bunari.show', $bunar) }}" class="btn btn-sm btn-outline-secondary" title="Pregled">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('bunari.edit', $bunar) }}" class="btn btn-sm btn-outline-secondary" title="Izmeni">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('bunari.destroy', $bunar) }}" method="POST" class="d-inline" onsubmit="return confirm('Obrisati bunar {{ $bunar->lokacija }} i sve povezane podatke?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Obriši">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-droplet display-6 d-block mb-2"></i>
                                    Nema unetih bunara.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $bunari->links() }}
    </div>
@endsection
