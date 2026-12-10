<?php
namespace App\Services;
class CalculoFoda {
 public static function calcular(iterable $factores):array {$out=['MEFI'=>['peso'=>0,'total'=>0],'MEFE'=>['peso'=>0,'total'=>0]];foreach($factores as $f){$k=in_array($f->tipo,['F','D'],true)?'MEFI':'MEFE';$p=(int)round((float)$f->peso*100);$out[$k]['peso']+=$p;$out[$k]['total']+=$p*(int)$f->calificacion;}foreach($out as &$v){$v['peso_valido']=abs($v['peso']-100)<=1;$v['peso']/=100;$v['total']/=100;$v['interpretacion']=$v['total']>2.5?'Superior al punto medio':($v['total']<2.5?'Inferior al punto medio':'Punto medio');}return $out;}
 public static function tiposValidos(string $cuadrante,array $tipos):bool{$esperados=str_split($cuadrante);$tipos=array_values(array_unique($tipos));sort($esperados);sort($tipos);return in_array($cuadrante,['FO','DO','FA','DA'],true)&&$esperados===$tipos;}
}
