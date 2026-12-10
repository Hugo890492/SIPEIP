<?php
namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/** Receives the same authorized query as the listing; never queries unrestricted records on its own. */
final class ExportacionInstitucional
{
    private const TITULOS = [
        'planes'=>'Planes institucionales', 'proyectos'=>'Proyectos de inversión',
        'obras'=>'Obras de infraestructura', 'indicadores'=>'Metas e indicadores',
        'seguimientos'=>'Seguimiento institucional', 'auditorias'=>'Auditoría',
    ];
    private const RELACIONES = [
        'planes'=>['entidad','objetivosPnd','objetivosOds'],
        'proyectos'=>['entidad','plan.objetivosPnd','plan.objetivosOds','objetivos'],
        'obras'=>['proyecto.entidad','proyecto.plan'],
        'indicadores'=>['planes.entidad','objetivosPnd','objetivosOds'],
        'seguimientos'=>['plan.entidad'], 'auditorias'=>['usuario'],
    ];
    private static function formato(Request $r): string
    {
        return $r->validate(['formato'=>'required|in:pdf,xlsx,imprimir'])['formato'];
    }
    public static function consulta(Request $r,string $tipo,Builder $query,bool $reporte=false)
    {
        $formato=self::formato($r);
        $limite=$formato==='xlsx'?10000:2000;
        $query->with(self::RELACIONES[$tipo]);
        // A filtered indicator may belong to several plans. Do not show unrelated plans in an entity report.
        if($tipo==='indicadores' && $r->filled('entidad_publica_id')) {
            $query->with(['planes'=>fn($q)=>$q->where('entidad_publica_id',$r->query('entidad_publica_id'))->with('entidad')]);
        }
        $items=$query->limit($limite+1)->get();
        abort_if($items->count()>$limite,422,"La exportación supera {$limite} registros. Aplica más filtros y vuelve a intentar.");
        $filas=$items->map(fn($m)=>self::resumen($tipo,$m))->values()->all();
        $encabezados=self::encabezados($tipo);
        $filtros=[];
        foreach (['buscar'=>'Búsqueda','estado'=>'Estado','periodo'=>'Período','entidad_publica_id'=>'ID entidad','plan_institucional_id'=>'ID plan','proyecto_id'=>'ID proyecto','objetivo_pnd'=>'ID PND','objetivo_ods'=>'ID ODS','modulo'=>'Módulo'] as $key=>$label) {
            $v=$r->query($key); if(is_scalar($v) && (string)$v!=='') $filtros[]=$label.': '.mb_substr((string)$v,0,250);
        }
        return self::generar($r,$tipo,$formato,($reporte?'Reporte de ':'Listado de ').self::TITULOS[$tipo],$encabezados,$filas,false,$filtros);
    }
    public static function ficha(Request $r,string $tipo,$m)
    {
        $formato=self::formato($r);
        $m->loadMissing(self::RELACIONES[$tipo]);
        $datos=array_combine(self::encabezados($tipo),self::resumen($tipo,$m));
        $datos+=match($tipo) {
            'planes'=>['ID'=>$m->id,'Descripción'=>$m->descripcion,'Política pública'=>$m->politica_publica,'Meta nacional'=>$m->meta_nacional,'Unidad administrativa'=>$m->unidad_administrativa,'Cargo responsable'=>$m->cargo_responsable,'Observaciones'=>$m->observaciones,'Documento adjunto (nombre)'=>$m->archivo_nombre,'Indicadores asociados'=>$m->indicadores->count(),'Seguimientos asociados'=>$m->seguimientos->count()],
            'proyectos'=>['ID'=>$m->id,'Descripción'=>$m->descripcion,'Beneficiarios'=>$m->beneficiarios,'Actividades'=>$m->actividades,'PND del plan'=>self::codigos($m->plan?->objetivosPnd),'ODS del plan'=>self::codigos($m->plan?->objetivosOds)],
            'obras'=>['ID'=>$m->id,'Descripción'=>$m->descripcion,'Observaciones'=>$m->observaciones],
            default=>[],
        };
        $filas=[]; foreach($datos as $k=>$v) $filas[]=[$k,$v];
        return self::generar($r,$tipo,$formato,'Ficha individual · '.self::TITULOS[$tipo],['Campo','Valor'],$filas,true,[],$m->id);
    }
    private static function codigos($c): string {return $c?->pluck('codigo')->filter()->unique()->join(', ')??'';}
    private static function fecha($v): string {return $v?->format('Y-m-d')??'';}
    private static function numero($v): ?float {return $v===null?null:(float)$v;}
    private static function encabezados(string $tipo): array
    {
        return match($tipo){
            'planes'=>['Entidad','Plan institucional','Período','Estado','Responsable','PND','ODS'],
            'proyectos'=>['Código','Proyecto','Entidad','Plan institucional','OEI','Presupuesto USD','Inicio','Fin','Estado','Responsable'],
            'obras'=>['Código','Obra','Proyecto','Entidad','Plan institucional','Ubicación','Presupuesto USD','Ejecutado USD','Avance físico (%)','Avance financiero (%)','Inicio','Fin','Estado'],
            'indicadores'=>['Código','Indicador','Planes','Entidades','Unidad','Línea base','Meta','Valor actual','Cumplimiento (%)','Estado de cumplimiento','PND','ODS'],
            'seguimientos'=>['Fecha','Entidad','Plan','Período','Avance físico (%)','Avance financiero (%)','Riesgo','Estado','Responsable','Acción correctiva'],
            'auditorias'=>['Fecha y hora','Usuario','Módulo','Acción','Descripción','IP'],
        };
    }
    private static function resumen(string $tipo,$m): array
    {
        return match($tipo){
            'planes'=>[$m->entidad?->nombre,$m->nombre,$m->periodo,$m->estado,$m->responsable,self::codigos($m->objetivosPnd),self::codigos($m->objetivosOds)],
            'proyectos'=>[$m->codigo,$m->nombre,$m->entidad?->nombre,$m->plan?->nombre,self::codigos($m->objetivos),self::numero($m->presupuesto),self::fecha($m->fecha_inicio),self::fecha($m->fecha_fin),$m->estado,$m->responsable],
            'obras'=>[$m->codigo,$m->nombre,$m->proyecto?->codigo.' · '.$m->proyecto?->nombre,$m->proyecto?->entidad?->nombre,$m->proyecto?->plan?->nombre,$m->ubicacion,self::numero($m->presupuesto),self::numero($m->monto_ejecutado),self::numero($m->porcentaje_avance),(float)$m->presupuesto>0?round(100*(float)$m->monto_ejecutado/(float)$m->presupuesto,2):null,self::fecha($m->fecha_inicio),self::fecha($m->fecha_fin),$m->estado],
            'indicadores'=>[$m->codigo,$m->nombre,$m->planes->pluck('nombre')->unique()->join(' | '),$m->planes->pluck('entidad.nombre')->filter()->unique()->join(' | '),$m->unidad_medida,self::numero($m->linea_base),self::numero($m->meta),self::numero($m->valor_actual),$m->porcentajeCumplimiento(),$m->estadoCumplimiento(),self::codigos($m->objetivosPnd),self::codigos($m->objetivosOds)],
            'seguimientos'=>[self::fecha($m->fecha_reporte),$m->plan?->entidad?->nombre,$m->plan?->nombre,$m->periodo_evaluado,self::numero($m->avance_fisico),self::numero($m->avance_financiero),$m->riesgo,$m->estado,$m->responsable,$m->accion_correctiva],
            'auditorias'=>[$m->created_at?->format('Y-m-d H:i:s'),$m->usuario?->name??$m->usuario?->nombre??'Sistema',$m->modulo,$m->accion,$m->descripcion,$m->ip],
        };
    }
    private static function generar(Request $r,string $tipo,string $formato,string $titulo,array $encabezados,array $filas,bool $ficha,array $filtros,?int $id=null)
    {
        $fecha=now()->format('d/m/Y H:i');
        $archivo='sipeip_'.$tipo.($id!==null?'_'.$id:'').'_'.now()->format('Ymd_His');
        if($formato!=='xlsx') {
            // Keep wide tables legible: use A3 for lists with 10+ columns.
            $papel=$ficha?'a4':(count($encabezados)>=10?'a3':'a4');
            $pdf=Pdf::loadView('exportaciones.documento',compact('titulo','encabezados','filas','ficha','fecha','filtros'))
                ->setPaper($papel,$ficha?'portrait':'landscape');
            return $formato==='imprimir'?$pdf->stream($archivo.'.pdf'):$pdf->download($archivo.'.pdf');
        }
        $libro=new Spreadsheet();
        $hoja=$libro->getActiveSheet(); $hoja->setTitle('SIPeIP');
        $ultima=Coordinate::stringFromColumnIndex(count($encabezados));
        foreach ([1=>'SIPeIP_v2 | '.$titulo,2=>'Generado: '.$fecha.($ficha?'':' | Registros: '.count($filas)),3=>$filtros?implode(' | ',$filtros):'Sin filtros adicionales'] as $i=>$texto){
            $hoja->mergeCells("A{$i}:{$ultima}{$i}");
            $hoja->setCellValueExplicit('A'.$i,$texto,DataType::TYPE_STRING);
        }
        $hoja->getStyle('A1:'.$ultima.'1')->applyFromArray(['font'=>['bold'=>true,'size'=>16,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'243B53']]]);
        $hoja->getRowDimension(1)->setRowHeight(27);
        $hoja->getStyle('A3:'.$ultima.'3')->getAlignment()->setWrapText(true);
        $hoja->getRowDimension(3)->setRowHeight(35);
        foreach ($encabezados as $i=>$h){
            $c=Coordinate::stringFromColumnIndex($i+1); $hoja->setCellValueExplicit($c.'5',$h,DataType::TYPE_STRING);
            $hoja->getColumnDimension($c)->setWidth($ficha?($i===0?32:85):(preg_match('/Nombre|Entidad|Plan|Proyecto|Obra|Indicador|Descripción|correctiva|Responsable|Ubicación/i',$h)?35:20));
        }
        $hoja->getStyle('A5:'.$ultima.'5')->applyFromArray(['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'3D566D']],'alignment'=>['wrapText'=>true]]);
        $hoja->getRowDimension(5)->setRowHeight(32);
        foreach($filas as $i=>$fila){
            $row=$i+6; $lineas=1;
            foreach($fila as $j=>$v){
                $c=Coordinate::stringFromColumnIndex($j+1).$row;
                // Explicit string binding prevents formula injection from user-supplied fields.
                if(is_int($v)||is_float($v)){
                    $hoja->setCellValueExplicit($c,$v,DataType::TYPE_NUMERIC);
                    $hoja->getStyle($c)->getNumberFormat()->setFormatCode('#,##0.00');
                } else {
                    $texto=(string)($v??'');
                    $hoja->setCellValueExplicit($c,$texto,DataType::TYPE_STRING);
                    $ancho=$hoja->getColumnDimension(Coordinate::stringFromColumnIndex($j+1))->getWidth();
                    $n=0; foreach(explode("\n",$texto) as $linea) $n+=max(1,(int)ceil(mb_strlen($linea)/max(1,$ancho-3)));
                    $lineas=max($lineas,$n);
                }
            }
            $hoja->getRowDimension($row)->setRowHeight(min(409,max(22,15*$lineas+6)));
            if($i%2===1) $hoja->getStyle('A'.$row.':'.$ultima.$row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EDF3F8');
        }
        $fin=max(5,5+count($filas));
        $hoja->getStyle('A5:'.$ultima.$fin)->getAlignment()->setWrapText(true)->setVertical('top');
        $hoja->freezePane('A6');
        if(!$ficha && $filas) $hoja->setAutoFilter('A5:'.$ultima.$fin);
        $setup=$hoja->getPageSetup();
        $setup->setOrientation($ficha?PageSetup::ORIENTATION_PORTRAIT:PageSetup::ORIENTATION_LANDSCAPE)->setPaperSize(count($encabezados)>=10?PageSetup::PAPERSIZE_A3:PageSetup::PAPERSIZE_A4)->setFitToWidth(1)->setFitToHeight(0)->setFitToPage(true)->setRowsToRepeatAtTopByStartAndEnd(5,5)->setPrintArea('A1:'.$ultima.$fin);
        $hoja->getHeaderFooter()->setOddFooter('&LSIPeIP_v2&R&P / &N');
        $tmp=tempnam(sys_get_temp_dir(),'sipeip_');
        if($tmp===false) throw new \RuntimeException('No se pudo crear el archivo temporal.');
        try {(new Xlsx($libro))->save($tmp);} catch(\Throwable $e){@unlink($tmp);throw $e;} finally{$libro->disconnectWorksheets();}
        return response()->download($tmp,$archivo.'.xlsx',['Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend(true);
    }
}
