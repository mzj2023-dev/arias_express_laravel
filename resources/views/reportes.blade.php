@extends('layouts.app')

@section('titulo', 'Reportes - Arias Express')

@section('contenido')
<style>
    .reportes-page { max-width: 1180px; }
    .page-header {
        display: flex; flex-wrap: wrap; justify-content: space-between;
        align-items: center; gap: 16px; margin-bottom: 24px;
    }
    .page-title { margin: 0 0 6px; font-size: 1.75rem; font-weight: 700; color: #0b1d2d; }
    .page-subtitle { margin: 0; color: #64748b; font-size: 0.95rem; }
    .acciones-exportar { display: flex; gap: 10px; flex-wrap: wrap; }
    .panel-card {
        background: #ffffff; border-radius: 14px; padding: 24px;
        box-shadow: 0 2px 10px rgba(11, 29, 45, 0.06);
        border: 1px solid #e2e8f0; margin-bottom: 24px;
    }
    .kpi-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px; margin-bottom: 24px;
    }
    .kpi-card {
        background: #ffffff; border-radius: 14px; padding: 20px;
        border: 1px solid #e2e8f0; border-left: 4px solid #3babd3;
        box-shadow: 0 2px 8px rgba(11, 29, 45, 0.05);
    }
    .kpi-label { font-size: 0.85rem; color: #64748b; font-weight: 600; margin-bottom: 8px; }
    .kpi-valor { font-size: 1.85rem; font-weight: 700; color: #0b1d2d; }
    .filtros-bar { display: flex; flex-wrap: wrap; gap: 14px; align-items: end; }
    .campo-grupo { display: flex; flex-direction: column; gap: 6px; }
    .campo-label { font-size: 0.85rem; font-weight: 600; color: #1e293b; }
    .campo-control {
        padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;
        font-size: 0.94rem; color: #0b1d2d; background: #fff; min-width: 190px;
    }
    .btn-primario {
        background: #3babd3; color: #fff; border: none; border-radius: 8px;
        padding: 10px 18px; font-size: 0.94rem; font-weight: 600;
        cursor: pointer; text-decoration: none; display: inline-block;
    }
    .btn-primario:hover { background: #2d95ba; }
    .btn-oscuro {
        background: #0b1d2d; color: #fff; border: none; border-radius: 8px;
        padding: 10px 18px; font-size: 0.94rem; font-weight: 600;
        cursor: pointer; text-decoration: none; display: inline-block;
    }
    .btn-secundario {
        background: #f1f5f9; color: #0b1d2d; border: 1px solid #cbd5e1;
        border-radius: 8px; padding: 10px 16px; font-size: 0.94rem;
        font-weight: 600; text-decoration: none; display: inline-block;
    }
    .tabla-responsive { width: 100%; overflow-x: auto; }
    .tabla-reportes { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
    .tabla-reportes th {
        text-align: left; padding: 12px 14px; background: #f8fafc;
        color: #475569; font-weight: 700; font-size: 0.82rem;
        text-transform: uppercase; border-bottom: 2px solid #e2e8f0;
    }
    .tabla-reportes td {
        padding: 13px 14px; border-bottom: 1px solid #e2e8f0; color: #0b1d2d;
    }
    .badge-estado {
        display: inline-block; padding: 4px 10px; border-radius: 999px;
        font-size: 0.8rem; font-weight: 600; background: #e0f2fe; color: #0369a1;
    }
    @media print {
        .sidebar, .no-print { display: none !important; }
        .panel-card, .kpi-card { box-shadow: none; border: 1px solid #cbd5e1; }
    }
</style>

<div class="reportes-page">
    <div class="page-header">
        <div>
            <h1 class="page-title">Reportes operativos</h1>
            <p class="page-subtitle">Analiza indicadores de entrega por fecha o estado y consulta el detalle.</p>
        </div>

        @if (!empty($puedeExportar))
            <div class="acciones-exportar no-print">
                <a href="{{ route('reportes.csv', request()->query()) }}" class="btn-primario">
                    Descargar Excel (CSV)
                </a>
                <button type="button" onclick="window.print()" class="btn-oscuro">
                    Imprimir / PDF
                </button>
            </div>
        @endif
    </div>

    <div class="panel-card no-print">
        <form action="{{ route('reportes.index') }}" method="GET" class="filtros-bar">
            <div class="campo-grupo">
                <label class="campo-label">Fecha inicio</label>
                <input type="date" name="fecha_inicio" class="campo-control" value="{{ $fechaInicio ?? '' }}">
            </div>

            <div class="campo-grupo">
                <label class="campo-label">Fecha fin</label>
                <input type="date" name="fecha_fin" class="campo-control" value="{{ $fechaFin ?? '' }}">
            </div>

            <div class="campo-grupo">
                <label class="campo-label">Estado</label>
                <select name="estado" class="campo-control">
                    <option value="">Todos los estados</option>
                    <option value="en_bodega" {{ ($estado ?? '') === 'en_bodega' ? 'selected' : '' }}>En bodega</option>
                    <option value="asignado_ruta" {{ ($estado ?? '') === 'asignado_ruta' ? 'selected' : '' }}>Asignado a ruta</option>
                    <option value="en_reparto" {{ ($estado ?? '') === 'en_reparto' ? 'selected' : '' }}>En reparto</option>
                    <option value="entregado" {{ ($estado ?? '') === 'entregado' ? 'selected' : '' }}>Entregado</option>
                    <option value="fallido" {{ ($estado ?? '') === 'fallido' ? 'selected' : '' }}>Fallido</option>
                </select>
            </div>

            <button type="submit" class="btn-primario">Generar reporte</button>
            <a href="{{ route('reportes.index') }}" class="btn-secundario">Limpiar</a>
        </form>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Total envíos</div>
            <div class="kpi-valor">{{ $totalEnvios ?? 0 }}</div>
        </div>
        <div class="kpi-card" style="border-left-color: #16a34a;">
            <div class="kpi-label">Entregados</div>
            <div class="kpi-valor">{{ $totalEntregados ?? 0 }}</div>
        </div>
        <div class="kpi-card" style="border-left-color: #f59e0b;">
            <div class="kpi-label">En proceso</div>
            <div class="kpi-valor">{{ $totalEnProceso ?? 0 }}</div>
        </div>
        <div class="kpi-card" style="border-left-color: #0b1d2d;">
            <div class="kpi-label">Efectividad</div>
            <div class="kpi-valor">{{ $efectividad ?? 0 }}%</div>
        </div>
    </div>

    <div class="panel-card">
        <div class="tabla-responsive">
            <table class="tabla-reportes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Guía</th>
                        <th>Destinatario</th>
                        <th>Dirección entrega</th>
                        <th>Estado</th>
                        <th>Fecha creación</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paquetes ?? [] as $paquete)
                        <tr>
                            <td>{{ $paquete->id }}</td>
                            <td><strong>{{ $paquete->numero_guia ?? $paquete->codigo ?? ('PKG-' . $paquete->id) }}</strong></td>
                            <td>{{ $paquete->destinatario_nombre ?? $paquete->destinatario ?? '—' }}</td>
                            <td>{{ $paquete->direccion_entrega ?? '—' }}</td>
                            <td>
                                <span class="badge-estado">
                                    {{ ucfirst(str_replace('_', ' ', $paquete->estado ?? 'registrado')) }}
                                </span>
                            </td>
                            <td>{{ $paquete->creado_en ?? $paquete->created_at ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#64748b; padding:24px;">
                                No hay registros para los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection