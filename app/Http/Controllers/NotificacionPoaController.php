<?php
namespace App\Http\Controllers;

use App\Models\NotificacionPoa;
use App\Services\AccesoV2 as A;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class NotificacionPoaController extends Controller
{
    private const ASUNTOS = [
        'EV-01' => 'Actividad pendiente de revisión',
        'EV-02' => 'Decisión emitida',
        'EV-03' => 'Recordatorio de revisión pendiente',
        'EV-04' => 'Actividad próxima a vencer',
        'EV-05' => 'Actividad vencida',
    ];

    // La bandeja es personal, incluso para perfiles globales.
    private function bandeja(Request $r)
    {
        $u = $r->user();
        A::permiso($u, 'notificaciones.ver');
        $q = NotificacionPoa::query()->where('usuario_id', $u->id)->where('bandeja', true);
        $q->whereHas('evento.actividad');
        if (!A::global($u) && !A::transversal($u)) {
            $ua = trim((string) $u->unidad_administrativa);
            if (!$u->entidad_publica_id || $ua === '') return $q->whereRaw('1 = 0');
            $q->whereHas('evento.actividad', fn($a) => $a->where('entidad_publica_id', $u->entidad_publica_id)->where('unidad_administrativa', $ua));
        }
        return $q;
    }

    // Mismo alcance que el historial existente; nunca se amplían sus permisos.
    private function consultaHistorial(Request $r)
    {
        A::permiso($r->user(), 'notificaciones.historial');
        $q = NotificacionPoa::query()->whereHas('evento.actividad');
        if (!A::global($r->user()) && !A::transversal($r->user())) {
            $q->whereHas('evento.actividad', fn($a) => $a->where('entidad_publica_id', $r->user()->entidad_publica_id ?? -1));
        }
        return $q;
    }

    private function filtros(Request $r): array
    {
        $datos = $r->validate([
            'filtro' => ['nullable', Rule::in(['historial', 'entrada', 'pendientes', 'leidas'])],
            'evento' => ['nullable', Rule::in(array_keys(self::ASUNTOS))],
            'q' => ['nullable', 'string', 'max:150'],
            'page' => ['nullable', 'integer', 'min:1'],
            'usuario_id' => ['nullable', 'integer', 'min:1'],
            'estado_correo' => ['nullable', 'string', 'max:30'],
        ]);
        return array_filter($datos, fn($v) => $v !== null && $v !== '');
    }

    public function index(Request $r)
    {
        $personal = $this->bandeja($r);
        $puedeHistorial = $r->user()->tienePermiso('notificaciones.historial');
        $filtros = $this->filtros($r);
        $r->validate(['mensaje' => ['nullable', 'integer', 'min:1']]);
        $filtros['filtro'] ??= $puedeHistorial ? 'historial' : 'entrada';
        $esHistorial = $filtros['filtro'] === 'historial';
        abort_if($esHistorial && !$puedeHistorial, 403);
        $historico = $puedeHistorial ? $this->consultaHistorial($r) : null;
        $totalHistorial = $historico ? (clone $historico)->count() : 0;
        $total = (clone $personal)->count();
        $pendientes = (clone $personal)->whereNull('leida_en')->count();
        $base = $esHistorial ? $historico : $personal;
        $asuntos = self::ASUNTOS;
        $eventos = (clone $base)->join('poa_eventos', 'poa_eventos.id', '=', 'poa_notificaciones.evento_id')
            ->selectRaw('poa_eventos.tipo, COUNT(*) as cantidad')->groupBy('poa_eventos.tipo')->pluck('cantidad', 'tipo');
        $destinatarios = $esHistorial ? \App\Models\User::whereIn('id', (clone $base)->select('usuario_id'))->orderBy('name')->pluck('name','id') : collect();
        $estadosCorreo = (clone $base)->whereNotNull('estado_correo')->where('estado_correo','<>','')->distinct()->orderBy('estado_correo')->pluck('estado_correo');
        $q = (clone $base)->with('evento.actividad', 'usuario');
        if ($filtros['filtro'] === 'pendientes') $q->whereNull('leida_en');
        if ($filtros['filtro'] === 'leidas') $q->whereNotNull('leida_en');
        if ($esHistorial && isset($filtros['usuario_id'])) $q->where('usuario_id', $filtros['usuario_id']);
        if (isset($filtros['estado_correo'])) $q->where('estado_correo', $filtros['estado_correo']);
        if (isset($filtros['evento'])) $q->whereHas('evento', fn($e) => $e->where('tipo', $filtros['evento']));
        if (isset($filtros['q'])) {
            $texto = trim($filtros['q']);
            $patron = '%' . $texto . '%';
            $tipos = array_keys(array_filter($asuntos, fn($s) => stripos($s, $texto) !== false));
            $q->where(function ($b) use ($patron, $tipos) {
                $b->where('mensaje', 'like', $patron)
                    ->orWhereHas('evento', fn($e) => $e->where('tipo', 'like', $patron)->orWhereIn('tipo', $tipos))
                    ->orWhereHas('evento.actividad', fn($a) => $a->where('codigo', 'like', $patron)->orWhere('nombre', 'like', $patron))
                    ->orWhereHas('usuario', fn($u) => $u->where('name', 'like', $patron));
            });
        }
        $notificaciones = $q->latest('id')->paginate(20)->appends(collect($filtros)->except('page')->all());
        // La selección directa respeta el alcance de la carpeta solicitada.
        $seleccionada = $r->filled('mensaje')
            ? (clone $base)->with('evento.actividad.responsable', 'usuario')->findOrFail($r->integer('mensaje')) : null;
        if ($seleccionada && !$esHistorial) abort_unless(A::puedeVerPoa($r->user(), $seleccionada->evento->actividad), 403);
        $pref = DB::table('poa_preferencias')->where('usuario_id', $r->user()->id)->first();
        return view('v2.notificaciones', compact('notificaciones', 'pref', 'total', 'pendientes', 'eventos', 'asuntos', 'filtros', 'seleccionada', 'puedeHistorial', 'esHistorial', 'totalHistorial', 'destinatarios', 'estadosCorreo'));
    }

    public function leer(Request $r, NotificacionPoa $notificacion)
    {
        $this->bandeja($r)->whereKey($notificacion->id)->firstOrFail();
        abort_unless(A::puedeVerPoa($r->user(), $notificacion->evento->actividad), 403);
        $filtros = $this->filtros($r);
        if (($filtros['filtro'] ?? '') === 'historial') A::permiso($r->user(), 'notificaciones.historial');
        // Una segunda apertura no altera la fecha de lectura original.
        NotificacionPoa::whereKey($notificacion->id)->whereNull('leida_en')->update(['leida_en' => now()]);
        if ($r->boolean('abrir')) return redirect()->route('notificaciones.index', array_merge($filtros, ['mensaje' => $notificacion->id]));
        return back();
    }

    public function preferencias(Request $r)
    {
        A::permiso($r->user(), 'notificaciones.ver');
        DB::table('poa_preferencias')->updateOrInsert(['usuario_id' => $r->user()->id], ['bandeja' => $r->boolean('bandeja'), 'correo' => $r->boolean('correo'), 'updated_at' => now()]);
        return back()->with('success', 'Preferencias guardadas. Los eventos obligatorios no pueden desactivarse.');
    }

 public function historial(Request $r){
    A::permiso($r->user(),'notificaciones.historial');
    $q=$this->consultaHistorial($r);
    $destinatarios=\App\Models\User::whereIn('id',(clone $q)->distinct()->pluck('usuario_id')->all())->orderBy('name')->pluck('name','id');
    $estadosCorreo=(clone $q)->whereNotNull('estado_correo')->where('estado_correo','<>','')->distinct()->orderBy('estado_correo')->pluck('estado_correo','estado_correo')->all();
    $q->when($r->filled('evento'),fn($q)=>$q->whereHas('evento',fn($e)=>$e->where('tipo',$r->evento)))
      ->when($r->filled('usuario_id'),fn($q)=>$q->where('usuario_id',$r->usuario_id))
      ->when($r->filled('estado_correo'),fn($q)=>$q->where('estado_correo',$r->estado_correo));
    return view('v2.notificaciones_historial',['registros'=>$q->with('evento.actividad','usuario')->latest('id')->paginate(30)->withQueryString(),'destinatarios'=>$destinatarios,'estadosCorreo'=>$estadosCorreo]);
 }
}
