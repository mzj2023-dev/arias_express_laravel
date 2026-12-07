@extends('layouts.app')

@section('titulo', 'Rutas - Arias Express')

@section('contenido')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .page-title {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
            color: #0b1d2d;
        }
        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 22px;
        }
        .filter-input,
        .filter-select,
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #0b1d2d;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .filter-input {
            width: 280px;
        }
        .filter-select {
            width: 195px;
        }
        .filter-input:focus,
        .filter-select:focus,
        .form-control:focus {
            border-color: #3babd3;
            box-shadow: 0 0 0 3px rgba(59, 171, 211, 0.18);
        }
        .btn-primary {
            background-color: #3babd3;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #2c95bc;
        }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #0b1d2d;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
        .card-panel {
            background-color: #ffffff;
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: 0 4px 16px rgba(11, 29, 45, 0.05);
            border-left: 4px solid #3babd3;
            margin-bottom: 24px;
        }
        .card-panel-title {
            margin: 0 0 18px;
            font-size: 1.35rem;
            font-weight: 700;
            color: #0b1d2d;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(220px, 1fr));
            gap: 16px 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
        }
        .form-actions {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .alert-success {
            padding: 12px 16px;
            margin-bottom: 18px;
            background-color: #dcfce7;
            color: #166534;
            border-radius: 10px;
            font-weight: 600;
        }
        .alert-error {
            padding: 12px 16px;
            margin-bottom: 18px;
            background-color: #fee2e2;
            color: #991b1b;
            border-radius: 10px;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }
        .data-table th {
            background-color: #0b1d2d;
            color: #ffffff;
            text-align: left;
            padding: 12px 14px;
            font-weight: 600;
            white-space: nowrap;
        }
        .data-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            color: #0b1d2d;
            vertical-align: middle;
        }
        .data-table tr:hover td {
            background-color: #f8fafc;
        }
        .badge-estado {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            background-color: #e0f2fe;
            color: #0369a1;
        }
        .assign-form {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        .assign-form select,
        .assign-form input {
            padding: 7px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 0.86rem;
        }
        .btn-assign {
            background-color: #0b1d2d;
            color: #ffffff;
            border: none;
            border-radius: 7px;
            padding: 8px 12px;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-assign:hover {
            background-color: #3babd3;
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .filter-input,
            .filter-select {
                width: 100%;
            }
        }
    </style>

    <div class="page-header">
        <h1 class="page-title">Rutas</h1>
    </div>

    @if (session('exito'))
        <div class="alert-success">{{ session('exito') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ url('/rutas') }}" class="filter-bar">
        <input
            type="text"
            name="buscar"
            value="{{ $filtroBuscar ?? '' }}"
            placeholder="Buscar código, nombre u observación..."
            class="filter-input"
        >
        <select name="estado" class="filter-select">
            <option value="">Todos los estados</option>
            <option value="pendiente" {{ ($filtroEstado ?? '') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="en_curso" {{ ($filtroEstado ?? '') === 'en_curso' ? 'selected' : '' }}>En curso</option>
            <option value="finalizada" {{ ($filtroEstado ?? '') === 'finalizada' ? 'selected' : '' }}>Finalizada</option>
        </select>
        <button type="submit" class="btn-primary">Filtrar</button>
        <a href="{{ url('/rutas') }}" class="btn-secondary">Limpiar</a>
    </form>

    @if (\App\Support\Permisos::puede('crear_asignar_rutas'))
        <div class="card-panel">
            <h2 class="card-panel-title">Crear nueva ruta</h2>

            <form method="POST" action="{{ url('/rutas') }}">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nombre de la ruta</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Fecha de ruta</label>
                        <input type="date" name="fecha_ruta" value="{{ old('fecha_ruta', date('Y-m-d')) }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Zona</label>
                        <select name="zona_id" class="form-control" required>
                            <option value="">Selecciona una zona</option>
                            @foreach ($zonas as $zona)
                                <option value="{{ $zona->id }}" {{ old('zona_id') == $zona->id ? 'selected' : '' }}>
                                    {{ $zona->nombre ?? ('Zona #' . $zona->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">ID Mensajero (opcional)</label>
                        <input type="number" name="mensajero_id" value="{{ old('mensajero_id') }}" min="1" class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-control" required>
                            <option value="pendiente" {{ old('estado', 'pendiente') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_curso" {{ old('estado') === 'en_curso' ? 'selected' : '' }}>En curso</option>
                            <option value="finalizada" {{ old('estado') === 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" rows="2" class="form-control">{{ old('observaciones') }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Guardar ruta</button>
                </div>
            </form>
        </div>
    @endif

    <div class="card-panel">
        <h2 class="card-panel-title">Listado de rutas</h2>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Zona</th>
                        <th>Estado</th>
                        <th>Paquetes</th>
                        @if (\App\Support\Permisos::puede('crear_asignar_rutas'))
                            <th>Asignar paquete</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rutas as $ruta)
                        <tr>
                            <td><strong>{{ $ruta->codigo_ruta }}</strong></td>
                            <td>{{ $ruta->nombre }}</td>
                            <td>{{ $ruta->fecha_ruta }}</td>
                            <td>{{ $ruta->zona_id }}</td>
                            <td><span class="badge-estado">{{ $ruta->estado }}</span></td>
                            <td>{{ $conteoPorRuta[$ruta->id] ?? 0 }}</td>
                            @if (\App\Support\Permisos::puede('crear_asignar_rutas'))
                                <td>
                                    <form method="POST" action="{{ url('/rutas/' . $ruta->id . '/asignar-paquete') }}" class="assign-form">
                                        @csrf
                                        <select name="paquete_id" required>
                                            <option value="">Paquete...</option>
                                            @foreach ($paquetesDisponibles as $paquete)
                                                <option value="{{ $paquete->id }}">
                                                    {{ $paquete->numero_guia }} ({{ $paquete->destinatario_nombre }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="orden_en_ruta" placeholder="Orden" min="1" style="width: 75px;">
                                        <button type="submit" class="btn-assign">Asignar</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No hay rutas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection