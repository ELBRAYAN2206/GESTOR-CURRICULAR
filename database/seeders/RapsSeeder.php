<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class RapsSeeder extends Seeder {
    public function run(): void {
        DB::table('raps')->insert([
            [
                'codigoDisenoCompetenciaReporteRap' => 'D001',
                'codigoRapReporte' => 'R001',
                'nombreRap' => 'Rap Ejemplo',
                'horasDesarrolloRap' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
