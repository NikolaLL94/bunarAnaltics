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

        $od = $request->input(
            'od',
            now()->startOfYear()->format('Y-m-d')
        );

        $do = $request->input(
            'do',
            now()->endOfYear()->format('Y-m-d')
        );

        $cenaGradskeVode = (float) $request->input(
            'cena_vode',
            200
        );

        $rezultat = null;

        if ($bunarId) {

            $bunar = Bunar::with([
                'frekvencije' => function ($query) {
                    $query->orderBy('start_date');
                },

                'potrosnje' => function ($query) {
                    $query->orderBy('godina')
                        ->orderBy('mesec');
                },
            ])->findOrFail($bunarId);

            $datumOd = Carbon::parse($od)->startOfDay();
            $datumDo = Carbon::parse($do)->endOfDay();

            /*
             |--------------------------------------------------------------------------
             | VALIDACIJA DATUMA
             |--------------------------------------------------------------------------
             */

            if ($datumDo->lt($datumOd)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'do' => 'Datum "Do" mora biti nakon datuma "Od".',
                    ]);
            }


            /*
             |--------------------------------------------------------------------------
             | ISTORIJSKA POTROŠNJA GRADSKOG VODOVODA
             |--------------------------------------------------------------------------
             |
             | Podaci iz potrosnje predstavljaju potrošnju pre korišćenja bunara.
             |
             */

            $istorijskePotrosnje = $bunar->potrosnje;

            $brojIstorijskihMeseci = $istorijskePotrosnje->count();

            $ukupnaIstorijskaPotrosnja = (float) $istorijskePotrosnje->sum(
                'utrosak_vode'
            );

            $prosecnaMsecnaPotrosnja = $brojIstorijskihMeseci > 0
                ? $ukupnaIstorijskaPotrosnja / $brojIstorijskihMeseci
                : 0;


            /*
             |--------------------------------------------------------------------------
             | MESEČNI PREGLED
             |--------------------------------------------------------------------------
             */

            $mesecniPregled = [];

            $ukupnoM3Bunar = 0;
            $ukupnoM3GradskaVoda = 0;
            $ukupnoPokrivenoBunarom = 0;
            $ukupnaUsteda = 0;


            $trenutniMesec = $datumOd->copy()->startOfMonth();
            $poslednjiMesec = $datumDo->copy()->startOfMonth();


            while ($trenutniMesec->lte($poslednjiMesec)) {

                $mesecOd = $trenutniMesec->copy()->startOfMonth();
                $mesecDo = $trenutniMesec->copy()->endOfMonth();


                /*
                 * Presek konkretnog meseca sa izabranim periodom.
                 */

                $periodOd = $mesecOd->greaterThan($datumOd)
                    ? $mesecOd
                    : $datumOd;

                $periodDo = $mesecDo->lessThan($datumDo)
                    ? $mesecDo
                    : $datumDo;


                /*
                 * Broj dana koji ulazi u obračun.
                 */

                $brojDana = $periodOd->diffInDays($periodDo) + 1;


                /*
                 |--------------------------------------------------------------------------
                 | VODA IZ BUNARA
                 |--------------------------------------------------------------------------
                 |
                 | Protok je L/s.
                 |
                 | 1 sat = 3600 sekundi
                 | radi se 7 sati dnevno
                 |
                 | L/s × 3600 × 7 × broj_dana / 1000 = m³
                 |
                 */

                $bunarM3 = 0;

                $ukupnoSatiRada = $brojDana * 7;

                $aktivneFrekvencije = [];


                foreach ($bunar->frekvencije as $frekvencija) {

                    $frekvencijaOd = Carbon::parse(
                        $frekvencija->start_date
                    )->startOfDay();

                    $frekvencijaDo = $frekvencija->end_date
                        ? Carbon::parse(
                            $frekvencija->end_date
                        )->endOfDay()
                        : $datumDo;


                    /*
                     * Proveravamo da li se frekvencija preklapa
                     * sa obračunskim periodom ovog meseca.
                     */

                    $presekOd = $frekvencijaOd->greaterThan($periodOd)
                        ? $frekvencijaOd
                        : $periodOd;

                    $presekDo = $frekvencijaDo->lessThan($periodDo)
                        ? $frekvencijaDo
                        : $periodDo;


                    if ($presekOd->gt($presekDo)) {
                        continue;
                    }


                    /*
                     * Koliko dana ova frekvencija važi
                     * tokom ovog meseca?
                     */

                    $danaFrekvencije = $presekOd->diffInDays(
                        $presekDo
                    ) + 1;


                    $protokLs = (float) $frekvencija->frekvencija;


                    /*
                     * Količina vode:
                     *
                     * L/s × 3600 × 7h × broj dana / 1000
                     */

                    $m3 = (
                        $protokLs
                        * 3600
                        * 7
                        * $danaFrekvencije
                    ) / 1000;


                    $bunarM3 += $m3;


                    $aktivneFrekvencije[] = [
                        'protok_ls' => $protokLs,
                        'broj_dana' => $danaFrekvencije,
                        'm3' => $m3,
                    ];
                }


                /*
                 |--------------------------------------------------------------------------
                 | GRADSKA VODA
                 |--------------------------------------------------------------------------
                 |
                 | Za svaki puni mesec koristimo istorijski prosečni mesečni
                 | utrošak.
                 |
                 */

                $gradskaVodaM3 = $prosecnaMsecnaPotrosnja;


                /*
                 |--------------------------------------------------------------------------
                 | KOLIKO GRADSKE VODE MOŽE DA ZAMENI BUNAR
                 |--------------------------------------------------------------------------
                 */

                $pokrivenoBunarom = min(
                    $bunarM3,
                    $gradskaVodaM3
                );


                /*
                 |--------------------------------------------------------------------------
                 | TROŠAK GRADSKE VODE
                 |--------------------------------------------------------------------------
                 */

                $gradskaVodaTrosak =
                    $gradskaVodaM3 * $cenaGradskeVode;


                /*
                 |--------------------------------------------------------------------------
                 | VREDNOST VODE KOJU SMO ZAMENILI BUNAROM
                 |--------------------------------------------------------------------------
                 */

                $usteda =
                    $pokrivenoBunarom * $cenaGradskeVode;


                /*
                 |--------------------------------------------------------------------------
                 | PROCENAT POKRIVENOSTI
                 |--------------------------------------------------------------------------
                 */

                $procenatPokrivenosti = $gradskaVodaM3 > 0
                    ? (
                        $pokrivenoBunarom
                        / $gradskaVodaM3
                    ) * 100
                    : 0;


                /*
                 |--------------------------------------------------------------------------
                 | AKUMULACIJA
                 |--------------------------------------------------------------------------
                 */

                $ukupnoM3Bunar += $bunarM3;

                $ukupnoM3GradskaVoda += $gradskaVodaM3;

                $ukupnoPokrivenoBunarom += $pokrivenoBunarom;

                $ukupnaUsteda += $usteda;


                /*
                 |--------------------------------------------------------------------------
                 | MESEČNI RED
                 |--------------------------------------------------------------------------
                 */

                $mesecniPregled[] = [

                    'godina' => $trenutniMesec->year,

                    'mesec' => $trenutniMesec->month,

                    'naziv_meseca' => $this->nazivMeseca(
                        $trenutniMesec->month
                    ),

                    'broj_dana' => $brojDana,

                    'sati_rada' => $ukupnoSatiRada,

                    'protok_ls' => count($aktivneFrekvencije) === 1
                        ? $aktivneFrekvencije[0]['protok_ls']
                        : null,

                    'bunar_m3' => $bunarM3,

                    'gradska_voda_m3' => $gradskaVodaM3,

                    'pokriveno_bunarom' => $pokrivenoBunarom,

                    'gradska_voda_trosak' => $gradskaVodaTrosak,

                    'usteda' => $usteda,

                    'procenat_pokrivenosti' => $procenatPokrivenosti,

                    'frekvencije' => $aktivneFrekvencije,
                ];


                $trenutniMesec->addMonth();
            }


            /*
             |--------------------------------------------------------------------------
             | UKUPNI TROŠAK GRADSKE VODE
             |--------------------------------------------------------------------------
             */

            $ukupanTrosakGradskeVode =
                $ukupnoM3GradskaVoda
                * $cenaGradskeVode;


            /*
             |--------------------------------------------------------------------------
             | PROCENAT UŠTEDE
             |--------------------------------------------------------------------------
             */

            $procenatUstede =
                $ukupanTrosakGradskeVode > 0

                    ? (
                        $ukupnaUsteda
                        / $ukupanTrosakGradskeVode
                    ) * 100

                    : 0;


            /*
             |--------------------------------------------------------------------------
             | REZULTAT
             |--------------------------------------------------------------------------
             */

            $rezultat = [

                'bunar' => $bunar,

                'datum_od' => $datumOd,

                'datum_do' => $datumDo,


                /*
                 * Istorijski podaci
                 */

                'broj_istorijskih_meseci' =>
                    $brojIstorijskihMeseci,

                'ukupna_istorijska_potrosnja' =>
                    $ukupnaIstorijskaPotrosnja,

                'prosecna_msecna_potrosnja' =>
                    $prosecnaMsecnaPotrosnja,


                /*
                 * Period
                 */

                'broj_meseci' =>
                    count($mesecniPregled),


                /*
                 * Bunar
                 */

                'ukupno_m3_bunar' =>
                    $ukupnoM3Bunar,


                /*
                 * Gradska voda
                 */

                'ukupno_m3_gradska_voda' =>
                    $ukupnoM3GradskaVoda,

                'cena_gradske_vode' =>
                    $cenaGradskeVode,

                'ukupan_trosak_gradske_vode' =>
                    $ukupanTrosakGradskeVode,


                /*
                 * Pokrivenost
                 */

                'ukupno_pokriveno_bunarom' =>
                    $ukupnoPokrivenoBunarom,


                /*
                 * Ušteda
                 */

                'usteda' =>
                    $ukupnaUsteda,

                'procenat_ustede' =>
                    $procenatUstede,


                /*
                 * Detalji
                 */

                'mesecni_pregled' =>
                    $mesecniPregled,
            ];
        }


        return view(
            'metrike.index',
            compact(
                'bunari',
                'rezultat',
                'bunarId',
                'od',
                'do',
                'cenaGradskeVode'
            )
        );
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
