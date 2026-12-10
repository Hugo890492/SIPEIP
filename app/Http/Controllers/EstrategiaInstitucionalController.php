<?php
namespace App\Http\Controllers;
use App\Models\{ObjetivoEstrategico,ObjetivoPnd,ObjetivoOds,PlanInstitucional,Proyecto,Pai,EntidadPublica};
use App\Services\{AccesoV2 as A,AuditoriaService as Audit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class EstrategiaInstitucionalController extends Controller {
 public function index(Request $r){
    A::permiso($r->user(),'objetivos.ver');
    $planes=A::alcance(PlanInstitucional::with('entidad'),$r->user())->orderBy('nombre')->get();
    $objetivos=ObjetivoEstrategico::with('plan.entidad','pnd','ods')->whereHas('plan',fn($q)=>A::alcance($q,$r->user()))
        ->when($r->filled('plan_institucional_id'),fn($q)=>$q->where('plan_institucional_id',$r->plan_institucional_id))
        ->when($r->filled('activo'),fn($q)=>$q->where('activo',$r->activo))
        ->when($r->filled('objetivo_pnd'),fn($q)=>$q->whereHas('pnd',fn($p)=>$p->whereKey($r->objetivo_pnd)))
        ->when($r->filled('objetivo_ods'),fn($q)=>$q->whereHas('ods',fn($p)=>$p->whereKey($r->objetivo_ods)))
        ->orderBy('codigo')->get();
    return view('v2.objetivos',compact('objetivos','planes')+['pnd'=>ObjetivoPnd::where('estado',true)->orderBy('codigo')->get(),'ods'=>ObjetivoOds::where('estado',true)->orderBy('codigo')->get()]);
 }
 public function guardar(Request $r,?ObjetivoEstrategico $objetivo=null){A::permiso($r->user(),'objetivos.editar');$v=$r->validate(['plan_institucional_id'=>'required|exists:planes_institucionales,id','codigo'=>['required','string','max:50',Rule::unique('objetivos_estrategicos','codigo')->where('plan_institucional_id',$r->plan_institucional_id)->ignore($objetivo?->id)],'nombre'=>'required|string|max:255','activo'=>'required|boolean','pnd'=>'required|array|min:1','pnd.*'=>['distinct',Rule::exists('objetivos_pnd','id')->where('estado',1)],'ods'=>'required|array|min:1','ods.*'=>['distinct',Rule::exists('objetivos_ods','id')->where('estado',1)]]);$plan=PlanInstitucional::findOrFail($v['plan_institucional_id']);A::entidad($r->user(),$plan->entidad_publica_id);if($objetivo?->exists){A::entidad($r->user(),$objetivo->plan->entidad_publica_id);abort_if($objetivo->plan_institucional_id!=$plan->id,422,'El plan del OEI es inmutable.');}
 DB::transaction(function()use($objetivo,$v){$o=$objetivo?->exists?ObjetivoEstrategico::lockForUpdate()->findOrFail($objetivo->id):new ObjetivoEstrategico;abort_if(!$v['activo']&&$o->exists&&DB::table('estrategia_oei')->where('oei_id',$o->id)->exists(),422,'Retire primero las asociaciones del OEI en estrategias FODA.');$o->fill(collect($v)->except(['pnd','ods'])->all())->save();$o->pnd()->sync($v['pnd']);$o->ods()->sync($v['ods']);Audit::registrar('GUARDAR','Objetivos','OEI '.$o->codigo);});return back()->with('success','OEI guardado.');}
 public function vincular(Request $r,Proyecto $proyecto){A::permiso($r->user(),'proyectos.editar');A::entidad($r->user(),$proyecto->entidad_publica_id);$v=$r->validate(['oei'=>'required|array|min:1','oei.*'=>'integer|distinct']);DB::transaction(function()use($proyecto,$v){$p=Proyecto::lockForUpdate()->findOrFail($proyecto->id);$ids=ObjetivoEstrategico::where('plan_institucional_id',$p->plan_institucional_id)->where('activo',true)->whereIn('id',$v['oei'])->lockForUpdate()->pluck('id')->all();abort_if(count($ids)!==count($v['oei']),422,'Solo se admiten OEI activos del plan del proyecto.');$usados=DB::table('estrategia_oei')->join('estrategias_foda','estrategias_foda.id','=','estrategia_oei.estrategia_id')->join('analisis_foda','analisis_foda.id','=','estrategias_foda.foda_id')->where('analisis_foda.proyecto_id',$p->id)->pluck('oei_id')->all();abort_if(array_diff($usados,$ids),422,'No puede retirar un OEI utilizado por una estrategia.');$p->objetivos()->sync($ids);Audit::registrar('VINCULAR','Proyectos','OEI de '.$p->codigo);});return back()->with('success','Objetivos vinculados.');}
 public function pai(Request $r){
    A::permiso($r->user(),'pai.ver');
    $base=A::alcance(Pai::query(),$r->user());
    $anios=(clone $base)->reorder()->distinct()->orderByDesc('anio')->pluck('anio')->mapWithKeys(fn($a)=>[$a=>$a]);
    $planes=$base->with('entidad','proyectos')->when($r->filled('entidad_publica_id'),fn($q)=>$q->where('entidad_publica_id',$r->entidad_publica_id))->when($r->filled('anio'),fn($q)=>$q->where('anio',$r->anio))->orderByDesc('anio')->orderBy('nombre')->get();
    $entidades=A::alcance(EntidadPublica::query(),$r->user(),'id')->orderBy('nombre')->get();
    $proyectos=A::alcance(Proyecto::query(),$r->user())->orderBy('nombre')->get();
    return view('v2.pai',compact('planes','entidades','proyectos','anios'));
 }
 public function crearPai(Request $r){A::permiso($r->user(),'pai.editar');$v=$r->validate(['entidad_publica_id'=>'required|exists:entidades_publicas,id','anio'=>['required','integer','between:2020,2100',Rule::unique('pai','anio')->where('entidad_publica_id',$r->entidad_publica_id)],'nombre'=>'required|string|max:255']);A::entidad($r->user(),$v['entidad_publica_id']);Pai::create($v);return back()->with('success','PAI creado.');}
 public function programar(Request $r,Pai $pai){A::permiso($r->user(),'pai.editar');A::entidad($r->user(),$pai->entidad_publica_id);$v=$r->validate(['proyecto_id'=>['required',Rule::exists('proyectos','id')->where('entidad_publica_id',$pai->entidad_publica_id)],'monto'=>'required|numeric|min:0|max:9999999999999.99']);$pai->proyectos()->syncWithoutDetaching([$v['proyecto_id']=>['monto'=>$v['monto']]]);return back()->with('success','Programación guardada.');}
}
