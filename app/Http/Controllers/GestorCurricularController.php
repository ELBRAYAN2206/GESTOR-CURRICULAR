<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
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
}
