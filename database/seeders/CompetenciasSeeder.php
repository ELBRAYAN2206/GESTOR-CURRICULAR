<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CompetenciasSeeder extends Seeder {
    public function run(): void {
        DB::table('competencias')->insert([
            [
                'codigoDisenoCompetenciaReporte' => 'D001',
                'codigoCompetenciaReporte' => 'C001',
                'codigoCompetenciaPDF' => 'PDF001',
                'nombreCompetencia' => 'Competencia Ejemplo',
                'normaUnidadCompetencia' => 'Norma 1',
                'horasDesarrolloCompetencia' => 40,
                'requisitosAcademicosInstructor' => 'Licenciado',
                'experienciaLaboralInstructor' => '2 años',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
