@extends('layouts.app')
@section('content')

<div class="cargas-container">
    <div class="container py-4">
        <div class="cargas-card">
            <div class="cargas-header">
                <div class="header-icon"><i class="fas fa-truck"></i></div>
                <div class="header-title">
                    <h4><i class="fas fa-boxes"></i> Carga a Repartidor</h4>
                    <p>Asigna productos a la camioneta del repartidor</p>
                </div>
            </div>

            <div class="cargas-body">
                @if(session('success'))
                    <div class="alert-flash alert-success-flash">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert-flash alert-error-flash">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('cargas.store') }}" method="POST" id="formCarga">
                    @csrf

                    {{-- Selección de repartidor --}}
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-user-tie"></i> Repartidor
                        </label>
                        <select name="repartidor_id" class="form-control" required>
                            <option value="">Seleccionar repartidor...</option>
                            @foreach($repartidores as $rep)
                                <option value="{{ $rep->_id }}">{{ $rep->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tabla de productos --}}
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-boxes"></i> Productos a cargar
                        </label>
                        <div class="table-responsive">
                            <table class="table cargas-table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Stock disponible</th>
                                        <th>Cantidad a cargar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($productos as $producto)
                                    <tr>
                                        <td>
                                            <div class="producto-info-cell">
                                                @if($producto->imagen)
                                                    <img src="{{ asset('storage/' . $producto->imagen) }}" class="producto-thumb" alt="{{ $producto->nombre }}">
                                                @else
                                                    <div class="producto-thumb-placeholder"><i class="fas fa-tint"></i></div>
                                                @endif
                                                <div>
                                                    <strong>{{ $producto->nombre }}</strong>
                                                    <small class="d-block text-muted">${{ number_format($producto->precio, 2) }}</small>
                                                </div>
                                            </div>
                                            <input type="hidden" name="productos[{{ $loop->index }}][id]" value="{{ $producto->_id }}">
                                        </td>
                                        <td>
                                            <span class="stock-badge {{ $producto->stock < 10 ? 'bajo' : 'normal' }}">
                                                {{ $producto->stock }} uds.
                                            </span>
                                        </td>
                                        <td>
                                            <input type="number"
                                                   name="productos[{{ $loop->index }}][cantidad]"
                                                   class="input-cantidad"
                                                   min="0"
                                                   max="{{ $producto->stock }}"
                                                   value="0"
                                                   data-stock="{{ $producto->stock }}"
                                                   data-nombre="{{ $producto->nombre }}">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Resumen dinámico --}}
                    <div id="resumen-carga" class="resumen-carga" style="display:none;">
                        <h6><i class="fas fa-clipboard-list"></i> Resumen de carga</h6>
                        <ul id="resumen-lista"></ul>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-cargar" id="btnCargar" disabled>
                            <i class="fas fa-truck-loading"></i> Confirmar carga
                        </button>
                    </div>
                </form>

                {{-- Historial --}}
                @if($cargas->count())
                <div class="historial mt-5">
                    <h5><i class="fas fa-history"></i> Cargas recientes</h5>
                    <div class="table-responsive">
                        <table class="table cargas-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Repartidor</th>
                                    <th>Productos</th>
                                    <th>Estado</th>
                                    <th>Creado por</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cargas as $carga)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($carga->fecha_carga)->format('d/m/Y H:i') }}</td>
                                    <td><i class="fas fa-user-tie"></i> {{ $carga->repartidor_nombre }}</td>
                                    <td>
                                        @foreach($carga->productos as $p)
                                            <span class="badge-producto">{{ $p['nombre'] }} x{{ $p['cantidad'] }}</span>
                                        @endforeach
                                    </td>
                                    <td><span class="badge-estado {{ $carga->estado }}">{{ ucfirst($carga->estado) }}</span></td>
                                    <td>{{ $carga->creado_por }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.input-cantidad').forEach(input => {
    input.addEventListener('input', actualizarResumen);
});

function actualizarResumen() {
    const items = [];
    document.querySelectorAll('.input-cantidad').forEach(input => {
        const val = parseInt(input.value) || 0;
        const stock = parseInt(input.dataset.stock);
        if (val > stock) {
            input.value = stock;
            return;
        }
        if (val > 0) {
            items.push(`${input.dataset.nombre}: <strong>${val}</strong> uds.`);
        }
    });

    const resumen = document.getElementById('resumen-carga');
    const lista = document.getElementById('resumen-lista');
    const btn = document.getElementById('btnCargar');

    if (items.length > 0) {
        lista.innerHTML = items.map(i => `<li>${i}</li>`).join('');
        resumen.style.display = 'block';
        btn.disabled = false;
    } else {
        resumen.style.display = 'none';
        btn.disabled = true;
    }
}
</script>

<style>
.cargas-container {
    min-height: 100vh;
    background: linear-gradient(145deg, #f1faee 0%, #f1faee 100%);
    font-family: 'Poppins', sans-serif;
    padding: 20px 0;
}
.cargas-card {
    background: white;
    border-radius: 30px;
    box-shadow: 0 20px 40px rgba(69,123,157,0.4);
    overflow: hidden;
}
.cargas-header {
    background: linear-gradient(135deg, #457b9d, #457b9d);
    color: white;
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 20px;
}
.header-icon {
    width: 60px; height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
}
.header-title h4 { margin: 0; font-weight: 700; font-size: 1.5rem; }
.header-title p  { margin: 5px 0 0; opacity: 0.9; font-size: 0.9rem; }
.cargas-body { padding: 30px; }
.form-label { font-weight: 600; color: #a8dadc; display: block; margin-bottom: 6px; }
.form-control {
    width: 100%; padding: 10px 15px;
    border: 2px solid #a8dadc; border-radius: 10px;
    font-size: 0.95rem; transition: border-color 0.2s;
}
.form-control:focus { outline: none; border-color: #457b9d; }
.cargas-table { border-collapse: separate; border-spacing: 0 8px; width: 100%; }
.cargas-table thead th {
    background: #f1faee; color: #a8dadc;
    padding: 12px 15px; font-weight: 600; border-radius: 8px;
}
.cargas-table tbody tr { background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
.cargas-table tbody td { padding: 12px 15px; vertical-align: middle; border: none; }
.producto-info-cell { display: flex; align-items: center; gap: 12px; }
.producto-thumb { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; }
.producto-thumb-placeholder {
    width: 45px; height: 45px; border-radius: 10px;
    background: #f1faee; display: flex; align-items: center;
    justify-content: center; color: #457b9d; font-size: 1.3rem;
}
.stock-badge {
    display: inline-block; padding: 4px 12px;
    border-radius: 20px; font-weight: 600; font-size: 0.85rem;
}
.stock-badge.normal { background: #d1fae5; color: #065f46; }
.stock-badge.bajo   { background: #fef3c7; color: #92400e; }
.input-cantidad {
    width: 90px; padding: 8px 10px;
    border: 2px solid #a8dadc; border-radius: 8px;
    text-align: center; font-size: 1rem; font-weight: 600;
}
.input-cantidad:focus { outline: none; border-color: #457b9d; }
.resumen-carga {
    background: #f1faee; border-radius: 12px;
    padding: 15px 20px; margin-bottom: 20px;
    border: 1px solid #a8dadc;
}
.resumen-carga h6 { color: #457b9d; font-weight: 700; margin-bottom: 8px; }
.resumen-carga ul { margin: 0; padding-left: 20px; color: #a8dadc; }
.form-actions { text-align: right; }
.btn-cargar {
    background: linear-gradient(135deg, #457b9d, #457b9d);
    color: white; border: none; padding: 12px 30px;
    border-radius: 12px; font-size: 1rem; font-weight: 600;
    cursor: pointer; transition: all 0.3s;
}
.btn-cargar:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-cargar:not(:disabled):hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(69,123,157,0.3); }
.historial h5 { color: #a8dadc; font-weight: 700; margin-bottom: 15px; }
.badge-producto {
    display: inline-block; background: #f1faee; color: #457b9d;
    padding: 3px 8px; border-radius: 8px; font-size: 0.8rem;
    margin: 2px; font-weight: 600;
}
.badge-estado { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.badge-estado.cargado    { background: #dbeafe; color: #1e40af; }
.badge-estado.en_ruta    { background: #fef3c7; color: #92400e; }
.badge-estado.completado { background: #d1fae5; color: #065f46; }
.alert-flash { display: flex; align-items: center; gap: 10px; padding: 14px 18px; border-radius: 12px; font-size: 0.92rem; font-weight: 500; margin-bottom: 20px; }
.alert-success-flash { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.alert-error-flash   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

@endsection
