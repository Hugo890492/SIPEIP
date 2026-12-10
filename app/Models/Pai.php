<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pai extends Model {
 protected $table='pai'; protected $guarded=['id'];
 public function entidad(){return $this->belongsTo(EntidadPublica::class,'entidad_publica_id');} public function proyectos(){return $this->belongsToMany(Proyecto::class,'pai_proyecto')->withPivot('monto');}
}
