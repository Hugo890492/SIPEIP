<?php
namespace App\Http\Middleware;
use App\Services\AccesoV2 as A;
use Closure;
use Illuminate\Http\Request;
class AutorizarRutaV2 {
 public function handle(Request $r,Closure $next){$u=$r->user();$name=$r->route()?->getName()??'';if(!$u||$name==='logout')return $next($r);abort_unless(A::activo($u),403,'Cuenta o rol no activo.');if($name==='dashboard'){A::permiso($u,'dashboard.ver');return $next($r);}[$mod,$accion]=array_pad(explode('.',$name,2),2,'');
  // Los módulos nuevos aplican su propia autorización por entidad/UA y operación.
  if(in_array($mod,['proyectos','obras','objetivos','pai','foda','poa','notificaciones'],true))return $next($r);
  if(in_array($mod,['usuarios','roles','entidades','planes','indicadores','seguimientos','auditoria','reportes'],true)){
   $op=match($accion){'index','show','pdf'=>'ver','create','store'=>'crear','edit','update','activar','desactivar','bloquear','desbloquear','restablecer-password'=>'editar','destroy'=>'eliminar',default=>$mod==='reportes'?'exportar':null};abort_unless($op,403);A::permiso($u,"$mod.$op");
   // El legado no tenía aislamiento por entidad: no se expone a perfiles de una UA.
   abort_unless(A::global($u)||($mod==='auditoria'&&A::rol($u)==='auditor'),403,'Módulo histórico reservado a administración; use los módulos v2 para datos de su entidad.');
   if(in_array($mod,['usuarios','roles'],true)&&$op!=='ver')abort_unless(A::rol($u)==='super administrador',403,'La administración de cuentas y roles requiere Super Administrador.');
  }return $next($r);
 }
}
