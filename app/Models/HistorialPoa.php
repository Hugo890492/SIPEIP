<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HistorialPoa extends Model {
 protected $table='poa_historial'; protected $guarded=['id'];
 public function usuario(){return $this->belongsTo(User::class,'usuario_id');}
}
