<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('raps', function (Blueprint $table) {
            $table->string('codigoDisenoCompetenciaReporteRap');
            $table->string('codigoRapReporte');
            $table->text('nombreRap')->nullable();
            $table->decimal('horasDesarrolloRap', 10, 2)->nullable();
            $table->primary(['codigoDisenoCompetenciaReporteRap', 'codigoRapReporte']);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('raps');
    }
};