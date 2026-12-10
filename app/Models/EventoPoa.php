<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventoPoa extends Model {
 protected $table='poa_eventos'; protected $guarded=['id'];
 protected $casts=['destinatarios'=>'array','ocurrido_en'=>'datetime','procesado_en'=>'datetime']; public function actividad(){return $this->belongsTo(ActividadPoa::class,'actividad_id');}
}
