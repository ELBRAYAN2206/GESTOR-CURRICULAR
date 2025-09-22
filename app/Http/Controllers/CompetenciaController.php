<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Competencia;
class CompetenciaController extends Controller {
    public function index() {
        $competencias = Competencia::all();
        return view('competencias.index', compact('competencias'));
    }
}
