<?php

namespace App\Http\Controllers;

use App\Models\Bunar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MetricsController extends Controller
{
    public function index(Request $request)
    {
        $bunari = Bunar::orderBy('lokacija')->get();

        $bunarId = $request->input('bunar_id');
        $od = $request->input('od', now()->startOfMonth()->format('Y-m-d'));
        $do = $request->input('do', now()->format('Y-m-d'));
        $cenaGradskeVode = (float) $request->input('cena_vode', 200);

        $rezultat = null;

        if ($bunarId && $od && $do) {
            $bunar = Bunar::with([
                'frekvencije' => function ($query) {
                    $query->orderBy('start_date');
                },
                'protoci' => function ($query) {
                    $query->orderBy('godina')
                        ->orderBy('mesec');
                },
            ])->findOrFail($bunarId);

            $datumOd = Carbon::parse($od)->startOfDay();
            $datumDo = Carbon::parse($do)->endOfDay();

            if ($datumDo->lt($datumOd)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'do' => 'Datum "Do" mora biti nakon datuma "Od".'
                    ]);
            }

            /*
             * Mesečni protoci koji ulaze u izabrani period.
             */
            $protoci = $bunar->protoci->filter(function ($protok) use ($datumOd, $datumDo) {
                $mesecOd = Carbon::create(
                    $protok->godina,
                    $protok->mesec,
                    1
                )->startOfMonth();

                $mesecDo = $mesecOd->copy()->endOfMonth();

                return $mesecDo->gte($datumOd) &&
                       $mesecOd->lte($datumDo);
            });

            /*
             * Ukupan broj sati rada iz protoka.
             */
            $ukupnoSati = 0;

            /*
             * Ukupna količina vode.
             *
             * Pretpostavka:
             * broj_dana * broj_sati predstavlja period rada,
             * dok se stvarna količina računa preko aktivne frekvencije.
             */
            $ukupnoLitara = 0;

            $detaljiFrekvencije = [];

            foreach ($bunar->frekvencije as $frekvencija) {

                $frekvencijaOd = Carbon::parse($frekvencija->start_date)->startOfDay();

                $frekvencijaDo = $frekvencija->end_date
                    ? Carbon::parse($frekvencija->end_date)->endOfDay()
                    : $datumDo;

                /*
                 * Presek frekvencije sa izabranim periodom.
                 */
                $periodOd = $frekvencijaOd->greaterThan($datumOd)
                    ? $frekvencijaOd
                    : $datumOd;

                $periodDo = $frekvencijaDo->lessThan($datumDo)
                    ? $frekvencijaDo
                    : $datumDo;

                if ($periodOd->gt($periodDo)) {
                    continue;
                }

                /*
                 * Broj dana u preseku.
                 */
                $brojDana = $periodOd->copy()
                    ->startOfDay()
                    ->diffInDays(
                        $periodDo->copy()->startOfDay()
                    ) + 1;

                /*
                 * Protok je L/s.
                 *
                 * L/s × 3600 = L/h
                 * L/h / 1000 = m³/h
                 */
                $m3PoSatu = ((float) $frekvencija->frekvencija * 3600) / 1000;

                $sati = $brojDana * 24;

                $kolicinaM3 = $m3PoSatu * $sati;

                $ukupnoSati += $sati;
                $ukupnoLitara += $kolicinaM3 * 1000;

                $detaljiFrekvencije[] = [
                    'od' => $periodOd->format('d.m.Y'),
                    'do' => $periodDo->format('d.m.Y'),
                    'frekvencija' => (float) $frekvencija->frekvencija,
                    'broj_dana' => $brojDana,
                    'sati' => $sati,
                    'm3_po_satu' => $m3PoSatu,
                    'kolicina_m3' => $kolicinaM3,
                ];
            }

            $ukupnoM3 = $ukupnoLitara / 1000;

            /*
             * Trošak gradske vode.
             */
            $trosakGradskeVode = $ukupnoM3 * $cenaGradskeVode;

            /*
             * Za sada je trošak bunara 0 RSD.
             *
             * Kasnije ovde možemo dodati:
             * - struju pumpe
             * - cenu kWh
             * - održavanje
             * - amortizaciju
             */
            $trosakBunara = 0;

            $usteda = $trosakGradskeVode - $trosakBunara;

            /*
             * Mesečni pregled.
             */
            $mesecniPregled = [];

            $trenutniMesec = $datumOd->copy()->startOfMonth();
            $poslednjiMesec = $datumDo->copy()->startOfMonth();

            while ($trenutniMesec->lte($poslednjiMesec)) {

                $mesecOd = $trenutniMesec->copy()->startOfMonth();
                $mesecDo = $trenutniMesec->copy()->endOfMonth();

                $periodOd = $mesecOd->greaterThan($datumOd)
                    ? $mesecOd
                    : $datumOd;

                $periodDo = $mesecDo->lessThan($datumDo)
                    ? $mesecDo
                    : $datumDo;

                $mesecM3 = 0;

                foreach ($detaljiFrekvencije as $detalj) {

                    $fOd = Carbon::createFromFormat(
                        'd.m.Y',
                        $detalj['od']
                    )->startOfDay();

                    $fDo = Carbon::createFromFormat(
                        'd.m.Y',
                        $detalj['do']
                    )->endOfDay();

                    $presekOd = $fOd->greaterThan($periodOd)
                        ? $fOd
                        : $periodOd;

                    $presekDo = $fDo->lessThan($periodDo)
                        ? $fDo
                        : $periodDo;

                    if ($presekOd->gt($presekDo)) {
                        continue;
                    }

                    $dana = $presekOd->diffInDays($presekDo) + 1;

                    $m3PoSatu = $detalj['m3_po_satu'];

                    $mesecM3 += $dana * 24 * $m3PoSatu;
                }

                $mesecniPregled[] = [
                    'godina' => $trenutniMesec->year,
                    'mesec' => $trenutniMesec->month,
                    'naziv_meseca' => $this->nazivMeseca($trenutniMesec->month),
                    'kolicina_m3' => $mesecM3,
                    'cena_gradske_vode' => $mesecM3 * $cenaGradskeVode,
                    'usteda' => $mesecM3 * $cenaGradskeVode,
                ];

                $trenutniMesec->addMonth();
            }

            $rezultat = [
                'bunar' => $bunar,

                'datum_od' => $datumOd,
                'datum_do' => $datumDo,

                'ukupno_sati' => $ukupnoSati,

                'ukupno_m3' => $ukupnoM3,

                'cena_gradske_vode' => $cenaGradskeVode,

                'trosak_gradske_vode' => $trosakGradskeVode,

                'trosak_bunara' => $trosakBunara,

                'usteda' => $usteda,

                'procenat_ustede' => $trosakGradskeVode > 0
                    ? ($usteda / $trosakGradskeVode) * 100
                    : 0,

                'detalji_frekvencije' => $detaljiFrekvencije,

                'mesecni_pregled' => $mesecniPregled,
            ];
        }

        return view('metrike.index', compact(
            'bunari',
            'rezultat',
            'bunarId',
            'od',
            'do',
            'cenaGradskeVode'
        ));
    }

    private function nazivMeseca(int $mesec): string
    {
        return [
            1 => 'Januar',
            2 => 'Februar',
            3 => 'Mart',
            4 => 'April',
            5 => 'Maj',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Avgust',
            9 => 'Septembar',
            10 => 'Oktobar',
            11 => 'Novembar',
            12 => 'Decembar',
        ][$mesec];
    }
}
