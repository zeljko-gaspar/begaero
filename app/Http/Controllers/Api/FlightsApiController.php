<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FlightsApiController extends Controller
{
    public function index()
    {
        $xmlUrl = "https://beg.aero/sites/default/files/data/redLetenja.xml";

        try {
            $response = file_get_contents($xmlUrl);
            if (!$response) {
                return response()->json(['error' => 'Nema odgovora sa beg.aero'], 500);
            }

            $xml = simplexml_load_string($response);
            if (!$xml) {
                return response()->json(['error' => 'Greška pri parsiranju XML fajla'], 500);
            }

            $flights = [];
            foreach ($xml->LET as $flight) {
                $flights[] = [
                    "tip" => (string) $flight->TIP,
                    "broj_leta" => (string) $flight->BROJ_LETA,
                    "destinacija" => (string) $flight->DESTINACIJA,
                    "st" => (string) $flight->ST,
                    "et" => (string) $flight->ET,
                    "remark" => (string) $flight->REMARK,
                    "datum" => (string) $flight->DATUM,
                    "tip_aviona" => (string) $flight->TIP_AVIONA,
                    "gate_bay" => (string) $flight->GATE_BAY,
                    "terminal" => (string) $flight->TERMINAL
                ];
            }

            return response()->json($flights, 200, [], JSON_UNESCAPED_UNICODE);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Greška na serveru: ' . $e->getMessage()], 500);
        }
    }
}
