<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FactorFoda extends Model {
 protected $table='factores_foda'; protected $guarded=['id'];
 public function getAmbitoAttribute(){return in_array($this->tipo,['F','D'],true)?'Interno':'Externo';} public function getPonderadoAttribute(){return round((float)$this->peso*$this->calificacion,2);} public function estrategias(){return $this->belongsToMany(EstrategiaFoda::class,'estrategia_factor','factor_id','estrategia_id');}
}
