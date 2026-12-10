<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AnalisisFoda extends Model {
 protected $table='analisis_foda'; protected $guarded=['id'];
 public function proyecto(){return $this->belongsTo(Proyecto::class);} public function responsable(){return $this->belongsTo(User::class,'responsable_id');} public function factores(){return $this->hasMany(FactorFoda::class,'foda_id');} public function estrategias(){return $this->hasMany(EstrategiaFoda::class,'foda_id');}
}
