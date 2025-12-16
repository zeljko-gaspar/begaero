<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExportForeignDocProcedure;
use Illuminate\Support\Facades\File;

class ExportForeignDocProcedureSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/export-foreign-doc-procedures.json');
        $data = json_decode(File::get($jsonPath), true);

        foreach ($data as $code => $info) {
            ExportForeignDocProcedure::create([
                'company_code' => $code,
                'label' => $info['label'] ?? null,
                'manifest' => $info['manifest'] ?? null,
                'gatepass' => $info['gatepass'] ?? null,
                'weight_statement' => $info['weight_statement'] ?? null,
                'notoc' => $info['notoc'] ?? null,
                'dokumentacija' => $info['dokumentacija'] ?? null,
                'tegovi' => $info['tegovi'] ?? null,
                'letovi' => $info['letovi'] ?? null,
                'mejlovi' => $info['mejlovi'] ?? null,
                'napomene' => $info['napomene'] ?? null,
            ]);
        }
    }
}

