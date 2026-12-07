@extends('layouts.app')

@section('titulo', 'Entregas - Arias Express')

@section('contenido')
<style>
    .top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
        gap: 12px;
        flex-wrap: wrap;
    }
    .page-title {
        margin: 0;
        font-size: 1.55rem;
        font-weight: 700;
        color: #0b1d2d;
    }
    .role-badge {
        background-color: #0b1d2d;
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 6px 12px;
        border-radius: 6px;
        text-transform: uppercase;
    }
    .card-box {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 22px 24px;
        box-shadow: 0 4px 14px rgba(11, 29, 45, 0.05);
        margin-bottom: 22px;
        border-left: 4px solid #3babd3;
    }
    .card-title {
        margin: 0 0 16px;
        font-size: 1.1rem;
        font-weight: 700;
        color: #0b1d2d;
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
    .form-field {
        display: flex;
        flex-direction: column;
    }
    .form-field.full-width {
        grid-column: 1 / -1;
    }
    .form-field label {
        font-size: 0.84rem;
        font-weight: 600;
        color: #0b1d2d;
        margin-bottom: 5px;
    }
    .form-field input,
    .form-field select {
        padding: 9px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 0.9rem;
        color: #0b1d2d;
        background-color: #ffffff;
    }
    .form-field input:focus,
    .form-field select:focus {
        outline: none;
        border-color: #3babd3;
    }
    .hint-text {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 4px;
    }
    .btn-primary {
        background-color: #3babd3;
        color: #ffffff;
        border: none;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-primary:hover {
        background-color: #2c98bf;
    }
    .filter-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .filter-bar input,
    .filter-bar select {
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 0.88rem;
        background-color: #ffffff;
    }
    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }
    th, td {
        padding: 10px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    th {
        background-color: #f8fafc;
        color: #0b1d2d;
        font-weight: 700;
    }
    .status-pill {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background-color: #e0f2fe;
        color: #0369a1;
    }
    .status-entregado {
        background-color: #dcfce7;
        color: #166534;
    }
    .status-fallido {
        background-color: #fee2e2;
        color: #991b1b;
    }
    .alert-ok {
        background-color: #dcfce7;
        color: #166534;
        border-left: 4px solid #16a34a;
        padding: 11px 14px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 0.9rem;
    }
    .alert-err {
        background-color: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #dc2626;
        padding: 11px 14px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 0.9rem;
    }
    .inline-update {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }
    .inline-update select,
    .inline-update input {
        padding: 5px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 0.82rem;
    }
    .btn-sm {
        padding: 5px 10px;
        font-size: 0.8rem;
        border-radius: 6px;
        border: none;
        background-color: #0b1d2d;
        color: #ffffff;
        font-weight: 600;
        cursor: pointer;
    }
    @media (max-width: 900px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="top-bar">
    <h1 class="page-title">Entregas</h1>
    <span class="role-badge">{{ session('usuario_rol', 'USUARIO') }}</span>
</div>

@if (session('exito'))
    <div class="alert-ok">{{ session('exito') }}</div>
@endif

@if ($errors->any())
    <div class="alert-err">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if (\App\Support\Permisos::puede('registrar_paquete'))
    <div class="card-box">
        <h2 class="card-title">Registrar paquete y generar guía</h2>

        <form method="POST" action="{{ url('/entregas') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field">
                    <label for="remitente_nombre">Remitente</label>
                    <input id="remitente_nombre" type="text" name="remitente_nombre" value="{{ old('remitente_nombre') }}" required>
                </div>

                <div class="form-field">
                    <label for="remitente_telefono">Teléfono remitente</label>
                    <input id="remitente_telefono" type="text" name="remitente_telefono" value="{{ old('remitente_telefono') }}" required>
                </div>

                <div class="form-field">
                    <label for="destinatario_nombre">Destinatario</label>
                    <input id="destinatario_nombre" type="text" name="destinatario_nombre" value="{{ old('destinatario_nombre') }}" required>
                </div>

                <div class="form-field">
                    <label for="destinatario_telefono">Teléfono destinatario</label>
                    <input id="destinatario_telefono" type="text" name="destinatario_telefono" value="{{ old('destinatario_telefono') }}" required>
                </div>

                <div class="form-field">
                    <label for="direccion_entrega">Dirección de entrega</label>
                    <input id="direccion_entrega" type="text" name="direccion_entrega" value="{{ old('direccion_entrega') }}" required>
                </div>

                <div class="form-field">
                    <label for="barrio_referencia">Barrio / referencia</label>
                    <input id="barrio_referencia" type="text" name="barrio_referencia" value="{{ old('barrio_referencia') }}">
                </div>

                <div class="form-field">
                    <label for="zona_id">Zona (ID)</label>
                    @if ($zonas->isNotEmpty())
                        <select id="zona_id" name="zona_id" required>
                            <option value="">-- Seleccione zona --</option>
                            @foreach ($zonas as $zona)
                                <option value="{{ $zona->id }}" {{ (string) old('zona_id') === (string) $zona->id ? 'selected' : '' }}>
                                    {{ $zona->nombre ?? ('Zona #' . $zona->id) }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input id="zona_id" type="number" min="1" name="zona_id" value="{{ old('zona_id', 1) }}" required>
                        <span class="hint-text">Ingresa un ID de zona existente en la tabla zonas.</span>
                    @endif
                </div>

                <div class="form-field">
                    <label for="descripcion_contenido">Descripción del contenido</label>
                    <input id="descripcion_contenido" type="text" name="descripcion_contenido" value="{{ old('descripcion_contenido') }}">
                </div>

                <div class="form-field">
                    <label for="peso_kg">Peso (kg)</label>
                    <input id="peso_kg" type="number" step="0.01" min="0.01" name="peso_kg" value="{{ old('peso_kg') }}">
                </div>

                <div class="form-field">
                    <label for="valor_declarado">Valor declarado</label>
                    <input id="valor_declarado" type="number" step="0.01" min="0" name="valor_declarado" value="{{ old('valor_declarado', '0.00') }}" required>
                </div>

                @if ($rutas->isNotEmpty())
                    <div class="form-field">
                        <label for="ruta_id">Ruta</label>
                        <select id="ruta_id" name="ruta_id">
                            <option value="">-- Sin asignar --</option>
                            @foreach ($rutas as $ruta)
                                <option value="{{ $ruta->id }}" {{ (string) old('ruta_id') === (string) $ruta->id ? 'selected' : '' }}>
                                    {{ $ruta->nombre ?? ('Ruta #' . $ruta->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-field full-width" style="align-items: flex-start; margin-top: 6px;">
                    <button type="submit" class="btn-primary">Generar guía única y registrar</button>
                    <span class="hint-text">El número de guía se genera automáticamente de forma única y no consecutiva.</span>
                </div>
            </div>
        </form>
    </div>
@endif

<div class="card-box">
    <h2 class="card-title">Listado de paquetes</h2>

    <form method="GET" action="{{ url('/entregas') }}" class="filter-bar">
        <input type="text" name="buscar" value="{{ $filtroBuscar }}" placeholder="Buscar guía, destinatario o dirección...">
        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="en_bodega" {{ $filtroEstado === 'en_bodega' ? 'selected' : '' }}>En bodega</option>
            <option value="asignado_ruta" {{ $filtroEstado === 'asignado_ruta' ? 'selected' : '' }}>Asignado a ruta</option>
            <option value="en_reparto" {{ $filtroEstado === 'en_reparto' ? 'selected' : '' }}>En reparto</option>
            <option value="entregado" {{ $filtroEstado === 'entregado' ? 'selected' : '' }}>Entregado</option>
            <option value="fallido" {{ $filtroEstado === 'fallido' ? 'selected' : '' }}>Fallido</option>
        </select>
        <button type="submit" class="btn-primary">Filtrar</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Guía</th>
                    <th>Destinatario</th>
                    <th>Dirección</th>
                    <th>Contenido / Peso</th>
                    <th>Estado</th>
                    @if (\App\Support\Permisos::puede('marcar_estado_ruta'))
                        <th>Gestionar en ruta</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($paquetes as $paquete)
                    @php
                        $claseEstado = match ($paquete->estado) {
                            'entregado' => 'status-pill status-entregado',
                            'fallido' => 'status-pill status-fallido',
                            default => 'status-pill',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $paquete->numero_guia }}</strong></td>
                        <td>
                            <div>{{ $paquete->destinatario_nombre }}</div>
                            <small style="color:#64748b;">{{ $paquete->destinatario_telefono }}</small>
                        </td>
                        <td>
                            <div>{{ $paquete->direccion_entrega }}</div>
                            @if ($paquete->barrio_referencia)
                                <small style="color:#64748b;">{{ $paquete->barrio_referencia }}</small>
                            @endif
                        </td>
                        <td>
                            <div>{{ $paquete->descripcion_contenido ?? 'Sin descripción' }}</div>
                            <small style="color:#64748b;">
                                {{ $paquete->peso_kg !== null ? $paquete->peso_kg . ' kg · ' : '' }}
                                ${{ number_format((float) $paquete->valor_declarado, 2) }}
                            </small>
                        </td>
                        <td>
                            <span class="{{ $claseEstado }}">{{ $paquete->estado }}</span>
                            @if ($paquete->motivo_fallo)
                                <div><small style="color:#b91c1c;">{{ $paquete->motivo_fallo }}</small></div>
                            @endif
                        </td>
                        @if (\App\Support\Permisos::puede('marcar_estado_ruta'))
                            <td>
                                <form method="POST" action="{{ url('/entregas/' . $paquete->id . '/estado') }}" class="inline-update">
                                    @csrf
                                    <select name="estado">
                                        <option value="en_bodega" {{ $paquete->estado === 'en_bodega' ? 'selected' : '' }}>En bodega</option>
                                        <option value="asignado_ruta" {{ $paquete->estado === 'asignado_ruta' ? 'selected' : '' }}>Asignado a ruta</option>
                                        <option value="en_reparto" {{ $paquete->estado === 'en_reparto' ? 'selected' : '' }}>En reparto</option>
                                        <option value="entregado" {{ $paquete->estado === 'entregado' ? 'selected' : '' }}>Entregado</option>
                                        <option value="fallido" {{ $paquete->estado === 'fallido' ? 'selected' : '' }}>Fallido</option>
                                    </select>
                                    <input type="text" name="motivo_fallo" value="{{ $paquete->motivo_fallo }}" placeholder="Motivo (si falla)">
                                    <button type="submit" class="btn-sm">Guardar</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748b; padding: 20px;">
                            No hay paquetes registrados con esos criterios.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection