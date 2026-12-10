<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosRolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Super Administrador' => [
                'dashboard.ver',
                'usuarios.ver', 'usuarios.crear', 'usuarios.editar', 'usuarios.eliminar',
                'roles.ver', 'roles.crear', 'roles.editar', 'roles.eliminar',
                'entidades.ver', 'entidades.crear', 'entidades.editar', 'entidades.eliminar',
                'planes.ver', 'planes.crear', 'planes.editar', 'planes.eliminar',
                'indicadores.ver', 'indicadores.crear', 'indicadores.editar', 'indicadores.eliminar',
                'seguimientos.ver', 'seguimientos.crear', 'seguimientos.editar', 'seguimientos.eliminar',
                'auditoria.ver',
                'reportes.ver', 'reportes.exportar',

                ],

            'Administrador del Sistema' => [
                'dashboard.ver',
               'usuarios.ver', 'usuarios.crear', 'usuarios.editar',
                'roles.ver',
                'entidades.ver', 'entidades.crear', 'entidades.editar',
                'planes.ver',
                'auditoria.ver',
                'reportes.ver', 'reportes.exportar',
            ],

            'Responsable de Planificación Institucional' => [
                'dashboard.ver',
                'planes.ver', 'planes.crear', 'planes.editar',
                'entidades.ver',
                'indicadores.ver',
                'seguimientos.ver',
                'reportes.ver',
            ],

            'Técnico de Planificación' => [
                'dashboard.ver',
                'planes.ver', 'planes.editar',
                'indicadores.ver',
                'reportes.ver',
            ],

            'Autoridad Validante' => [
                'dashboard.ver',
                'planes.ver', 'planes.editar',
                'indicadores.ver',
                'seguimientos.ver',
                'reportes.ver',
            ],

            'Responsable de Evaluación' => [
                'dashboard.ver',
                'indicadores.ver', 'indicadores.crear', 'indicadores.editar',
                'planes.ver',
                'seguimientos.ver',
                'reportes.ver',
            ],

            'Responsable de Seguimiento' => [
                'dashboard.ver',
                'seguimientos.ver', 'seguimientos.crear', 'seguimientos.editar',
                'planes.ver',
                'indicadores.ver',
                'reportes.ver',
            ],

            'Auditor' => [
                'dashboard.ver',
                'auditoria.ver',
                'planes.ver',
                'indicadores.ver',
                'seguimientos.ver',
                'reportes.ver', 'reportes.exportar',
            ],
        ];

        $usuariosPorRol = [
    'Super Administrador' => [
        'superadmin1@sipeip.gob.ec',
        'superadmin2@sipeip.gob.ec'
    ],

    'Administrador del Sistema' => [
        'admin1@sipeip.gob.ec',
        'admin2@sipeip.gob.ec'
    ],

    'Responsable de Planificación Institucional' => [
        'planificacion1@sipeip.gob.ec',
        'planificacion2@sipeip.gob.ec'
    ],

    'Técnico de Planificación' => [
        'tecnico1@sipeip.gob.ec',
        'tecnico2@sipeip.gob.ec'
    ],

    'Autoridad Validante' => [
        'autoridad1@sipeip.gob.ec',
        'autoridad2@sipeip.gob.ec'
    ],

    'Responsable de Evaluación' => [
        'evaluacion1@sipeip.gob.ec',
        'evaluacion2@sipeip.gob.ec'
    ],

    'Responsable de Seguimiento' => [
        'seguimiento1@sipeip.gob.ec',
        'seguimiento2@sipeip.gob.ec'
    ],

    'Auditor' => [
        'auditor1@sipeip.gob.ec',
        'auditor2@sipeip.gob.ec'
    ],
];


foreach ($roles as $nombre => $permisos) {

    $rol = Rol::updateOrCreate(
        ['nombre' => $nombre],
        [
            'descripcion' => 'Rol '.$nombre.' del SIPeIP',
            'permisos' => $permisos,
            'estado' => true,
        ]
    );


    foreach ($usuariosPorRol[$nombre] as $index => $email) {

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $nombre.' '.($index + 1),
                'rol_id' => $rol->id,
                'password' => Hash::make('12345678'),
                'estado' => true,
            ]
        );

    }
}
    }
}
