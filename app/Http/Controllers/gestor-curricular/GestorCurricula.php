<?php

namespace App\Http\Controllers\GestorCurricular;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Diseno;
use App\Models\Competencia;
use App\Models\Rap;
use Illuminate\Support\Facades\DB;

class GestorCurricula extends Controller
{
    /**
     * Display the main curriculum management dashboard
     */
    public function index()
    {
        // Get statistics for the dashboard
        $stats = [
            'total_disenos' => Diseno::count(),
            'total_competencias' => Competencia::count(),
            'total_raps' => Rap::count(),
        ];

        // Get recent records for each module
        $recentDisenos = Diseno::latest()->take(5)->get();
        $recentCompetencias = Competencia::latest()->take(5)->get();
        $recentRaps = Rap::latest()->take(5)->get();

        return view('gestor-curricular.dashboard', compact(
            'stats',
            'recentDisenos',
            'recentCompetencias',
            'recentRaps'
        ));
    }

    /**
     * Show curriculum overview and relationships
     */
    public function overview()
    {
        // Get all disenos with their related data
        $disenos = Diseno::withCount(['competencias', 'raps'])->get();

        // Get statistics by programa
        $programaStats = Diseno::select('codigoPrograma', 'nombrePrograma')
            ->selectRaw('COUNT(*) as total_disenos')
            ->selectRaw('COUNT(DISTINCT versionPrograma) as total_versions')
            ->groupBy('codigoPrograma', 'nombrePrograma')
            ->get();

        return view('gestor-curricular.overview', compact('disenos', 'programaStats'));
    }

    /**
     * Show detailed curriculum for a specific programa
     */
    public function programaDetail($codigoPrograma)
    {
        $disenos = Diseno::where('codigoPrograma', $codigoPrograma)
            ->with(['competencias', 'raps'])
            ->orderBy('versionPrograma', 'desc')
            ->get();

        if ($disenos->isEmpty()) {
            return redirect()->route('gestor-curricula.overview')->with('error', 'Programa no encontrado');
        }

        $programaInfo = $disenos->first();

        return view('gestor-curricular.programa-detail', compact('disenos', 'programaInfo', 'codigoPrograma'));
    }

    /**
     * Generate reports for curriculum data
     */
    public function reports(Request $request)
    {
        $reportType = $request->get('type', 'general');

        switch ($reportType) {
            case 'competencias':
                $data = $this->generateCompetenciasReport();
                break;
            case 'disenos':
                $data = $this->generateDisenosReport();
                break;
            case 'raps':
                $data = $this->generateRapsReport();
                break;
            default:
                $data = $this->generateGeneralReport();
        }

        return view('gestor-curricular.reports', compact('data', 'reportType'));
    }

    /**
     * Generate general curriculum report
     */
    private function generateGeneralReport()
    {
        return [
            'title' => 'Reporte General del Sistema Curricular',
            'generated_at' => now(),
            'summary' => [
                'total_disenos' => Diseno::count(),
                'total_competencias' => Competencia::count(),
                'total_raps' => Rap::count(),
                'programas_unicos' => Diseno::distinct('codigoPrograma')->count(),
                'lineas_tecnologicas' => Diseno::distinct('lineaTecnologica')->count(),
            ],
            'top_programas' => Diseno::select('codigoPrograma', 'nombrePrograma')
                ->selectRaw('COUNT(*) as total_disenos')
                ->groupBy('codigoPrograma', 'nombrePrograma')
                ->orderBy('total_disenos', 'desc')
                ->take(10)
                ->get(),
            'recent_activity' => [
                'disenos' => Diseno::latest()->take(5)->get(),
                'competencias' => Competencia::latest()->take(5)->get(),
                'raps' => Rap::latest()->take(5)->get(),
            ]
        ];
    }

    /**
     * Generate competencias report
     */
    private function generateCompetenciasReport()
    {
        return [
            'title' => 'Reporte de Competencias',
            'generated_at' => now(),
            'summary' => [
                'total_competencias' => Competencia::count(),
                'competencias_con_horas' => Competencia::whereNotNull('horasDesarrolloCompetencia')->count(),
                'horas_promedio' => Competencia::whereNotNull('horasDesarrolloCompetencia')
                    ->selectRaw('AVG(horasDesarrolloCompetencia) as promedio')
                    ->first()->promedio ?? 0,
            ],
            'by_programa' => DB::table('competencias')
                ->join('disenos', 'competencias.codigoDisenoCompetenciaReporte', '=', 'disenos.codigoDiseno')
                ->select('disenos.codigoPrograma', 'disenos.nombrePrograma')
                ->selectRaw('COUNT(*) as total_competencias')
                ->selectRaw('AVG(competencias.horasDesarrolloCompetencia) as horas_promedio')
                ->groupBy('disenos.codigoPrograma', 'disenos.nombrePrograma')
                ->orderBy('total_competencias', 'desc')
                ->get(),
            'top_competencias' => Competencia::orderBy('horasDesarrolloCompetencia', 'desc')
                ->take(10)
                ->get()
        ];
    }

    /**
     * Generate disenos report
     */
    private function generateDisenosReport()
    {
        return [
            'title' => 'Reporte de Diseños Curriculares',
            'generated_at' => now(),
            'summary' => [
                'total_disenos' => Diseno::count(),
                'programas_unicos' => Diseno::distinct('codigoPrograma')->count(),
                'lineas_tecnologicas' => Diseno::distinct('lineaTecnologica')->count(),
                'horas_lectivas_total' => Diseno::sum('horasDesarrolloLectiva'),
                'horas_productivas_total' => Diseno::sum('horasDesarrolloProductiva'),
            ],
            'by_linea_tecnologica' => Diseno::select('lineaTecnologica')
                ->selectRaw('COUNT(*) as total_disenos')
                ->selectRaw('SUM(horasDesarrolloLectiva) as horas_lectivas')
                ->selectRaw('SUM(horasDesarrolloProductiva) as horas_productivas')
                ->groupBy('lineaTecnologica')
                ->orderBy('total_disenos', 'desc')
                ->get(),
            'by_nivel_academico' => Diseno::select('nivelAcademicoIngreso', 'gradoNivelAcademico')
                ->selectRaw('COUNT(*) as total_disenos')
                ->groupBy('nivelAcademicoIngreso', 'gradoNivelAcademico')
                ->orderBy('total_disenos', 'desc')
                ->get()
        ];
    }

    /**
     * Generate RAPs report
     */
    private function generateRapsReport()
    {
        return [
            'title' => 'Reporte de RAPs',
            'generated_at' => now(),
            'summary' => [
                'total_raps' => Rap::count(),
                'raps_asociados' => Rap::whereNotNull('codigoDiseno')->count(),
                'raps_sin_asociar' => Rap::whereNull('codigoDiseno')->count(),
            ],
            'by_tipo' => DB::table('raps')
                ->select('tipoRap')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('tipoRap')
                ->orderBy('total', 'desc')
                ->get(),
            'by_disenos' => DB::table('raps')
                ->join('disenos', 'raps.codigoDiseno', '=', 'disenos.codigoDiseno')
                ->select('disenos.codigoPrograma', 'disenos.nombrePrograma')
                ->selectRaw('COUNT(*) as total_raps')
                ->groupBy('disenos.codigoPrograma', 'disenos.nombrePrograma')
                ->orderBy('total_raps', 'desc')
                ->get()
        ];
    }

    /**
     * Synchronize data between modules
     */
    public function sync()
    {
        try {
            // Example: Ensure all competencias have corresponding disenos
            $orphanedCompetencias = Competencia::whereNotIn('codigoDisenoCompetenciaReporte',
                Diseno::pluck('codigoDiseno')->toArray()
            )->count();

            $orphanedRaps = Rap::whereNotNull('codigoDiseno')
                ->whereNotIn('codigoDiseno', Diseno::pluck('codigoDiseno')->toArray())
                ->count();

            $syncResults = [
                'orphaned_competencias' => $orphanedCompetencias,
                'orphaned_raps' => $orphanedRaps,
                'total_disenos' => Diseno::count(),
                'total_competencias' => Competencia::count(),
                'total_raps' => Rap::count(),
                'last_sync' => now()
            ];

            return view('gestor-curricular.sync', compact('syncResults'));

        } catch (\Exception $e) {
            return back()->with('error', 'Error durante la sincronización: ' . $e->getMessage());
        }
    }

    /**
     * Export curriculum data
     */
    public function export(Request $request)
    {
        $exportType = $request->get('type', 'complete');

        switch ($exportType) {
            case 'disenos':
                return $this->exportDisenos();
            case 'competencias':
                return $this->exportCompetencias();
            case 'raps':
                return $this->exportRaps();
            default:
                return $this->exportComplete();
        }
    }

    /**
     * Export complete curriculum data
     */
    private function exportComplete()
    {
        $filename = 'curriculum_completo_' . date('Y-m-d_H-i-s') . '.json';

        $data = [
            'disenos' => Diseno::all()->toArray(),
            'competencias' => Competencia::all()->toArray(),
            'raps' => Rap::all()->toArray(),
            'exported_at' => now()->toISOString(),
            'total_records' => [
                'disenos' => Diseno::count(),
                'competencias' => Competencia::count(),
                'raps' => Rap::count(),
            ]
        ];

        $headers = [
            'Content-type' => 'application/json',
            'Content-Disposition' => 'attachment; filename=' . $filename,
        ];

        return response()->json($data, 200, $headers);
    }

    /**
     * Export disenos data
     */
    private function exportDisenos()
    {
        $disenos = Diseno::all();
        $filename = 'disenos_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $filename,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($disenos) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'Código Diseño', 'Código Programa', 'Versión', 'Nombre Programa',
                'Línea Tecnológica', 'Red Tecnológica', 'Red Conocimiento',
                'Horas Lectivas', 'Horas Productivas', 'Meses Lectivas', 'Meses Productivas'
            ]);

            // Add data
            foreach ($disenos as $diseno) {
                fputcsv($file, [
                    $diseno->codigoDiseno,
                    $diseno->codigoPrograma,
                    $diseno->versionPrograma,
                    $diseno->nombrePrograma,
                    $diseno->lineaTecnologica,
                    $diseno->redTecnologica,
                    $diseno->redConocimiento,
                    $diseno->horasDesarrolloLectiva,
                    $diseno->horasDesarrolloProductiva,
                    $diseno->mesesDesarrolloLectiva,
                    $diseno->mesesDesarrolloProductiva
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export competencias data
     */
    private function exportCompetencias()
    {
        $competencias = Competencia::all();
        $filename = 'competencias_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $filename,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($competencias) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'Código Diseño', 'Código Competencia', 'Código PDF', 'Nombre Competencia',
                'Norma Unidad', 'Horas Desarrollo', 'Requisitos Académicos', 'Experiencia Laboral'
            ]);

            // Add data
            foreach ($competencias as $competencia) {
                fputcsv($file, [
                    $competencia->codigoDisenoCompetenciaReporte,
                    $competencia->codigoCompetenciaReporte,
                    $competencia->codigoCompetenciaPDF,
                    $competencia->nombreCompetencia,
                    $competencia->normaUnidadCompetencia,
                    $competencia->horasDesarrolloCompetencia,
                    $competencia->requisitosAcademicosInstructor,
                    $competencia->experienciaLaboralInstructor
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export RAPs data
     */
    private function exportRaps()
    {
        $raps = Rap::all();
        $filename = 'raps_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $filename,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($raps) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'Código RAP', 'Código Diseño', 'Tipo RAP', 'Nombre RAP',
                'Descripción', 'Horas', 'Créditos'
            ]);

            // Add data
            foreach ($raps as $rap) {
                fputcsv($file, [
                    $rap->codigoRap,
                    $rap->codigoDiseno,
                    $rap->tipoRap,
                    $rap->nombreRap,
                    $rap->descripcionRap,
                    $rap->horasRap,
                    $rap->creditosRap
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
