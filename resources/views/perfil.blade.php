@extends('layouts.app')

@section('titulo', 'Mi Perfil - Arias Express')

@section('contenido')
<style>
    .perfil-page { max-width: 960px; }
    .page-header { margin-bottom: 24px; }
    .page-title { margin: 0 0 6px; font-size: 1.75rem; font-weight: 700; color: #0b1d2d; }
    .page-subtitle { margin: 0; color: #64748b; font-size: 0.95rem; }
    .panel-card {
        background: #ffffff; border-radius: 14px; padding: 24px;
        box-shadow: 0 2px 10px rgba(11, 29, 45, 0.06);
        border: 1px solid #e2e8f0; margin-bottom: 24px;
    }
    .panel-title {
        margin: 0 0 18px; font-size: 1.15rem; font-weight: 700; color: #0b1d2d;
        padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;
    }
    .form-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px 20px;
    }
    .campo-grupo { display: flex; flex-direction: column; gap: 6px; }
    .campo-label { font-size: 0.88rem; font-weight: 600; color: #1e293b; }
    .campo-control {
        width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1;
        border-radius: 8px; font-size: 0.94rem; color: #0b1d2d; background: #fff;
    }
    .campo-control:disabled { background: #f8fafc; color: #64748b; }
    .btn-primario {
        background: #3babd3; color: #fff; border: none; border-radius: 8px;
        padding: 11px 22px; font-size: 0.95rem; font-weight: 600; cursor: pointer;
    }
    .btn-primario:hover { background: #2d95ba; }
    .alerta-ok {
        background: #dcfce7; color: #166534; border: 1px solid #86efac;
        padding: 12px 16px; border-radius: 10px; margin-bottom: 18px;
    }
    .alerta-error {
        background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;
        padding: 12px 16px; border-radius: 10px; margin-bottom: 18px;
    }
</style>

<div class="perfil-page">
    <div class="page-header">
        <h1 class="page-title">Mi Perfil</h1>
        <p class="page-subtitle">Consulta y actualiza tus datos personales o cambia tu contraseña de acceso.</p>
    </div>

    @if (session('exito'))
        <div class="alerta-ok">{{ session('exito') }}</div>
    @endif

    @if ($errors->any())
        <div class="alerta-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel-card">
        <h2 class="panel-title">Información personal</h2>
        <form action="{{ route('perfil.datos') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="campo-grupo">
                    <label class="campo-label">Nombre completo</label>
                    <input type="text" name="nombre_completo" class="campo-control" value="{{ old('nombre_completo', $usuario->nombre_completo) }}" required>
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Documento</label>
                    <input type="text" name="documento" class="campo-control" value="{{ old('documento', $usuario->documento) }}">
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Teléfono</label>
                    <input type="text" name="telefono" class="campo-control" value="{{ old('telefono', $usuario->telefono) }}">
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Correo electrónico</label>
                    <input type="email" name="email" class="campo-control" value="{{ old('email', $usuario->email) }}" required>
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Rol asignado</label>
                    <input type="text" class="campo-control" value="{{ ucfirst($usuario->rol) }}" disabled>
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Zona asignada</label>
                    <input type="text" class="campo-control" value="{{ $usuario->zona_nombre ?? 'Sin zona asignada' }}" disabled>
                </div>
            </div>
            <div style="margin-top:20px; text-align:right;">
                <button type="submit" class="btn-primario">Guardar cambios</button>
            </div>
        </form>
    </div>

    <div class="panel-card">
        <h2 class="panel-title">Cambiar contraseña</h2>
        <form action="{{ route('perfil.password') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="campo-grupo">
                    <label class="campo-label">Contraseña actual</label>
                    <input type="password" name="password_actual" class="campo-control" required>
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Nueva contraseña</label>
                    <input type="password" name="password_nueva" class="campo-control" required>
                </div>
                <div class="campo-grupo">
                    <label class="campo-label">Confirmar nueva contraseña</label>
                    <input type="password" name="password_nueva_confirmation" class="campo-control" required>
                </div>
            </div>
            <div style="margin-top:20px; text-align:right;">
                <button type="submit" class="btn-primario">Actualizar contraseña</button>
            </div>
        </form>
    </div>
</div>
@endsection