<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DisenosSeeder extends Seeder {
    public function run(): void {
        DB::table('disenos')->insert([
            [
                'codigoDiseno' => 'D001',
                'codigoPrograma' => 'P001',
                'versionPrograma' => '1.0',
                'nombrePrograma' => 'Programa Ejemplo',
                'lineaTecnologica' => 'Linea 1',
                'redTecnologica' => 'Red 1',
                'redConocimiento' => 'Conocimiento 1',
                'horasDesarrolloLectiva' => 120,
                'horasDesarrolloProductiva' => 80,
                'mesesDesarrolloLectiva' => 6,
                'mesesDesarrolloProductiva' => 4,
                'horasDesarrolloDiseno' => 20,
                'mesesDesarrolloDiseno' => 2,
                'nivelAcademicoIngreso' => 'Bachiller',
                'gradoNivelAcademico' => 1,
                'formacionTrabajoDesarrolloHumano' => 'Si',
                'edadMinima' => 18,
                'requisitosAdicionales' => 'Ninguno',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
