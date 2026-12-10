<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EstrategiaFoda extends Model {
 protected $table='estrategias_foda'; protected $guarded=['id'];
 public function factores(){return $this->belongsToMany(FactorFoda::class,'estrategia_factor','estrategia_id','factor_id');} public function objetivos(){return $this->belongsToMany(ObjetivoEstrategico::class,'estrategia_oei','estrategia_id','oei_id');}
}
