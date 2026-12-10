<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Str;
class AccesoV2 {
 public static function rol(User $u): string {return Str::lower(Str::ascii($u->rol?->nombre ?? ''));}
 public static function activo(User $u): bool{return $u->estaActivo() && !$u->estaBloqueado() && (bool)$u->rol?->estado;}
 public static function global(User $u): bool{return in_array(self::rol($u),['super administrador','administrador del sistema'],true);}
 public static function permiso(User $u,string $p):void{abort_unless(self::activo($u)&&$u->tienePermiso($p),403,'No dispone de autorización para esta operación.');}
 public static function entidad(User $u,int $id):void{abort_unless(self::global($u)||($u->entidad_publica_id && (int)$u->entidad_publica_id===$id),403,'Entidad no autorizada.');}
 public static function fodaEditor(User $u,int $id):bool{return self::activo($u)&&in_array(self::rol($u),['tecnico de planificacion','usuario externo','usuario externo autorizado'],true)&&(int)$u->entidad_publica_id===$id&&$u->tienePermiso('foda.editar');}
 public static function planificador(User $u):bool{return self::activo($u)&&$u->tienePermiso('poa.editar')&&in_array(self::rol($u),['tecnico de planificacion','usuario externo','usuario externo autorizado','planificador'],true);}
 public static function aprobador(User $u):bool{return self::activo($u)&&$u->tienePermiso('poa.aprobar')&&in_array(self::rol($u),['autoridad validante','aprobador de ua'],true);}
 public static function transversal(User $u):bool{return self::activo($u)&&$u->tienePermiso('poa.transversal')&&in_array(self::rol($u),['responsable de planificacion institucional','planificacion institucional'],true);}
 public static function mismaUa(User $u,$a):bool{return $u->entidad_publica_id && (int)$u->entidad_publica_id===(int)$a->entidad_publica_id && trim((string)$u->unidad_administrativa)!=='' && trim((string)$u->unidad_administrativa)===$a->unidad_administrativa;}
 public static function puedeVerPoa(User $u,$a):bool{return self::activo($u)&&$u->tienePermiso('poa.ver')&&(self::global($u)||self::transversal($u)||self::mismaUa($u,$a));}
 public static function alcance($q,User $u,string $col='entidad_publica_id'){return self::global($u)?$q:$q->where($col,$u->entidad_publica_id??-1);}
}
