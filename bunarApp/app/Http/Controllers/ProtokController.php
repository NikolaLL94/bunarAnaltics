<?php

namespace App\Http\Controllers;

use App\Models\Bunar;
use App\Models\Protok;
use Illuminate\Http\Request;

class ProtokController extends Controller
{
    public function create(Bunar $bunar)
    {
        return view('protok.create', compact('bunar'));
    }

    public function store(Request $request, Bunar $bunar)
    {
        $data = $request->validate([
            'godina' => ['required', 'integer', 'min:1900', 'max:2100'],
            'mesec' => ['required', 'integer', 'min:1', 'max:12'],
            'broj_dana' => ['required', 'integer', 'min:0', 'max:31'],
            'broj_sati' => ['required', 'integer', 'min:0', 'max:744'],
        ]);

        $bunar->potrosnje()->create($data);

        return redirect()->route('bunari.show', $bunar)->with('success', 'Protok je uspešno dodat.');
    }

    public function edit(Bunar $bunar, Protok $protok)
    {
        return view('protok.edit', compact('bunar', 'protok'));
    }

    public function update(Request $request, Bunar $bunar, Protok $protok)
    {
        $data = $request->validate([
            'godina' => ['required', 'integer', 'min:1900', 'max:2100'],
            'mesec' => ['required', 'integer', 'min:1', 'max:12'],
            'broj_dana' => ['required', 'integer', 'min:0', 'max:31'],
            'broj_sati' => ['required', 'integer', 'min:0', 'max:744'],
        ]);

        $protok->update($data);

        return redirect()->route('bunari.show', $bunar)->with('success', 'Protok je uspešno izmenjen.');
    }

    public function destroy(Bunar $bunar, Protok $protok)
    {
        $protok->delete();

        return redirect()->route('bunari.show', $bunar)->with('success', 'Protok je uspešno obrisan.');
    }
}
