<?php

namespace App\Http\Controllers;

use App\Models\Bunar;
use App\Models\BunarFrekvencija;
use Illuminate\Http\Request;

class BunarFrekvencijaController extends Controller
{
    public function create(Bunar $bunar)
    {
        return view('frekvencije.create', compact('bunar'));
    }

    public function store(Request $request, Bunar $bunar)
    {
        $data = $request->validate([
            'frekvencija' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $bunar->frekvencije()->create($data);

        return redirect()->route('bunari.show', $bunar)->with('success', 'Frekvencija je uspešno dodata.');
    }

    public function edit(Bunar $bunar, BunarFrekvencija $frekvencija)
    {
        return view('frekvencije.edit', compact('bunar', 'frekvencija'));
    }

    public function update(Request $request, Bunar $bunar, BunarFrekvencija $frekvencija)
    {
        $data = $request->validate([
            'frekvencija' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $frekvencija->update($data);

        return redirect()->route('bunari.show', $bunar)->with('success', 'Frekvencija je uspešno izmenjena.');
    }

    public function destroy(Bunar $bunar, BunarFrekvencija $frekvencija)
    {
        $frekvencija->delete();

        return redirect()->route('bunari.show', $bunar)->with('success', 'Frekvencija je uspešno obrisana.');
    }
}
