<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class NotificacionPoa extends Model {
 protected $table='poa_notificaciones'; protected $guarded=['id'];
 protected $casts=['bandeja'=>'boolean','correo'=>'boolean','leida_en'=>'datetime','correo_en'=>'datetime']; public function evento(){return $this->belongsTo(EventoPoa::class,'evento_id');} public function usuario(){return $this->belongsTo(User::class,'usuario_id');}
}
