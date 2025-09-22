<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetenciasSeeder extends Seeder
{
    public function run(): void
    {
        $competencias = [
            [
                'codigoDisenoCompetenciaReporte' => '134507-2-2',
                'codigoCompetenciaReporte' => '134507-2-2-1',
                'codigoCompetenciaPDF' => '134507-2-2-1',
                'nombreCompetencia' => 'Gestionar la producción de contenidos audiovisuales para diferentes plataformas y formatos',
                'normaUnidadCompetencia' => 'Gestionar la producción de contenidos audiovisuales para diferentes plataformas y formatos',
                'horasDesarrolloCompetencia' => 40.00,
                'requisitosAcademicosInstructor' => 'Título profesional en áreas relacionadas con la comunicación, el diseño o la producción audiovisual.',
                'experienciaLaboralInstructor' => 'Experiencia profesional mínima de 2 años en producción audiovisual, gestión de contenidos multimedia o áreas relacionadas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'codigoDisenoCompetenciaReporte' => '134507-2-2',
                'codigoCompetenciaReporte' => '134507-2-2-2',
                'codigoCompetenciaPDF' => '134507-2-2-2',
                'nombreCompetencia' => 'Desarrollar guiones para producciones audiovisuales',
                'normaUnidadCompetencia' => 'Desarrollar guiones para producciones audiovisuales',
                'horasDesarrolloCompetencia' => 40.00,
                'requisitosAcademicosInstructor' => 'Título profesional en áreas relacionadas con la comunicación, el diseño o la producción audiovisual.',
                'experienciaLaboralInstructor' => 'Experiencia profesional mínima de 2 años en producción audiovisual, gestión de contenidos multimedia o áreas relacionadas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'codigoDisenoCompetenciaReporte' => '134507-2-2',
                'codigoCompetenciaReporte' => '134507-2-2-3',
                'codigoCompetenciaPDF' => '134507-2-2-3',
                'nombreCompetencia' => 'Producir contenidos audiovisuales para diferentes plataformas y formatos',
                'normaUnidadCompetencia' => 'Producir contenidos audiovisuales para diferentes plataformas y formatos',
                'horasDesarrolloCompetencia' => 40.00,
                'requisitosAcademicosInstructor' => 'Título profesional en áreas relacionadas con la comunicación, el diseño o la producción audiovisual.',
                'experienciaLaboralInstructor' => 'Experiencia profesional mínima de 2 años en producción audiovisual, gestión de contenidos multimedia o áreas relacionadas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'codigoDisenoCompetenciaReporte' => '631101-1-2',
                'codigoCompetenciaReporte' => '631101-1-2-1',
                'codigoCompetenciaPDF' => '631101-1-2-1',
                'nombreCompetencia' => 'Gestionar la producción de contenidos audiovisuales para diferentes plataformas y formatos',
                'normaUnidadCompetencia' => 'Gestionar la producción de contenidos audiovisuales para diferentes plataformas y formatos',
                'horasDesarrolloCompetencia' => 40.00,
                'requisitosAcademicosInstructor' => 'Título profesional en áreas relacionadas con la comunicación, el diseño o la producción audiovisual.',
                'experienciaLaboralInstructor' => 'Experiencia profesional mínima de 2 años en producción audiovisual, gestión de contenidos multimedia o áreas relacionadas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'codigoDisenoCompetenciaReporte' => '631101-1-2',
                'codigoCompetenciaReporte' => '631101-1-2-2',
                'codigoCompetenciaPDF' => '631101-1-2-2',
                'nombreCompetencia' => 'Desarrollar guiones para producciones audiovisuales',
                'normaUnidadCompetencia' => 'Desarrollar guiones para producciones audiovisuales',
                'horasDesarrolloCompetencia' => 40.00,
                'requisitosAcademicosInstructor' => 'Título profesional en áreas relacionadas con la comunicación, el diseño o la producción audiovisual.',
                'experienciaLaboralInstructor' => 'Experiencia profesional mínima de 2 años en producción audiovisual, gestión de contenidos multimedia o áreas relacionadas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'codigoDisenoCompetenciaReporte' => '631101-1-2',
                'codigoCompetenciaReporte' => '631101-1-2-3',
                'codigoCompetenciaPDF' => '631101-1-2-3',
                'nombreCompetencia' => 'Producir contenidos audiovisuales para diferentes plataformas y formatos',
                'normaUnidadCompetencia' => 'Producir contenidos audiovisuales para diferentes plataformas y formatos',
                'horasDesarrolloCompetencia' => 40.00,
                'requisitosAcademicosInstructor' => 'Título profesional en áreas relacionadas con la comunicación, el diseño o la producción audiovisual.',
                'experienciaLaboralInstructor' => 'Experiencia profesional mínima de 2 años en producción audiovisual, gestión de contenidos multimedia o áreas relacionadas.',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('competencias')->insert($competencias);
    }
}
