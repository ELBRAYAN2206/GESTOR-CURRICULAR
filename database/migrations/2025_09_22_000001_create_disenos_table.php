<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('disenos', function (Blueprint $table) {
            $table->string('codigoDiseno')->primary();
            $table->string('codigoPrograma');
            $table->string('versionPrograma');
            $table->string('nombrePrograma');
            $table->string('lineaTecnologica')->nullable();
            $table->string('redTecnologica')->nullable();
            $table->string('redConocimiento')->nullable();
            $table->decimal('horasDesarrolloLectiva', 10, 2)->nullable();
            $table->decimal('horasDesarrolloProductiva', 10, 2)->nullable();
            $table->decimal('mesesDesarrolloLectiva', 10, 2)->nullable();
            $table->decimal('mesesDesarrolloProductiva', 10, 2)->nullable();
            $table->decimal('horasDesarrolloDiseno', 10, 2)->nullable();
            $table->decimal('mesesDesarrolloDiseno', 10, 2)->nullable();
            $table->string('nivelAcademicoIngreso')->nullable();
            $table->integer('gradoNivelAcademico')->nullable();
            $table->enum('formacionTrabajoDesarrolloHumano', ['Si', 'No'])->nullable();
            $table->integer('edadMinima')->nullable();
            $table->text('requisitosAdicionales')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('disenos');
    }
};