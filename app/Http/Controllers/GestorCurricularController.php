<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Diseno;
use App\Models\Competencia;
use App\Models\Rap;

class GestorCurricularController extends Controller {
    public function index() {
        $disenos = Diseno::all();
        $competencias = Competencia::all();
        $raps = Rap::all();
        return view('gestor-curricular', compact('disenos', 'competencias', 'raps'));
    }

    public function importCompetencias(Request $request) {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        if ($request->hasFile('csv_file')) {
            $file = $request->file('csv_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('imports', $fileName, 'local');

            try {
                // Read CSV file
                $csvContent = Storage::get($filePath);
                $lines = str_getcsv($csvContent, "\n");

                if (empty($lines)) {
                    return redirect()->back()->with('error', 'El archivo CSV está vacío');
                }

                // Parse header
                $header = str_getcsv(array_shift($lines));
                $imported = 0;
                $skipped = 0;

                foreach ($lines as $lineNumber => $line) {
                    $data = str_getcsv($line);

                    if (count($data) !== count($header)) {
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
                        $skipped++;
                    }
                }

                // Clean up uploaded file
                Storage::delete($filePath);

                return redirect()->back()->with('success', "Importación completada: {$imported} registros importados, {$skipped} omitidos");

            } catch (\Exception $e) {
                // Clean up uploaded file
                Storage::delete($filePath);
                return redirect()->back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('error', 'No se pudo procesar el archivo');
    }

    public function truncateCompetencias() {
        try {
            DB::table('competencias')->truncate();
            return redirect()->back()->with('success', 'Todos los registros de competencias han sido eliminados');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar registros: ' . $e->getMessage());
        }
    }
}
