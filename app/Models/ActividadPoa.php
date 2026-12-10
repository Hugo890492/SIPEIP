<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActividadPoa extends Model {
 protected $table='actividades_poa'; protected $guarded=['id'];
 protected $casts=['fecha_inicio'=>'date','fecha_fin'=>'date','revision_desde'=>'datetime']; public function responsable(){return $this->belongsTo(User::class,'responsable_id');} public function plan(){return $this->belongsTo(PlanInstitucional::class,'plan_institucional_id');} public function proyecto(){return $this->belongsTo(Proyecto::class);} public function historial(){return $this->hasMany(HistorialPoa::class,'actividad_id');}
}
