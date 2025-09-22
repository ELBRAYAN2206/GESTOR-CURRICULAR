<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('competencias', function (Blueprint $table) {
            $table->string('codigoDisenoCompetenciaReporte');
            $table->string('codigoCompetenciaReporte');
            $table->string('codigoCompetenciaPDF')->nullable();
            $table->string('nombreCompetencia');
            $table->text('normaUnidadCompetencia')->nullable();
            $table->decimal('horasDesarrolloCompetencia', 10, 2)->nullable();
            $table->text('requisitosAcademicosInstructor')->nullable();
            $table->text('experienciaLaboralInstructor')->nullable();
            $table->primary(['codigoDisenoCompetenciaReporte', 'codigoCompetenciaReporte']);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('competencias');
    }
};