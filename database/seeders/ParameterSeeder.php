<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Parameter;

class ParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "title" => "FTP",
                "username" => "zeljkogaspar",
                "password" => "2S2?+,kr_Ahf1",
                "url" => "ftp.zeljko-gaspar.com",
                "note" => "X"
            ],
            [
                "title" => "Službeni emejl",
                "username" => "zeljko.gaspar@beg.aero",
                "password" => "Aerodrom2025.",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "Kale Logistics",
                "username" => "gasparz",
                "password" => "Zeljko_007",
                "url" => "vinciairports.kalelogostics.com/BEGLIVE/DashBoard.aspx",
                "note" => "radi samo u FireFox-u"
            ],
            [
                "title" => "Kale - Milenko",
                "username" => "milenko",
                "password" => "Bumbarilo!06",
                "url" => "vinciairports.kalelogostics.com/BEGLIVE/DashBoard.aspx",
                "note" => "X"
            ],
            [
                "title" => "Cargo Spot - Dejan Jovanovic - glavni ekran",
                "username" => "JOVANOVIC",
                "password" => "Coka110899@",
                "url" => "https://ju-cargospot-mt-prod-r1.champ.aero/",
                "note" => "X"
            ],
            [
                "title" => "Cargo Spot - Dejan Jovanovic",
                "username" => "JOVANOVIC",
                "password" => "Coka110899@",
                "url" => "cargospot-web.cscloud.champ.aero/ju-prod-mt/?args={%22m%22:%22H%22}",
                "note" => "X"
            ],
            [
                "title" => "Cargo Spot - Petar Milosavljevic",
                "username" => "petar",
                "password" => "milosavljevic",
                "url" => "https://cargospot-web.cscloud.champ.aero/ju-prod-mt/",
                "note" => "X"
            ],
            [
                "title" => "Cargo Spot - Nemanja Nikolic",
                "username" => "nemanja",
                "password" => "nikolic",
                "url" => "https://cargospot-web.cscloud.champ.aero/ju-prod-mt/",
                "note" => "X"
            ],
            [
                "title" => "lx pistolj",
                "username" => "habeg",
                "password" => "habeg1",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "lh/os pistolj (Gagi)",
                "username" => "U199866HHT",
                "password" => "nt4871",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "lh/os pistolj (Opačić)",
                "username" => "U199869HHT",
                "password" => "er8587",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "ju pištolj",
                "username" => "obuka",
                "password" => "obuka",
                "url" => "X",
                "note" => "X"
            ],
            [
                "title" => "Sažete deklaracije",
                "username" => "vule",
                "password" => "1",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "AMS client",
                "username" => "cargo",
                "password" => "cargoi",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IMPORT - sazete deklaracije",
                "username" => "sazete deklaracije",
                "password" => "Aerodrom.2025",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IMPORT - desno",
                "username" => "C Agency",
                "password" => "Aerodrom.2026.",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IMPORT - burger",
                "username" => "Stevo Burger",
                "password" => "Aerodrom2025.",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IMPORT - posta",
                "username" => "cargo mail",
                "password" => "Beograd.2026",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IMPORT - kiza",
                "username" => "Zoran Skoric",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IMPORT - do vrata",
                "username" => "Korisnik",
                "password" => "s.factor",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp EXPORT Air Serbia - do vrata",
                "username" => "",
                "password" => "Aerodrom2209!",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp EXPORT Air Serbia - 2",
                "username" => "",
                "password" => "Aerodrom2209!",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp EXPORT stranci - do stampaca",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp EXPORT stranci - 2",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp EXPORT Air Serbia - sef smene",
                "username" => "",
                "password" => "Aerodrom123!.",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp PIR - 1",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp PIR - 2",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp IZDAVANJE",
                "username" => "RCS Izdavanje",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp BLAGAJNA - levo",
                "username" => "",
                "password" => "Aerodrom.2025",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp BLAGAJNA - desno",
                "username" => "",
                "password" => "Aerodrom.2025",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "komp TRACING",
                "username" => "",
                "password" => "Aerodrom12345!",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač IMPORT - sazete",
                "username" => "sazete.deklaracije",
                "password" => "165167",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač IMPORT - desno",
                "username" => "c.agency1",
                "password" => "393072",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač IMPORT - posta",
                "username" => "cargo.mail",
                "password" => "546941",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač ŠEF SMENE",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač EXPORT - airserbia",
                "username" => "asrpo.cargo",
                "password" => "849846",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač EXPORT",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač PIR",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač IZDAVANJE",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač BLAGAJNA",
                "username" => "Cargo Cashier 2_Kkorisnici",
                "password" => "223252",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "štampač TRACING",
                "username" => "",
                "password" => "",
                "url" => "",
                "note" => "X"
            ],
            [
                "title" => "sazete deklaracije",
                "username" => "vule",
                "password" => "57376",
                "url" => "",
                "note" => "X"
            ]
        ];

        foreach ($data as $item) {
            Parameter::create($item);
        }
    }
}
