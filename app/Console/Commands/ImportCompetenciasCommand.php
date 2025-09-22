<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportCompetenciasCommand extends Command
{
    protected $signature = 'import:competencias {file : The CSV file path to import}';
    protected $description = 'Import competencias data from a CSV file';

    public function handle()
    {
        $filePath = $this->argument('file');

        // Check if file exists
        if (!Storage::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return 1;
        }

        $this->info("Importing competencias from: {$filePath}");

        // Read CSV file
        $csvContent = Storage::get($filePath);
        $lines = str_getcsv($csvContent, "\n");

        if (empty($lines)) {
            $this->error("CSV file is empty");
            return 1;
        }

        // Parse header
        $header = str_getcsv(array_shift($lines));
        $this->info("Found " . count($lines) . " records to import");

        $imported = 0;
        $skipped = 0;

        foreach ($lines as $lineNumber => $line) {
            $data = str_getcsv($line);

            if (count($data) !== count($header)) {
                $this->warn("Skipping line " . ($lineNumber + 2) . ": incorrect number of columns");
                $skipped++;
                continue;
            }

            // Map CSV data to database columns
            $record = array_combine($header, $data);

            try {
                DB::table('competencias')->insert([
                    'codigoDisenoCompetenciaReporte' => $record['codigoDisenoCompetenciaReporte'],
                    'codigoCompetenciaReporte' => $record['codigoCompetenciaReporte'],
                    'codigoCompetenciaPDF' => $record['codigoCompetenciaPDF'] ?? null,
                    'nombreCompetencia' => $record['nombreCompetencia'],
                    'normaUnidadCompetencia' => $record['normaUnidadCompetencia'] ?? null,
                    'horasDesarrolloCompetencia' => isset($record['horasDesarrolloCompetencia']) ? (float)$record['horasDesarrolloCompetencia'] : null,
                    'requisitosAcademicosInstructor' => $record['requisitosAcademicosInstructor'] ?? null,
                    'experienciaLaboralInstructor' => $record['experienciaLaboralInstructor'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $imported++;
            } catch (\Exception $e) {
                $this->warn("Error importing line " . ($lineNumber + 2) . ": " . $e->getMessage());
                $skipped++;
            }
        }

        $this->info("Import completed:");
        $this->info("- Successfully imported: {$imported} records");
        $this->info("- Skipped: {$skipped} records");

        return 0;
    }
}
