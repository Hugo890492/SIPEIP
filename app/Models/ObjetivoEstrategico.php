<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ObjetivoEstrategico extends Model {
 protected $table='objetivos_estrategicos'; protected $guarded=['id'];
 protected $casts=['activo'=>'boolean']; public function plan(){return $this->belongsTo(PlanInstitucional::class,'plan_institucional_id');} public function pnd(){return $this->belongsToMany(ObjetivoPnd::class,'oei_pnd','oei_id','objetivo_id');} public function ods(){return $this->belongsToMany(ObjetivoOds::class,'oei_ods','oei_id','objetivo_id');}
}
