@extends('layouts.app')

@section('titulo', 'Panel principal - Arias Express')

@section('contenido')
<style>
    .top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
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
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }
    .metric-card {
        background-color: #ffffff;
        border-radius: 10px;
        border-left: 4px solid #3babd3;
        padding: 20px 22px;
        box-shadow: 0 4px 14px rgba(11, 29, 45, 0.05);
    }
    .metric-label {
        font-size: 0.88rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    .metric-value {
        font-size: 1.65rem;
        font-weight: 700;
        color: #0b1d2d;
    }
    .welcome-card {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 24px 26px;
        box-shadow: 0 4px 14px rgba(11, 29, 45, 0.05);
    }
    .welcome-title {
        margin: 0 0 8px;
        font-size: 1.12rem;
        font-weight: 700;
        color: #0b1d2d;
    }
    .welcome-text {
        margin: 0;
        font-size: 0.94rem;
        color: #64748b;
    }
    @media (max-width: 900px) {
        .metrics-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="top-bar">
    <h1 class="page-title">Panel principal</h1>
    <span class="role-badge">{{ session('usuario_rol', 'ADMIN') }}</span>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Entregas pendientes</div>
        <div class="metric-value">{{ $entregasPendientes ?? 0 }}</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Entregas realizadas</div>
        <div class="metric-value">{{ $entregasRealizadas ?? ($totalPaquetes ?? 0) }}</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Rutas registradas</div>
        <div class="metric-value">{{ $rutasRegistradas ?? ($totalRutas ?? 0) }}</div>
    </div>
</div>

<div class="welcome-card">
    <h2 class="welcome-title">Bienvenido a Arias Express, {{ session('usuario_nombre', 'Usuario') }}</h2>
    <p class="welcome-text">Administra tus entregas, consulta estados en tiempo real y organiza tus rutas y servicios de transporte desde un solo lugar.</p>
</div>
@endsection