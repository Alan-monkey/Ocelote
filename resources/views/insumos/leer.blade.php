@extends('layouts.app')
@section('content')

<div class="productos-container">
    <div class="water-elements">
        <div class="water-bean bean-1"></div>
        <div class="water-bean bean-2"></div>
        <div class="water-bean bean-3"></div>
        <div class="water-bean bean-4"></div>
        <div class="water-bean bean-5"></div>
    </div>

    <div class="container py-4">
        <div class="water-decoration"><span>📦</span> <span>📦</span> <span>📦</span></div>

        <div class="productos-header">
            <div class="header-icon"><i class="fas fa-boxes"></i></div>
            <div class="header-title">
                <h4><i class="fas fa-list"></i> Lista de insumos</h4>
                <p>Catálogo completo de insumos registrados</p>
            </div>
            <div class="water-decoration-header">
                <span>📦</span><span>📋</span><span>📦</span>
            </div>
        </div>

        <div class="productos-table-container">
            @if(session('error'))
            <div class="alert-modern alert-error-modern mb-4">
                <i class="fas fa-exclamation-circle"></i>
                <div>{{ session('error') }}</div>
            </div>
            @endif

            @if($insumos->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-box-open"></i></div>
                <h3>No hay insumos</h3>
                <p>Aún no se han registrado insumos.</p>
                <a href="{{ route('insumos.crear') }}" class="btn-empty-action">
                    <i class="fas fa-plus-circle"></i> Crear insumo
                </a>
            </div>
            @else
            <table class="table productos-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-tag"></i> Nombre</th>
                        <th><i class="fas fa-align-left"></i> Descripción</th>
                        <th><i class="fas fa-ruler"></i> Unidad</th>
                        <th><i class="fas fa-boxes"></i> Cantidad</th>
                        <th><i class="fas fa-exclamation-triangle"></i> Mínimo</th>
                        <th><i class="fas fa-circle"></i> Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($insumos as $insumo)
                    <tr>
                        <td data-label="Nombre">
                            <div class="producto-nombre-cell">
                                <i class="fas fa-box"></i>
                                <strong>{{ $insumo->nombre }}</strong>
                            </div>
                        </td>
                        <td data-label="Descripción">
                            <div class="descripcion-cell">{{ $insumo->descripcion }}</div>
                        </td>
                        <td data-label="Unidad">
                            <span class="unidad-badge">{{ $insumo->unidad_medida }}</span>
                        </td>
                        <td data-label="Cantidad">
                            <span class="precio-badge">{{ number_format($insumo->cantidad, 2) }}</span>
                        </td>
                        <td data-label="Mínimo">
                            <span class="minimo-badge">{{ number_format($insumo->cantidad_minima, 2) }}</span>
                        </td>
                        <td data-label="Estado">
                            @if($insumo->cantidad <= $insumo->cantidad_minima)
                                <span class="estado-badge bajo-stock"><i class="fas fa-exclamation-triangle"></i> Bajo stock</span>
                            @else
                                <span class="estado-badge ok"><i class="fas fa-check-circle"></i> OK</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>

        <div class="water-decoration" style="margin-top: 30px;">
            <span>📦</span> <span>📦</span> <span>📦</span>
        </div>
    </div>
</div>

<style>
    .productos-container { position: relative; min-height: 100vh; background: linear-gradient(145deg, #f1faee 0%, #f1faee 100%); font-family: 'Segoe UI', system-ui, sans-serif; padding: 20px 0; overflow-x: hidden; }
    .water-elements { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; }
    .water-bean { position: absolute; width: 15px; height: 7px; background: #457b9d; border-radius: 50%; opacity: 0.1; animation: float 20s infinite linear; transform: rotate(45deg); }
    .bean-1 { top: 15%; left: 5%; } .bean-2 { bottom: 20%; right: 5%; animation-delay: 5s; } .bean-3 { top: 40%; left: 8%; animation-delay: 8s; } .bean-4 { bottom: 30%; right: 8%; animation-delay: 12s; } .bean-5 { top: 70%; left: 3%; animation-delay: 15s; }
    @keyframes float { from { transform: translateY(0) rotate(45deg); opacity: 0.1; } to { transform: translateY(-100vh) rotate(405deg); opacity: 0; } }
    .productos-header { background: linear-gradient(135deg, #457b9d 0%, #457b9d 100%); color: white; padding: 25px 30px; display: flex; align-items: center; gap: 20px; position: relative; overflow: hidden; border-radius: 30px 30px 0 0; }
    .header-icon { width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
    .header-title h4 { margin: 0; font-weight: 700; font-size: 1.5rem; }
    .header-title p { margin: 5px 0 0; opacity: 0.9; font-size: 0.9rem; }
    .water-decoration-header { margin-left: auto; font-size: 1.5rem; }
    .water-decoration-header span { margin: 0 5px; animation: bounce 2s infinite; display: inline-block; }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    .productos-table-container { background: rgba(255,255,255,0.98); border-radius: 0 0 30px 30px; padding: 30px; box-shadow: 0 20px 40px rgba(69,123,157,0.4); }
    .productos-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
    .productos-table thead th { background: linear-gradient(145deg, #f1faee, #f1faee); color: #a8dadc; font-weight: 600; padding: 16px; border: none; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; border-radius: 16px 16px 0 0; }
    .productos-table thead th i { margin-right: 8px; color: #457b9d; }
    .productos-table tbody tr { background: white; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: all 0.3s ease; animation: fadeInUp 0.5s ease forwards; opacity: 0; }
    .productos-table tbody tr:hover { transform: translateY(-4px); box-shadow: 0 15px 30px rgba(69,123,157,0.4); }
    .productos-table tbody td { padding: 18px 16px; border: none; vertical-align: middle; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .productos-table tbody tr:nth-child(1) { animation-delay: 0.1s; } .productos-table tbody tr:nth-child(2) { animation-delay: 0.2s; } .productos-table tbody tr:nth-child(3) { animation-delay: 0.3s; } .productos-table tbody tr:nth-child(4) { animation-delay: 0.4s; } .productos-table tbody tr:nth-child(5) { animation-delay: 0.5s; }
    .producto-nombre-cell { display: flex; align-items: center; gap: 12px; }
    .producto-nombre-cell i { font-size: 1.3rem; color: #457b9d; }
    .producto-nombre-cell strong { color: #2c3e50; font-size: 1.05rem; }
    .descripcion-cell { color: #6b4f3f; line-height: 1.5; border-left: 4px solid #a8dadc; padding-left: 12px; font-size: 0.9rem; max-width: 250px; }
    .precio-badge { background: linear-gradient(135deg, #457b9d, #457b9d); padding: 6px 14px; border-radius: 30px; color: white; font-weight: 700; font-size: 1rem; display: inline-block; }
    .unidad-badge { background: #f1faee; color: #457b9d; padding: 6px 14px; border-radius: 30px; font-weight: 600; font-size: 0.9rem; }
    .minimo-badge { background: #fff3cd; color: #856404; padding: 6px 14px; border-radius: 30px; font-weight: 600; font-size: 0.9rem; }
    .estado-badge { padding: 6px 14px; border-radius: 30px; font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; }
    .estado-badge.ok { background: #d4edda; color: #155724; }
    .estado-badge.bajo-stock { background: #f8d7da; color: #721c24; }
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state-icon { width: 100px; height: 100px; background: linear-gradient(145deg, #a8dadc, #a8dadc); border-radius: 50px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 3rem; color: #457b9d; }
    .empty-state h3 { color: #a8dadc; font-size: 1.6rem; margin-bottom: 10px; }
    .empty-state p { color: #8B6B4F; margin-bottom: 20px; }
    .btn-empty-action { display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #457b9d, #457b9d); color: white; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
    .btn-empty-action:hover { transform: translateY(-3px); color: white; }
    .alert-modern { padding: 15px 20px; border-radius: 12px; display: flex; align-items: center; gap: 12px; }
    .alert-error-modern { background: linear-gradient(145deg, #f8d7da, #f5c6cb); border-left: 6px solid #dc3545; color: #721c24; }
    .water-decoration { text-align: center; margin-bottom: 20px; font-size: 2rem; opacity: 0.5; letter-spacing: 10px; }
    .water-decoration span { display: inline-block; animation: bounce 3s infinite; }
    .water-decoration span:nth-child(2) { animation-delay: 0.5s; } .water-decoration span:nth-child(3) { animation-delay: 1s; }
    @media (max-width: 768px) {
        .productos-header { flex-direction: column; text-align: center; padding: 20px; }
        .water-decoration-header { margin: 0 auto; }
        .productos-table thead { display: none; }
        .productos-table tbody tr { display: block; margin-bottom: 20px; }
        .productos-table tbody td { display: block; text-align: right; padding: 12px 15px; border-bottom: 1px solid #eee; position: relative; }
        .productos-table tbody td:before { content: attr(data-label); position: absolute; left: 15px; font-weight: 600; color: #a8dadc; text-transform: uppercase; font-size: 0.8rem; }
        .producto-nombre-cell { justify-content: flex-end; }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endsection
