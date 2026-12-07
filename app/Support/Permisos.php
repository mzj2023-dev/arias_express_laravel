<?php

namespace App\Support;

class Permisos
{
    public static function rolActual(): string
    {
        $rol = strtolower(trim((string) session('usuario_rol', '')));

        // Compatibilidad si en algún registro llega como "admin"
        if ($rol === 'admin') {
            return 'administrador';
        }

        return $rol;
    }

    public static function es(string ...$roles): bool
    {
        $rol = self::rolActual();
        $rolesNormalizados = array_map(fn ($r) => strtolower(trim($r)), $roles);

        return in_array($rol, $rolesNormalizados, true);
    }

    public static function puede(string $permiso): bool
    {
        $rol = self::rolActual();

        $mapa = [
            'perfil_propio' => ['asesor', 'coordinador', 'mensajero', 'administrador'],
            'registrar_paquete' => ['asesor', 'administrador'],
            'consultar_paquetes_global' => ['asesor', 'coordinador', 'administrador'],
            'consultar_paquetes_ruta' => ['mensajero'],
            'crear_asignar_rutas' => ['coordinador', 'administrador'],
            'reasignar_ruta' => ['coordinador'],
            'marcar_estado_ruta' => ['mensajero'],
            'gestionar_usuarios' => ['administrador'],
            'reportes_basicos' => ['coordinador'],
            'reportes_completos' => ['administrador'],
            'auditoria' => ['administrador'],
        ];

        return in_array($rol, $mapa[$permiso] ?? [], true);
    }
}