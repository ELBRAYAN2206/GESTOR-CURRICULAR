<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Rap extends Model {
    protected $table = 'raps';
    protected $guarded = [];
    public $incrementing = false;
    protected $primaryKey = null;
}
