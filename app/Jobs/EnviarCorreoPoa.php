<?php
namespace App\Jobs;
use App\Models\NotificacionPoa;
use App\Services\{NotificacionesPoa as N,AccesoV2 as A};
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\{Cache,Mail,DB};
class EnviarCorreoPoa implements ShouldQueue, ShouldBeUnique {
 use Queueable;
 public int $uniqueFor=90;
 public function uniqueId():string{return (string)$this->notificacionId;}
 public int $tries=4; // envío inicial + tres reintentos
 public int $timeout=25;
 public array $backoff=[5,10,15];
 public function __construct(public int $notificacionId){}
 public function handle():void {
  $lock=Cache::lock('correo-poa-'.$this->notificacionId,60);if(!$lock->get())return;
  try{$n=NotificacionPoa::with('evento.actividad','usuario')->find($this->notificacionId);if(!$n||!$n->correo||$n->estado_correo!=='Pendiente')return;
  if(!A::puedeVerPoa($n->usuario,$n->evento->actividad)||!in_array($n->usuario_id,N::destinatarios($n->evento->actividad,$n->evento->tipo),true)){$n->update(['estado_correo'=>'Cancelado']);N::auditar($n,'Correo','Cancelado por autorización');return;}
  if($n->intentos>=4){$n->update(['estado_correo'=>'Fallido','bandeja'=>true]);return;}$n->increment('intentos');
  try {Mail::raw($n->mensaje."\nFicha: ".route('poa.show',$n->evento->actividad_id),fn($m)=>$m->to($n->usuario->email)->subject('SIPeIP_v2 | Notificación POA'));$resultado=config('mail.default')==='log'?'Simulado':'Enviado';$n->update(['estado_correo'=>$resultado,'correo_en'=>now(),'error'=>null]);N::auditar($n,'Correo',$resultado);}
  catch(\Throwable $ex){$final=$n->intentos>=4;DB::transaction(function()use($n,$final){$n->update(['estado_correo'=>$final?'Fallido':'Pendiente','error'=>'Error de transporte de correo','bandeja'=>$final?true:$n->bandeja]);N::auditar($n,'Correo',$final?'Fallido; incidencia registrada':'Reintento pendiente');});if(!$final)throw new \RuntimeException('Fallo temporal de transporte SMTP.');}
  }finally{$lock->release();}
 }
}
