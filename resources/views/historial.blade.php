@extends('layouts.app')

@section('titulo', 'Historial de Entregas - Arias Express')

@section('contenido')
<style>
    .historial-page { max-width: 1180px; }
    .page-header { margin-bottom: 24px; }
    .page-title { margin: 0 0 6px; font-size: 1.75rem; font-weight: 700; color: #0b1d2d; }
    .page-subtitle { margin: 0; color: #64748b; font-size: 0.95rem; }
    .panel-card {
        background: #ffffff; border-radius: 14px; padding: 24px;
        box-shadow: 0 2px 10px rgba(11, 29, 45, 0.06);
        border: 1px solid #e2e8f0; margin-bottom: 24px;
    }
    .filtros-bar {
        display: flex; flex-wrap: wrap; gap: 12px; align-items: end;
    }
    .campo-control {
        padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;
        font-size: 0.94rem; color: #0b1d2d; background: #fff; min-width: 220px;
    }
    .btn-primario {
        background: #3babd3; color: #fff; border: none; border-radius: 8px;
        padding: 10px 18px; font-size: 0.94rem; font-weight: 600; cursor: pointer;
    }
    .btn-secundario {
        background: #f1f5f9; color: #0b1d2d; border: 1px solid #cbd5e1;
        border-radius: 8px; padding: 10px 16px; font-size: 0.94rem;
        font-weight: 600; text-decoration: none;
    }
    .tabla-responsive { width: 100%; overflow-x: auto; }
    .tabla-historial { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
    .tabla-historial th {
        text-align: left; padding: 12px 14px; background: #f8fafc;
        color: #475569; font-weight: 700; font-size: 0.82rem;
        text-transform: uppercase; border-bottom: 2px solid #e2e8f0;
    }
    .tabla-historial td {
        padding: 13px 14px; border-bottom: 1px solid #e2e8f0; color: #0b1d2d;
    }
    .badge-estado {
        display: inline-block; padding: 4px 10px; border-radius: 999px;
        font-size: 0.8rem; font-weight: 600; background: #e0f2fe; color: #0369a1;
    }
</style>

<div class="historial-page">
    <div class="page-header">
        <h1 class="page-title">Historial de envíos</h1>
        <p class="page-subtitle">Consulta el registro de paquetes, estados y movimientos realizados.</p>
    </div>

    <div class="panel-card">
        <form action="{{ route('historial.index') }}" method="GET" class="filtros-bar">
            <div>
                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:5px;">Buscar</label>
                <input type="text" name="buscar" class="campo-control" value="{{ $buscar }}" placeholder="Código, destinatario o dirección">
            </div>
            <div>
                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:5px;">Estado</label>
                <select name="estado" class="campo-control">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" {{ $estado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="asignado_ruta" {{ $estado === 'asignado_ruta' ? 'selected' : '' }}>Asignado a ruta</option>
                    <option value="en_ruta" {{ $estado === 'en_ruta' ? 'selected' : '' }}>En ruta</option>
                    <option value="entregado" {{ $estado === 'entregado' ? 'selected' : '' }}>Entregado</option>
                    <option value="novedad" {{ $estado === 'novedad' ? 'selected' : '' }}>Novedad</option>
                </select>
            </div>
            <button type="submit" class="btn-primario">Filtrar</button>
            <a href="{{ route('historial.index') }}" class="btn-secundario">Limpiar</a>
        </form>
    </div>

    <div class="panel-card">
        <div class="tabla-responsive">
            <table class="tabla-historial">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Destinatario</th>
                        <th>Dirección</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paquetes as $paquete)
                        <tr>
                            <td>{{ $paquete->id }}</td>
                            <td><strong>{{ $paquete->codigo ?? ('PKG-' . $paquete->id) }}</strong></td>
                            <td>{{ $paquete->destinatario ?? '—' }}</td>
                            <td>{{ $paquete->direccion_entrega ?? '—' }}</td>
                            <td><span class="badge-estado">{{ ucfirst(str_replace('_', ' ', $paquete->estado ?? 'registrado')) }}</span></td>
                            <td>{{ $paquete->actualizado_en ?? $paquete->creado_en ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#64748b; padding:24px;">
                                No se encontraron registros en el historial.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection