<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EarningsApiController extends Controller
{
    public function calculate(Request $request)
    {
        try {

            // 1) Primi podatke
            $osnovna = $request->input('osnovna_bruto', 0);
            $stimulacija = $request->input('stimulacija', 0);
            $sezonski_bonus = $request->input('sezonski_bonus', 0);
            $prekovremeni_sati = $request->input('prekovremeni_sati', 0);
            $nocni_sati = $request->input('nocni_sati', 0);
            $praznici_sati = $request->input('praznici_sati', 0);
            $odsustvo_sati = $request->input('odsustvo_sati', 0);
            $minuli_rad_proc = $request->input('minuli_rad_proc', 0);
            $topli_obrok = $request->input('topli_obrok', 0);
            $regres = $request->input('regres', 0);
            $bonus_bruto = $request->input('bonus_bruto', 0);
            $bonus_ispravka = $request->input('bonus_ispravka', 0);

            // 2) Izračunavanja (primer – prilagodi ako želiš)
            $satnica = $osnovna / 174;

            $bruto_prekovremeni = $satnica * 1.26 * $prekovremeni_sati;
            $bruto_nocni = $satnica * 0.26 * $nocni_sati;
            $bruto_praznici = $satnica * 1.10 * $praznici_sati;
            $bruto_odsustvo = $satnica * $odsustvo_sati;
            $bruto_minuli_rad = $osnovna * ($minuli_rad_proc / 100);

            $bruto_ukupno =
                $osnovna +
                $stimulacija +
                $sezonski_bonus +
                $bruto_prekovremeni +
                $bruto_nocni +
                $bruto_praznici +
                $bruto_odsustvo +
                $bruto_minuli_rad +
                $bonus_bruto +
                $bonus_ispravka;

            $osnovica_za_porez = $bruto_ukupno;

            $porez = $osnovica_za_porez * 0.1;
            $pio = $osnovica_za_porez * 0.14;
            $zdravstveno = $osnovica_za_porez * 0.0515;
            $nezaposlenost = $osnovica_za_porez * 0.0075;

            $neto_osnovna = $osnovna - ($osnovna * 0.1 + $osnovna * 0.14 + $osnovna * 0.0515 + $osnovna * 0.0075);

            $neto_isplata =
                $bruto_ukupno -
                ($porez + $pio + $zdravstveno + $nezaposlenost) +
                $topli_obrok +
                $regres;

            // 3) Vrati JSON koji tvoj JS očekuje
            return response()->json([
                'bruto' => $osnovna,
                'neto_osnovna' => $neto_osnovna,
                'satnica' => $satnica,
                'stimulacija' => $stimulacija,
                'sezonski_bonus' => $sezonski_bonus,
                'prekovremeni_sati' => $prekovremeni_sati,
                'bruto_prekovremeni' => $bruto_prekovremeni,
                'bruto_nocni' => $bruto_nocni,
                'bruto_praznici' => $bruto_praznici,
                'bruto_odsustvo' => $bruto_odsustvo,
                'minuli_rad_proc' => $minuli_rad_proc,
                'bruto_minuli_rad' => $bruto_minuli_rad,
                'topli_obrok' => $topli_obrok,
                'regres' => $regres,
                'bonus_bruto' => $bonus_bruto,
                'bonus_ispravka' => $bonus_ispravka,
                'bruto_ukupno' => $bruto_ukupno,
                'osnovica_za_porez' => $osnovica_za_porez,
                'porez' => $porez,
                'pio' => $pio,
                'zdravstveno' => $zdravstveno,
                'nezaposlenost' => $nezaposlenost,
                'neto_isplata' => $neto_isplata,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Greška na serveru: ' . $e->getMessage(),
            ], 500);
        }
    }
}
