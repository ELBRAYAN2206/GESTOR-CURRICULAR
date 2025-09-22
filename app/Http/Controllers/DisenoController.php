<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Diseno;
class DisenoController extends Controller {
    public function index() {
        $disenos = Diseno::all();
        return view('disenos.index', compact('disenos'));
    }
}
