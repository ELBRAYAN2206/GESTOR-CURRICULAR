<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Diseno extends Model {
    protected $table = 'disenos';
    protected $primaryKey = 'codigoDiseno';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
}
