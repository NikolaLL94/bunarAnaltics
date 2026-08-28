<?php

namespace App\Http\Controllers;

use App\Models\Bunar;
use Illuminate\Http\Request;

class BunarController extends Controller
{
    public function index(Request $request)
    {
        $query = Bunar::query()->withCount(['frekvencije', 'protoci']);

        if ($search = $request->get('q')) {
            $query->where('lokacija', 'like', "%{$search}%");
        }

        $bunari = $query->orderBy('lokacija')->paginate(10)->withQueryString();

        return view('bunari.index', compact('bunari', 'search'));
    }

    public function create()
    {
        return view('bunari.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lokacija' => ['required', 'string', 'max:255'],
        ]);

        $bunar = Bunar::create($data);

        return redirect()->route('bunari.show', $bunar)->with('success', 'Bunar je uspešno dodat.');
    }

    public function show(Bunar $bunar)
    {
        $bunar->load([
            'frekvencije' => fn ($q) => $q->orderByDesc('start_date'),
        ]);

        $bunar->setRelation(
            'protoci',
            $bunar->protoci()
                ->orderByDesc('godina')
                ->orderByDesc('mesec')
                ->paginate(10)
        );

        return view('bunari.show', compact('bunar'));
    }

    public function edit(Bunar $bunar)
    {
        return view('bunari.edit', compact('bunar'));
    }

    public function update(Request $request, Bunar $bunar)
    {
        $data = $request->validate([
            'lokacija' => ['required', 'string', 'max:255'],
        ]);

        $bunar->update($data);

        return redirect()->route('bunari.show', $bunar)->with('success', 'Bunar je uspešno izmenjen.');
    }

    public function destroy(Bunar $bunar)
    {
        $bunar->delete();

        return redirect()->route('bunari.index')->with('success', 'Bunar je uspešno obrisan.');
    }
}
