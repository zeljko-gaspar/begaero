<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\ExportAsDocProcedure;
class ExportAsDocProcedureSeeder extends Seeder
{ /** * Run the database seeds. */
    public function run(): void
    {
        $json = File::get(database_path('seeders/data/export-as-doc-procedures.json'));
        $data = json_decode($json, true);
        foreach ($data as $key => $item) {
            ExportAsDocProcedure::create(['destination' => $item['label'] ?? $key, 'doc_prepare' => $item['doc_prepare'] ?? null, 'binder' => $item['binder'] ?? null, 'kos' => $item['kos'] ?? null, 'customs' => $item['customs'] ?? null, 'envelope' => $item['envelope'] ?? null, 'above_envelope' => $item['above_envelope'] ?? null, 'coordinator' => $item['coordinator'] ?? null, 'pir' => $item['pir'] ?? null, 'uld' => $item['uld'] ?? null, 'flights' => $item['flights'] ?? null, 'notes' => $item['notes'] ?? null,]);
        }
    }
}