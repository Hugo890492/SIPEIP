<?php
require __DIR__.'/../vendor/autoload.php';
use App\Services\CalculoFoda as C;
$datos=[['F',.20,4],['F',.15,4],['F',.15,4],['D',.20,1],['D',.15,2],['D',.15,1],['O',.20,3],['O',.10,2],['O',.10,3],['A',.15,2],['A',.15,1],['A',.20,2],['A',.10,2]];
$factores=array_map(fn($v)=>(object)['tipo'=>$v[0],'peso'=>$v[1],'calificacion'=>$v[2]],$datos);
$r=C::calcular($factores);
$checks=['MEFI = 2.65'=>abs($r['MEFI']['total']-2.65)<0.000001,'MEFE = 2.15'=>abs($r['MEFE']['total']-2.15)<0.000001,'pesos correctos'=>$r['MEFI']['peso_valido']&&$r['MEFE']['peso_valido'],'FO correcto'=>C::tiposValidos('FO',['F','F','O']),'DO correcto'=>C::tiposValidos('DO',['D','O']),'FA correcto'=>C::tiposValidos('FA',['F','A']),'DA correcto'=>C::tiposValidos('DA',['D','A']),'rechazar FO con D'=>!C::tiposValidos('FO',['F','O','D']),'rechazar DA sin A'=>!C::tiposValidos('DA',['D']),'tolerancia 0.99'=>C::calcular([(object)['tipo'=>'F','peso'=>.99,'calificacion'=>4]])['MEFI']['peso_valido'],'rechazar peso 0.98'=>!C::calcular([(object)['tipo'=>'F','peso'=>.98,'calificacion'=>4]])['MEFI']['peso_valido']];
foreach($checks as $name=>$ok)echo ($ok?'OK':'ERROR')." | $name\n";
exit(in_array(false,$checks,true)?1:0);
