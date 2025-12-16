<?php

namespace Database\Seeders;
use App\Models\Document;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ["name" => "RASPORED - novembar 2025.", "link" => "#"],
            ["name" => "IZVOZ AS - TSA", "link" => "downloads/tsa.pdf"],
            ["name" => "IZVOZ AS - WEIGHT STATEMENT", "link" => "downloads/weight-statement-air-serbia.pdf"],
            ["name" => "IZVOZ AS - WEIGHT STATEMENT (nova kompanija)", "link" => "downloads/weight-statement-novo.docx"],
            ["name" => "IZVOZ AS - NOTOC", "link" => "downloads/notoc-air-serbia.pdf"],
            ["name" => "IZVOZ AS - NOTOC (popunjen)", "link" => "downloads/notoc-popunjen.pdf"],
            ["name" => "IZVOZ AS - Security Declaration", "link" => "downloads/security-declaration-air-serbia.pdf"],
            ["name" => "IZVOZ AS - REGULATED AGENT STATEMENT", "link" => "downloads/regulated-agent-statement.pdf"],
            ["name" => "IZVOZ AS - MAAS", "link" => "downloads/maas.pdf"],
            ["name" => "IZVOZ AS - CHECK LIST RUSSIA", "link" => "downloads/cek-lista-rusija.pdf"],
            ["name" => "IZVOZ stranci - DNEVNI IZVEŠTAJ - LH/OS", "link" => "downloads/dnevni-izvestaj-lh-os.pdf"],
            ["name" => "IZVOZ stranci - CHARTER TEMU", "link" => "downloads/charter-temu.docx"],
            ["name" => "IZVOZ stranci - WEIGHT STATEMENT - Hainan", "link" => "downloads/weight-statement-hu.xlsx"],
            ["name" => "IZVOZ stranci - NOTOC - Hainan", "link" => "downloads/notoc-hu.doc"],
            ["name" => "IZVOZ stranci - TAG - Hainan", "link" => "downloads/teg-hu.docx"],
            ["name" => "UVOZ - DGR KODOVI", "link" => "downloads/dgr-kodovi.docx"],
        ];

        foreach ($items as $item) {
            Document::create($item);
        }
    }
}
