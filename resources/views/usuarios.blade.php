@extends('layouts.app')

@section('titulo', 'Gestión de usuarios - Arias Express')

@section('contenido')
<style>
    .usuarios-page {
        max-width: 1180px;
    }
    .page-header {
        margin-bottom: 24px;
    }
    .page-title {
        margin: 0 0 6px;
        font-size: 1.75rem;
        font-weight: 700;
        color: #0b1d2d;
    }
    .page-subtitle {
        margin: 0;
        color: #64748b;
        font-size: 0.95rem;
    }
    .panel-card {
        background-color: #ffffff;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 2px 10px rgba(11, 29, 45, 0.06);
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
    }
    .panel-title {
        margin: 0 0 18px;
        font-size: 1.15rem;
        font-weight: 700;
        color: #0b1d2d;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px 20px;
    }
    .campo-grupo {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .campo-label {
        font-size: 0.88rem;
        font-weight: 600;
        color: #1e293b;
    }
    .campo-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.94rem;
        color: #0b1d2d;
        background-color: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .campo-control:focus {
        outline: none;
        border-color: #3babd3;
        box-shadow: 0 0 0 3px rgba(59, 171, 211, 0.18);
    }
    .form-footer {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    .check-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.92rem;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
    }
    .check-label input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #3babd3;
        cursor: pointer;
    }
    .btn-primario {
        background-color: #3babd3;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 11px 22px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }
    .btn-primario:hover {
        background-color: #2d95ba;
    }
    .tabla-responsive {
        width: 100%;
        overflow-x: auto;
    }
    .tabla-usuarios {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.92rem;
    }
    .tabla-usuarios th {
        text-align: left;
        padding: 12px 14px;
        background-color: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    .tabla-usuarios td {
        padding: 13px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #0b1d2d;
        vertical-align: middle;
    }
    .tabla-usuarios tbody tr:hover {
        background-color: #f8fafc;
    }
    .badge-rol {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        background-color: #e0f2fe;
        color: #0369a1;
    }
    .badge-activo {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        background-color: #dcfce7;
        color: #15803d;
    }
    .badge-inactivo {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .btn-estado {
        background-color: #ffffff;
        color: #0b1d2d;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 6px 12px;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-estado:hover {
        border-color: #3babd3;
        background-color: #f0f9ff;
        color: #0369a1;
    }
    .alerta-ok {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-weight: 500;
    }
    .alerta-error {
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-weight: 500;
    }
    .alerta-error ul {
        margin: 0;
        padding-left: 18px;
    }
</style>

<div class="usuarios-page">
    <div class="page-header">
        <h1 class="page-title">Gestión de usuarios</h1>
        <p class="page-subtitle">Crea cuentas del equipo, asigna roles y administra su estado de acceso.</p>
    </div>

    @if (session('exito'))
        <div class="alerta-ok">
            {{ session('exito') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alerta-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel-card">
        <h2 class="panel-title">Crear nuevo usuario</h2>

        <form action="{{ route('usuarios.guardar') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="campo-grupo">
                    <label class="campo-label">Nombre completo</label>
                    <input type="text" name="nombre_completo" class="campo-control" value="{{ old('nombre_completo') }}" placeholder="Ej. Camila Rojas" required>
                </div>

                <div class="campo-grupo">
                    <label class="campo-label">Documento</label>
                    <input type="text" name="documento" class="campo-control" value="{{ old('documento') }}" placeholder="Ej. 1094882310">
                </div>

                <div class="campo-grupo">
                    <label class="campo-label">Teléfono</label>
                    <input type="text" name="telefono" class="campo-control" value="{{ old('telefono') }}" placeholder="Ej. 3124567890">
                </div>

                <div class="campo-grupo">
                    <label class="campo-label">Correo electrónico</label>
                    <input type="email" name="email" class="campo-control" value="{{ old('email') }}" placeholder="usuario@ariasexpress.com" required>
                </div>

                <div class="campo-grupo">
                    <label class="campo-label">Contraseña</label>
                    <input type="password" name="password" class="campo-control" required>
                </div>

                <div class="campo-grupo">
                    <label class="campo-label">Rol</label>
                    <select name="rol" class="campo-control" required>
                        <option value="">Selecciona un rol</option>
                        <option value="administrador" {{ old('rol') === 'administrador' ? 'selected' : '' }}>Administrador</option>
                        <option value="coordinador" {{ old('rol') === 'coordinador' ? 'selected' : '' }}>Coordinador</option>
                        <option value="asesor" {{ old('rol') === 'asesor' ? 'selected' : '' }}>Asesor</option>
                        <option value="mensajero" {{ old('rol') === 'mensajero' ? 'selected' : '' }}>Mensajero</option>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label class="campo-label">Zona asignada (opcional)</label>
                    <select name="zona_asignada_id" class="campo-control">
                        <option value="">Sin zona asignada</option>
                        @foreach ($zonas ?? [] as $zona)
                            <option value="{{ $zona->id }}" {{ old('zona_asignada_id') == $zona->id ? 'selected' : '' }}>
                                {{ $zona->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-footer">
                <label class="check-label">
                    <input type="checkbox" name="activo" value="1" {{ old('activo', '1') ? 'checked' : '' }}>
                    Usuario activo
                </label>

                <button type="submit" class="btn-primario">Guardar usuario</button>
            </div>
        </form>
    </div>

    <div class="panel-card">
        <h2 class="panel-title">Listado de usuarios</h2>

        <div class="tabla-responsive">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre completo</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Zona</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->id }}</td>
                            <td><strong>{{ $usuario->nombre_completo }}</strong></td>
                            <td>{{ $usuario->documento ?? '—' }}</td>
                            <td>{{ $usuario->telefono ?? '—' }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td><span class="badge-rol">{{ ucfirst($usuario->rol) }}</span></td>
                            <td>{{ $usuario->zona_nombre ?? 'Sin zona' }}</td>
                            <td>
                                @if ((int) $usuario->activo === 1)
                                    <span class="badge-activo">Activo</span>
                                @else
                                    <span class="badge-inactivo">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('usuarios.estado', $usuario->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-estado">
                                        {{ (int) $usuario->activo === 1 ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; color:#64748b; padding:24px;">
                                No hay usuarios registrados todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection