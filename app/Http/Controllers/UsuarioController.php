<?php

namespace App\Http\Controllers;

use App\Models\EntidadPublica;
use App\Models\Rol;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $rolId = $request->get('rol_id');
        $entidadId = $request->get('entidad_publica_id');
        $estadoCuenta = $request->get('estado_cuenta');

        $usuarios = User::with([
            'rol',
            'entidad',
        ])
        ->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('name', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%")
                    ->orWhere('ultima_ip', 'like', "%{$buscar}%")
                    ->orWhereHas('rol', function ($rolQuery) use ($buscar) {
                        $rolQuery->where(
                            'nombre',
                            'like',
                            "%{$buscar}%"
                        );
                    })
                    ->orWhereHas('entidad', function ($entidadQuery) use ($buscar) {
                        $entidadQuery->where(
                            'nombre',
                            'like',
                            "%{$buscar}%"
                        );
                    });
            });
        })
        ->when($rolId, function ($query, $rolId) {
            $query->where('rol_id', $rolId);
        })
        ->when($entidadId, function ($query, $entidadId) {
            $query->where(
                'entidad_publica_id',
                $entidadId
            );
        })
        ->when($estadoCuenta, function ($query, $estadoCuenta) {
            $query->where(
                'estado_cuenta',
                $estadoCuenta
            );
        })
        ->when($request->filled('unidad_administrativa'),fn($q)=>$q->where('unidad_administrativa',$request->unidad_administrativa))
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

        $totalUsuarios = User::count();

        $usuariosActivos = User::where(
            'estado_cuenta',
            'Activo'
        )->count();

        $usuariosInactivos = User::where(
            'estado_cuenta',
            'Inactivo'
        )->count();

        $usuariosBloqueados = User::where(
            'estado_cuenta',
            'Bloqueado'
        )->count();

        $roles = Rol::orderBy('nombre')->get();

        $entidades = EntidadPublica::orderBy('nombre')->get();

        return view('usuarios.index', compact(
            'usuarios',
            'buscar',
            'rolId',
            'entidadId',
            'estadoCuenta',
            'totalUsuarios',
            'usuariosActivos',
            'usuariosInactivos',
            'usuariosBloqueados',
            'roles',
            'entidades'
        ) + ['opcionesUA'=>\App\Services\OpcionesFiltros::valores(User::query(),'unidad_administrativa')]);
    }

    private function unidadesDisponibles()
    {
        return User::query()->whereNotNull('entidad_publica_id')->whereNotNull('unidad_administrativa')->where('unidad_administrativa','<>','')->select('entidad_publica_id','unidad_administrativa')->distinct()->orderBy('unidad_administrativa')->get();
    }

    public function create()
    {
        $roles = Rol::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $entidades = EntidadPublica::where('estado', true)
            ->orderBy('nombre')
            ->get();

        return view('usuarios.create', compact(
            'roles',
            'entidades'
        ) + ['unidades'=> $this->unidadesDisponibles()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'unidad_administrativa' => ['nullable','string','max:180'],
            'cargo' => ['nullable','string','max:150'],
            'telefono' => ['nullable','string','max:30'],
            'observaciones_administrativas' => ['nullable','string','max:2000'],
            'rol_id' => [
                'required',
                'exists:roles,id',
            ],

            'entidad_publica_id' => [
                'nullable',
                'exists:entidades_publicas,id',
            ],

            'estado_cuenta' => [
                'required',
                Rule::in([
                    'Activo',
                    'Inactivo',
                    'Bloqueado',
                    'Pendiente',
                ]),
            ],
        ]);

        $datos['password'] = Hash::make(
            $datos['password']
        );

        $datos['estado'] =
            $datos['estado_cuenta'] === 'Activo';

        $usuario = User::create($datos);

        $this->registrarAuditoria(
            'CREAR',
            'Se registró el usuario ' . $usuario->email
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario registrado correctamente.'
            );
    }

    public function show(User $usuario)
    {
        $usuario->load([
            'rol',
            'entidad',
            'auditorias' => function ($query) {
                $query->orderByDesc('created_at')
                    ->limit(20);
            },
        ]);

        return view('usuarios.show', compact(
            'usuario'
        ));
    }

    public function edit(User $usuario)
    {
        $roles = Rol::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $entidades = EntidadPublica::where('estado', true)
            ->orderBy('nombre')
            ->get();

        return view('usuarios.edit', compact(
            'usuario',
            'roles',
            'entidades'
        ) + ['unidades'=> $this->unidadesDisponibles()]);
    }

    public function update(
        Request $request,
        User $usuario

    ) {
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($usuario->id),
            ],

            'unidad_administrativa' => ['nullable','string','max:180'],
            'cargo' => ['nullable','string','max:150'],
            'telefono' => ['nullable','string','max:30'],
            'observaciones_administrativas' => ['nullable','string','max:2000'],
            'rol_id' => [
                'required',
                'exists:roles,id',
            ],

            'entidad_publica_id' => [
                'nullable',
                'exists:entidades_publicas,id',
            ],

            'estado_cuenta' => [
                'required',
                Rule::in([
                    'Activo',
                    'Inactivo',
                    'Bloqueado',
                    'Pendiente',
                ]),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        if (!empty($datos['password'])) {
            $datos['password'] = Hash::make(
                $datos['password']
            );
        } else {
            unset($datos['password']);
        }

        $datos['estado'] =
            $datos['estado_cuenta'] === 'Activo';

        if ($datos['estado_cuenta'] !== 'Bloqueado') {
            $datos['bloqueado_hasta'] = null;
            $datos['intentos_fallidos'] = 0;

        }

        $usuario->update($datos);


        $this->registrarAuditoria(
            'ACTUALIZAR',
            'Se actualizó el usuario ' . $usuario->email
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario actualizado correctamente.'
            );
    }

    public function destroy(User $usuario)
    {
        if (Auth::id() === $usuario->id) {
            return back()->with(
                'error',
                'No puede eliminar su propia cuenta.'
            );
        }

        $correo = $usuario->email;

        $usuario->delete();

        $this->registrarAuditoria(
            'ELIMINAR',
            'Se eliminó el usuario ' . $correo
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario eliminado correctamente.'
            );
    }

    public function activar(User $usuario)
    {
        $usuario->update([
            'estado' => true,
            'estado_cuenta' => 'Activo',
            'bloqueado_hasta' => null,
            'intentos_fallidos' => 0,
        ]);

        $this->registrarAuditoria(
            'ACTIVAR',
            'Se activó el usuario ' . $usuario->email
        );

        return back()->with(
            'success',
            'Usuario activado correctamente.'
        );
    }

    public function desactivar(User $usuario)
    {
        if (Auth::id() === $usuario->id) {
            return back()->with(
                'error',
                'No puede desactivar su propia cuenta.'
            );
        }

        $usuario->update([
            'estado' => false,
            'estado_cuenta' => 'Inactivo',
        ]);

        $this->registrarAuditoria(
            'DESACTIVAR',
            'Se desactivó el usuario ' . $usuario->email
        );

        return back()->with(
            'success',
            'Usuario desactivado correctamente.'
        );
    }

    public function bloquear(User $usuario)
    {
        if (Auth::id() === $usuario->id) {
            return back()->with(
                'error',
                'No puede bloquear su propia cuenta.'
            );
        }

        $usuario->update([
            'estado' => false,
            'estado_cuenta' => 'Bloqueado',
            'bloqueado_hasta' => now()->addDays(30),
        ]);

        $this->registrarAuditoria(
            'BLOQUEAR',
            'Se bloqueó el usuario ' . $usuario->email
        );

        return back()->with(
            'success',
            'Usuario bloqueado correctamente.'
        );
    }

    public function desbloquear(User $usuario)
    {
        $usuario->update([
            'estado' => true,
            'estado_cuenta' => 'Activo',
            'bloqueado_hasta' => null,
            'intentos_fallidos' => 0,
        ]);

        $this->registrarAuditoria(
            'DESBLOQUEAR',
            'Se desbloqueó el usuario ' . $usuario->email
        );

        return back()->with(
            'success',
            'Usuario desbloqueado correctamente.'
        );
    }

    public function restablecerPassword(User $usuario)
    {
        $passwordTemporal = \Illuminate\Support\Str::password(18);

        $usuario->update([
            'password' => Hash::make(
                $passwordTemporal
            ),
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null,
            'estado' => true,
            'estado_cuenta' => 'Activo',
            'debe_cambiar_password' => false,
        ]);

        $this->registrarAuditoria(
            'RESTABLECER CONTRASEÑA',
            'Se restableció la contraseña del usuario '
                . $usuario->email
        );

        return back()->with(
            'success',
            'Contraseña restablecida. Contraseña temporal: '
                . $passwordTemporal
        );
    }

    private function registrarAuditoria(
        string $accion,
        string $descripcion
    ): void {
        if (class_exists(AuditoriaService::class)) {
            AuditoriaService::registrar(
                $accion,
                'Gestión de Usuarios',
                $descripcion
            );
        }
    }
}
