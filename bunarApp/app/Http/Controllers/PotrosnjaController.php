<?php

namespace App\Http\Controllers;

use App\Models\Bunar;
use App\Models\Potrosnja;
use Illuminate\Http\Request;

class PotrosnjaController extends Controller
{
    public function create(Bunar $bunar)
    {
        return view('potrosnje.create', compact('bunar'));
    }

    public function store(Request $request, Bunar $bunar)
    {
        $data = $request->validate([
            'godina' => ['required', 'integer', 'min:2000', 'max:2100'],
            'mesec' => ['required', 'integer', 'min:1', 'max:12'],
            'utrosak_vode' => ['required', 'numeric', 'min:0'],
            'utrosak_kanalizacije' => ['required', 'numeric', 'min:0'],
            'cena' => ['required', 'numeric', 'min:0'],
        ]);

        $bunar->potrosnje()->create($data);

        return redirect()
            ->route('bunari.show', $bunar)
            ->with('success', 'Potrošnja je uspešno dodata.');
    }

    public function edit(Bunar $bunar, Potrosnja $potrosnja)
    {
        return view('potrosnje.edit', compact('bunar', 'potrosnja'));
    }

    public function update(
        Request $request,
        Bunar $bunar,
        Potrosnja $potrosnja
    ) {
        $data = $request->validate([
            'godina' => ['required', 'integer', 'min:2000', 'max:2100'],
            'mesec' => ['required', 'integer', 'min:1', 'max:12'],
            'utrosak_vode' => ['required', 'numeric', 'min:0'],
            'utrosak_kanalizacije' => ['required', 'numeric', 'min:0'],
            'cena' => ['required', 'numeric', 'min:0'],
        ]);

        $potrosnja->update($data);

        return redirect()
            ->route('bunari.show', $bunar)
            ->with('success', 'Potrošnja je uspešno izmenjena.');
    }

    public function destroy(Bunar $bunar, Potrosnja $potrosnja)
    {
        $potrosnja->delete();

        return redirect()
            ->route('bunari.show', $bunar)
            ->with('success', 'Potrošnja je uspešno obrisana.');
    }
}
