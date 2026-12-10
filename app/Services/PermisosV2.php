<?php
namespace App\Services;
class PermisosV2 {
 public static function todos():array{$p=['dashboard.ver','auditoria.ver','reportes.ver','reportes.exportar','objetivos.ver','objetivos.editar','pai.ver','pai.editar','foda.ver','foda.editar','poa.ver','poa.editar','poa.aprobar','poa.transversal','notificaciones.ver','notificaciones.historial'];foreach(['usuarios','roles','entidades','planes','indicadores','seguimientos','proyectos','obras'] as $m)foreach(['ver','crear','editar','eliminar'] as $a)$p[]="$m.$a";return $p;}
 public static function perfiles():array{
  $consulta=['dashboard.ver','objetivos.ver','proyectos.ver','foda.ver','pai.ver','obras.ver','poa.ver','notificaciones.ver'];
  $editor=array_merge($consulta,['objetivos.editar','proyectos.crear','proyectos.editar','foda.editar','pai.editar','obras.crear','obras.editar','poa.editar']);
  return ['Super Administrador'=>self::todos(),'Administrador del Sistema'=>array_values(array_diff(self::todos(),['roles.crear','roles.editar','roles.eliminar','foda.editar','poa.editar','poa.aprobar','poa.transversal'])),'Responsable de Planificación Institucional'=>array_merge($consulta,['objetivos.editar','proyectos.crear','proyectos.editar','pai.editar','poa.transversal','notificaciones.historial']),'Técnico de Planificación'=>$editor,'Usuario Externo'=>$editor,'Autoridad Validante'=>array_merge($consulta,['poa.aprobar']),'Revisor Institucional'=>$consulta,'Responsable de Evaluación'=>$consulta,'Responsable de Seguimiento'=>$consulta,'Auditor'=>array_merge($consulta,['auditoria.ver','notificaciones.historial']),'Soporte Técnico'=>['dashboard.ver','notificaciones.historial']];
 }
}
