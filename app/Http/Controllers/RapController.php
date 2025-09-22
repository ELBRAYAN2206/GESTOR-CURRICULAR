<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Rap;
class RapController extends Controller {
    public function index() {
        $raps = Rap::all();
        return view('raps.index', compact('raps'));
    }
}
