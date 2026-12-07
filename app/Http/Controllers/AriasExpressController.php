<?php

namespace App\Http\Controllers;

use App\Support\Permisos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class AriasExpressController extends Controller
{
    private function verificarSesion()
    {
        if (! session()->has('usuario_id')) {
            return redirect('/login')->with('error', 'Debes iniciar sesión primero.');
        }

        return null;
    }

    private function generarNumeroGuiaUnico(): string
    {
        $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maximo = strlen($alfabeto) - 1;

        do {
            $codigo = '';
            for ($i = 0; $i < 8; $i++) {
                $codigo .= $alfabeto[random_int(0, $maximo)];
            }

            $guia = 'AE-' . $codigo;
            $existe = DB::table('paquetes')->where('numero_guia', $guia)->exists();
        } while ($existe);

        return $guia;
    }

    private function generarCodigoRutaUnico(): string
    {
        $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maximo = strlen($alfabeto) - 1;

        do {
            $codigo = '';
            for ($i = 0; $i < 8; $i++) {
                $codigo .= $alfabeto[random_int(0, $maximo)];
            }

            $rutaCodigo = 'RT-' . $codigo;
            $existe = DB::table('rutas')->where('codigo_ruta', $rutaCodigo)->exists();
        } while ($existe);

        return $rutaCodigo;
    }

    public function inicio()
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $totalPaquetes = DB::table('paquetes')->count();
        $totalRutas = Schema::hasTable('rutas') ? DB::table('rutas')->count() : 0;

        $entregasRealizadas = DB::table('paquetes')
            ->where('estado', 'entregado')
            ->count();

        $entregasPendientes = DB::table('paquetes')
            ->whereIn('estado', ['en_bodega', 'asignado_ruta', 'en_reparto', 'fallido'])
            ->count();

        return view('inicio', [
            'entregasPendientes' => $entregasPendientes,
            'entregasRealizadas' => $entregasRealizadas,
            'rutasRegistradas' => $totalRutas,
            'totalPaquetes' => $totalPaquetes,
            'totalRutas' => $totalRutas,
        ]);
    }

    public function entregas(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $usuarioId = session('usuario_id');
        $query = DB::table('paquetes');

        if (Permisos::es('mensajero')) {
            if (Schema::hasTable('rutas') && Schema::hasColumn('rutas', 'mensajero_id')) {
                $idsRutas = DB::table('rutas')
                    ->where('mensajero_id', $usuarioId)
                    ->pluck('id');

                $query->whereIn('ruta_id', $idsRutas);
            } else {
                $query->where('ultimo_usuario_id', $usuarioId);
            }
        }

        if ($request->filled('buscar')) {
            $termino = trim($request->input('buscar'));
            $query->where(function ($q) use ($termino) {
                $q->where('numero_guia', 'like', "%{$termino}%")
                    ->orWhere('destinatario_nombre', 'like', "%{$termino}%")
                    ->orWhere('direccion_entrega', 'like', "%{$termino}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        $paquetes = $query
            ->orderBy('numero_guia', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $zonas = Schema::hasTable('zonas')
            ? DB::table('zonas')->orderBy('id')->get()
            : collect();

        $rutas = Schema::hasTable('rutas')
            ? DB::table('rutas')->orderBy('id')->get()
            : collect();

        return view('entregas', [
            'paquetes' => $paquetes,
            'zonas' => $zonas,
            'rutas' => $rutas,
            'filtroBuscar' => $request->input('buscar', ''),
            'filtroEstado' => $request->input('estado', ''),
        ]);
    }

    public function guardarEntrega(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('registrar_paquete')) {
            abort(403, 'No tienes permiso para registrar paquetes.');
        }

        $datos = $request->validate([
            'remitente_nombre' => 'required|string|max:150',
            'remitente_telefono' => 'required|string|max:30',
            'destinatario_nombre' => 'required|string|max:150',
            'destinatario_telefono' => 'required|string|max:30',
            'direccion_entrega' => 'required|string',
            'barrio_referencia' => 'nullable|string|max:150',
            'zona_id' => 'required|integer|min:1',
            'descripcion_contenido' => 'nullable|string',
            'peso_kg' => 'nullable|numeric|min:0.01',
            'valor_declarado' => 'required|numeric|min:0',
            'ruta_id' => 'nullable|integer',
        ]);

        $numeroGuia = $this->generarNumeroGuiaUnico();
        $usuarioId = session('usuario_id');
        $ahora = now();

        $insercion = [
            'numero_guia' => $numeroGuia,
            'remitente_nombre' => $datos['remitente_nombre'],
            'remitente_telefono' => $datos['remitente_telefono'],
            'destinatario_nombre' => $datos['destinatario_nombre'],
            'destinatario_telefono' => $datos['destinatario_telefono'],
            'direccion_entrega' => $datos['direccion_entrega'],
            'barrio_referencia' => $datos['barrio_referencia'] ?? null,
            'zona_id' => $datos['zona_id'],
            'descripcion_contenido' => $datos['descripcion_contenido'] ?? null,
            'peso_kg' => $datos['peso_kg'] ?? null,
            'valor_declarado' => $datos['valor_declarado'],
            'estado' => 'en_bodega',
            'motivo_fallo' => null,
            'orden_en_ruta' => null,
            'ruta_id' => $datos['ruta_id'] ?? null,
            'asesor_id' => $usuarioId,
            'ultimo_usuario_id' => $usuarioId,
        ];

        if (Schema::hasColumn('paquetes', 'creado_en')) {
            $insercion['creado_en'] = $ahora;
        }
        if (Schema::hasColumn('paquetes', 'actualizado_en')) {
            $insercion['actualizado_en'] = $ahora;
        }

        DB::table('paquetes')->insert($insercion);

        return redirect('/entregas')->with('exito', "Paquete registrado con guía {$numeroGuia}.");
    }

    public function actualizarEstadoEntrega(Request $request, $id)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('marcar_estado_ruta')) {
            abort(403, 'Solo el rol mensajero puede marcar estados de entrega en ruta.');
        }

        $datos = $request->validate([
            'estado' => 'required|in:en_bodega,asignado_ruta,en_reparto,entregado,fallido',
            'motivo_fallo' => 'nullable|string',
        ]);

        $motivoFallo = $datos['estado'] === 'fallido'
            ? ($datos['motivo_fallo'] ?? null)
            : null;

        $actualizacion = [
            'estado' => $datos['estado'],
            'motivo_fallo' => $motivoFallo,
            'ultimo_usuario_id' => session('usuario_id'),
        ];

        if (Schema::hasColumn('paquetes', 'actualizado_en')) {
            $actualizacion['actualizado_en'] = now();
        }

        DB::table('paquetes')
            ->where('id', $id)
            ->update($actualizacion);

        return redirect('/entregas')->with('exito', 'Estado del paquete actualizado.');
    }

    public function rutas(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $usuarioId = session('usuario_id');
        $query = DB::table('rutas');

        if (Permisos::es('mensajero')) {
            $query->where('mensajero_id', $usuarioId);
        }

        if ($request->filled('buscar')) {
            $termino = trim($request->input('buscar'));
            $query->where(function ($q) use ($termino) {
                $q->where('codigo_ruta', 'like', "%{$termino}%")
                    ->orWhere('nombre', 'like', "%{$termino}%")
                    ->orWhere('observaciones', 'like', "%{$termino}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        $rutas = $query->orderByDesc('id')->get();

        $conteoPorRuta = DB::table('paquetes')
            ->whereNotNull('ruta_id')
            ->select('ruta_id', DB::raw('COUNT(*) as total'))
            ->groupBy('ruta_id')
            ->pluck('total', 'ruta_id');

        $paquetesDisponibles = DB::table('paquetes')
            ->whereIn('estado', ['en_bodega', 'asignado_ruta'])
            ->orderByDesc('id')
            ->get();

        $zonas = Schema::hasTable('zonas')
            ? DB::table('zonas')->orderBy('id')->get()
            : collect();

        $mensajeros = Schema::hasTable('usuarios')
            ? DB::table('usuarios')
                ->where('rol', 'mensajero')
                ->where('activo', 1)
                ->orderBy('nombre_completo')
                ->get(['id', 'nombre_completo'])
            : collect();

        return view('rutas', [
            'rutas' => $rutas,
            'conteoPorRuta' => $conteoPorRuta,
            'paquetesDisponibles' => $paquetesDisponibles,
            'zonas' => $zonas,
            'mensajeros' => $mensajeros,
            'filtroBuscar' => $request->input('buscar', ''),
            'filtroEstado' => $request->input('estado', ''),
        ]);
    }

    public function guardarRuta(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('crear_asignar_rutas')) {
            abort(403, 'No tienes permiso para crear rutas.');
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'fecha_ruta' => 'required|date',
            'zona_id' => 'required|integer|min:1',
            'mensajero_id' => 'nullable|integer|min:1',
            'estado' => 'required|in:pendiente,en_curso,finalizada',
            'observaciones' => 'nullable|string',
        ]);

        $codigoRuta = $this->generarCodigoRutaUnico();
        $usuarioId = session('usuario_id');
        $ahora = now();

        DB::table('rutas')->insert([
            'codigo_ruta' => $codigoRuta,
            'nombre' => $datos['nombre'],
            'fecha_ruta' => $datos['fecha_ruta'],
            'zona_id' => $datos['zona_id'],
            'mensajero_id' => $datos['mensajero_id'] ?? null,
            'coordinador_id' => $usuarioId,
            'estado' => $datos['estado'],
            'observaciones' => $datos['observaciones'] ?? null,
            'creado_en' => $ahora,
            'actualizado_en' => $ahora,
        ]);

        return redirect('/rutas')->with('exito', "Ruta creada con código {$codigoRuta}.");
    }

    public function asignarPaqueteRuta(Request $request, $id)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('crear_asignar_rutas')) {
            abort(403, 'No tienes permiso para asignar paquetes a rutas.');
        }

        $datos = $request->validate([
            'paquete_id' => 'required|integer|min:1',
            'orden_en_ruta' => 'nullable|integer|min:1',
        ]);

        $rutaExiste = DB::table('rutas')->where('id', $id)->exists();
        if (! $rutaExiste) {
            return redirect('/rutas')->withErrors(['ruta' => 'La ruta seleccionada no existe.']);
        }

        $actualizacion = [
            'ruta_id' => $id,
            'orden_en_ruta' => $datos['orden_en_ruta'] ?? null,
            'estado' => 'asignado_ruta',
            'ultimo_usuario_id' => session('usuario_id'),
        ];

        if (Schema::hasColumn('paquetes', 'actualizado_en')) {
            $actualizacion['actualizado_en'] = now();
        }

        DB::table('paquetes')
            ->where('id', $datos['paquete_id'])
            ->update($actualizacion);

        return redirect('/rutas')->with('exito', 'Paquete asignado a la ruta.');
    }

    public function asignarMensajeroRuta(Request $request, $id)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('crear_asignar_rutas')) {
            abort(403, 'No tienes permiso para asignar mensajeros a rutas.');
        }

        $datos = $request->validate([
            'mensajero_id' => 'required|integer|min:1',
        ]);

        $rutaExiste = DB::table('rutas')->where('id', $id)->exists();
        if (! $rutaExiste) {
            return redirect('/rutas')->withErrors(['ruta' => 'La ruta seleccionada no existe.']);
        }

        $mensajeroValido = DB::table('usuarios')
            ->where('id', $datos['mensajero_id'])
            ->where('rol', 'mensajero')
            ->where('activo', 1)
            ->exists();

        if (! $mensajeroValido) {
            return redirect('/rutas')->withErrors(['mensajero_id' => 'El mensajero seleccionado no es válido o está inactivo.']);
        }

        $actualizacion = [
            'mensajero_id' => $datos['mensajero_id'],
        ];

        if (Schema::hasColumn('rutas', 'actualizado_en')) {
            $actualizacion['actualizado_en'] = now();
        }

        DB::table('rutas')
            ->where('id', $id)
            ->update($actualizacion);

        return redirect('/rutas')->with('exito', 'Mensajero asignado a la ruta correctamente.');
    }
    
    public function usuarios()
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('gestionar_usuarios')) {
            abort(403, 'No tienes permiso para gestionar usuarios.');
        }

        $usuarios = DB::table('usuarios')
            ->leftJoin('zonas', 'usuarios.zona_asignada_id', '=', 'zonas.id')
            ->select('usuarios.*', 'zonas.nombre as zona_nombre')
            ->orderByDesc('usuarios.id')
            ->get();

        $zonas = Schema::hasTable('zonas')
            ? DB::table('zonas')->orderBy('nombre')->get()
            : collect();

        return view('usuarios', [
            'usuarios' => $usuarios,
            'zonas' => $zonas,
        ]);
    }

    public function guardarUsuario(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('gestionar_usuarios')) {
            abort(403, 'No tienes permiso para crear usuarios.');
        }

        $datos = $request->validate([
            'nombre_completo' => 'required|string|max:150',
            'documento' => 'nullable|string|max:40',
            'telefono' => 'nullable|string|max:30',
            'email' => 'required|email|max:150|unique:usuarios,email',
            'password' => 'required|string|min:4',
            'rol' => 'required|in:administrador,coordinador,asesor,mensajero',
            'zona_asignada_id' => 'nullable|integer',
        ]);

        DB::table('usuarios')->insert([
            'nombre_completo' => $datos['nombre_completo'],
            'documento' => $datos['documento'] ?? null,
            'telefono' => $datos['telefono'] ?? null,
            'email' => $datos['email'],
            'password_hash' => Hash::make($datos['password']),
            'rol' => $datos['rol'],
            'zona_asignada_id' => ! empty($datos['zona_asignada_id']) ? $datos['zona_asignada_id'] : null,
            'activo' => $request->has('activo') ? 1 : 0,
            'creado_en' => now(),
            'actualizado_en' => now(),
        ]);

        return redirect()->route('usuarios.index')->with('exito', 'Usuario creado correctamente.');
    }

    public function cambiarEstadoUsuario($id)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('gestionar_usuarios')) {
            abort(403, 'No tienes permiso para modificar usuarios.');
        }

        $usuario = DB::table('usuarios')->where('id', $id)->first();
        if (! $usuario) {
            abort(404);
        }

        $nuevoEstado = (int) $usuario->activo === 1 ? 0 : 1;

        DB::table('usuarios')
            ->where('id', $id)
            ->update([
                'activo' => $nuevoEstado,
                'actualizado_en' => now(),
            ]);

        return redirect()->route('usuarios.index')->with('exito', 'Estado del usuario actualizado.');
    }

    public function perfil()
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $usuarioId = session('usuario_id') ?? data_get(session('usuario'), 'id');

        $usuario = DB::table('usuarios')
            ->leftJoin('zonas', 'usuarios.zona_asignada_id', '=', 'zonas.id')
            ->select('usuarios.*', 'zonas.nombre as zona_nombre')
            ->where('usuarios.id', $usuarioId)
            ->first();

        if (! $usuario) {
            return redirect('/')->with('error', 'No se encontró la información del usuario.');
        }

        return view('perfil', compact('usuario'));
    }

    public function actualizarPerfil(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $usuarioId = session('usuario_id') ?? data_get(session('usuario'), 'id');

        $datos = $request->validate([
            'nombre_completo' => 'required|string|max:150',
            'documento'       => 'nullable|string|max:50',
            'telefono'        => 'nullable|string|max:30',
            'email'           => 'required|email|max:150|unique:usuarios,email,' . $usuarioId,
        ]);

        DB::table('usuarios')
            ->where('id', $usuarioId)
            ->update([
                'nombre_completo' => $datos['nombre_completo'],
                'documento'       => $datos['documento'] ?? null,
                'telefono'        => $datos['telefono'] ?? null,
                'email'           => $datos['email'],
                'actualizado_en'  => now(),
            ]);

        if (session()->has('usuario_nombre')) {
            session(['usuario_nombre' => $datos['nombre_completo']]);
        }

        return redirect()->route('perfil.index')->with('exito', 'Datos del perfil actualizados correctamente.');
    }

    public function cambiarPassword(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $usuarioId = session('usuario_id') ?? data_get(session('usuario'), 'id');

        $request->validate([
            'password_actual' => 'required|string',
            'password_nueva'  => 'required|string|min:6|confirmed',
        ]);

        $usuario = DB::table('usuarios')->where('id', $usuarioId)->first();

        if (! $usuario || ! Hash::check($request->password_actual, $usuario->password_hash)) {
            return back()->withErrors(['password_actual' => 'La contraseña actual no es correcta.']);
        }

        DB::table('usuarios')
            ->where('id', $usuarioId)
            ->update([
                'password_hash'  => Hash::make($request->password_nueva),
                'actualizado_en' => now(),
            ]);

        return redirect()->route('perfil.index')->with('exito', 'Contraseña actualizada correctamente.');
    }

    public function historial(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $buscar = trim((string) $request->query('buscar', ''));
        $estado = trim((string) $request->query('estado', ''));

        $consulta = DB::table('paquetes')->orderByDesc('id');

        if ($estado !== '') {
            $consulta->where('estado', $estado);
        }

        if ($buscar !== '') {
            $consulta->where(function ($q) use ($buscar) {
                $q->where('numero_guia', 'like', "%{$buscar}%")
                    ->orWhere('destinatario_nombre', 'like', "%{$buscar}%")
                    ->orWhere('direccion_entrega', 'like', "%{$buscar}%");
            });
        }

        $paquetes = $consulta->get();

        return view('historial', compact('paquetes', 'buscar', 'estado'));
    }

    private function construirConsultaReportes(Request $request)
    {
        $fechaInicio = trim((string) $request->query('fecha_inicio', ''));
        $fechaFin    = trim((string) $request->query('fecha_fin', ''));
        $estado      = trim((string) $request->query('estado', ''));

        $consulta = DB::table('paquetes')->orderByDesc('id');
        $columnaFecha = Schema::hasColumn('paquetes', 'creado_en') ? 'creado_en' : 'created_at';

        if ($fechaInicio !== '' && Schema::hasColumn('paquetes', $columnaFecha)) {
            $consulta->whereDate($columnaFecha, '>=', $fechaInicio);
        }

        if ($fechaFin !== '' && Schema::hasColumn('paquetes', $columnaFecha)) {
            $consulta->whereDate($columnaFecha, '<=', $fechaFin);
        }

        if ($estado !== '') {
            $consulta->where('estado', $estado);
        }

        return [$consulta, $fechaInicio, $fechaFin, $estado];
    }

    public function reportes(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        $puedeVer = Permisos::puede('reportes_basicos')
            || Permisos::puede('reportes_completos');

        if (! $puedeVer) {
            abort(403, 'No tienes permiso para acceder a reportes.');
        }

        [$consulta, $fechaInicio, $fechaFin, $estado] = $this->construirConsultaReportes($request);

        $paquetes = $consulta->get();

        $totalEnvios      = $paquetes->count();
        $totalEntregados  = $paquetes->where('estado', 'entregado')->count();
        $totalEnProceso   = $paquetes->whereIn('estado', ['en_bodega', 'asignado_ruta', 'en_reparto', 'pendiente', 'en_ruta'])->count();
        $totalNovedades   = $paquetes->whereIn('estado', ['fallido', 'novedad'])->count();
        $efectividad      = $totalEnvios > 0 ? round(($totalEntregados / $totalEnvios) * 100, 1) : 0;
        $puedeExportar    = Permisos::puede('reportes_completos');

        return view('reportes', compact(
            'paquetes',
            'fechaInicio',
            'fechaFin',
            'estado',
            'totalEnvios',
            'totalEntregados',
            'totalEnProceso',
            'totalNovedades',
            'efectividad',
            'puedeExportar'
        ));
    }

    public function exportarReportesCsv(Request $request)
    {
        if ($redir = $this->verificarSesion()) {
            return $redir;
        }

        if (! Permisos::puede('reportes_completos')) {
            abort(403, 'Solo el administrador puede exportar reportes.');
        }

        [$consulta] = $this->construirConsultaReportes($request);
        $paquetes = $consulta->get();

        $nombreArchivo = 'reporte_arias_express_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$nombreArchivo}\"",
        ];

        $callback = function () use ($paquetes) {
            $salida = fopen('php://output', 'w');
            // BOM UTF-8 para que Excel abra tildes y ñ correctamente
            fprintf($salida, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($salida, ['ID', 'Guia / Codigo', 'Destinatario', 'Direccion Entrega', 'Estado', 'Fecha Creacion', 'Ultima Actualizacion'], ';');

            foreach ($paquetes as $p) {
                fputcsv($salida, [
                    $p->id,
                    $p->numero_guia ?? $p->codigo ?? ('PKG-' . $p->id),
                    $p->destinatario_nombre ?? $p->destinatario ?? '',
                    $p->direccion_entrega ?? '',
                    $p->estado ?? '',
                    $p->creado_en ?? $p->created_at ?? '',
                    $p->actualizado_en ?? $p->updated_at ?? '',
                ], ';');
            }

            fclose($salida);
        };

        return response()->stream($callback, 200, $headers);
    }
}