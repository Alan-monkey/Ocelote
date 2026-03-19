@extends('layouts.app')
@section('content')

<div class="producto-delete-container">
    <div class="water-elements">
        <div class="water-bean bean-1"></div>
        <div class="water-bean bean-2"></div>
        <div class="water-bean bean-3"></div>
        <div class="water-bean bean-4"></div>
        <div class="water-bean bean-5"></div>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="producto-card">
                    <div class="producto-card-header delete-header">
                        <div class="header-icon"><i class="fas fa-trash-alt"></i></div>
                        <div class="header-title">
                            <h4><i class="fas fa-boxes"></i> Eliminar insumos</h4>
                            <p>Selecciona el insumo que deseas eliminar</p>
                        </div>
                        <div class="water-decoration-header">
                            <span>⚠️</span><span>📦</span><span>⚠️</span>
                        </div>
                    </div>

                    <div class="producto-card-body">
                        @if(session('success'))
                        <div class="alert-modern alert-success-modern mb-4">
                            <i class="fas fa-check-circle"></i>
                            <div class="alert-content">{{ session('success') }}</div>
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert-modern alert-error-modern mb-4">
                            <i class="fas fa-exclamation-circle"></i>
                            <div class="alert-content">{{ session('error') }}</div>
                        </div>
                        @endif

                        @if($insumos->isEmpty())
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-box-open"></i></div>
                            <h3>No hay insumos</h3>
                            <p>No se encontraron insumos para eliminar.</p>
                            <a href="{{ route('insumos.crear') }}" class="btn-empty-action">
                                <i class="fas fa-plus-circle"></i> Crear insumo
                            </a>
                        </div>
                        @else
                        <div class="search-bar-modern mb-4">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInsumo" class="form-control-modern"
                                   placeholder="Buscar insumo por nombre...">
                        </div>

                        <div class="productos-list" id="insumosList">
                            @foreach($insumos as $insumo)
                            <div class="producto-item" data-nombre="{{ strtolower($insumo->nombre) }}">
                                <form method="POST" action="{{ route('insumos.destroy') }}" class="delete-form">
                                    @csrf
                                    <input type="hidden" name="IdInsumo" value="{{ $insumo->_id }}">

                                    <div class="producto-info">
                                        <div class="producto-imagen">
                                            <div class="imagen-placeholder">
                                                <i class="fas fa-box"></i>
                                            </div>
                                        </div>
                                        <div class="producto-detalles">
                                            <h5 class="producto-nombre">{{ $insumo->nombre }}</h5>
                                            <p class="producto-descripcion">{{ Str::limit($insumo->descripcion, 60) }}</p>
                                            <span class="producto-precio">
                                                {{ number_format($insumo->cantidad, 2) }} {{ $insumo->unidad_medida }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="producto-actions">
                                        <button type="button" class="btn-delete-modern" onclick="confirmDelete(this)">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Eliminar</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            @endforeach
                        </div>

                        <div class="productos-footer">
                            <span class="productos-count">
                                <i class="fas fa-cube"></i> Total: {{ $insumos->count() }} insumos
                            </span>
                        </div>
                        @endif
                    </div>

                    <div class="producto-card-footer">
                        <div class="water-beans-footer">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación -->
<div id="confirmModal" class="modal-confirm">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <h3>¿Eliminar insumo?</h3>
        </div>
        <div class="modal-body">
            <p>Esta acción no se puede deshacer. El insumo será eliminado permanentemente.</p>
            <p class="product-name" id="modalInsumoName"></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal()">
                <i class="fas fa-times"></i> Cancelar
            </button>
            <button type="button" class="btn-confirm-delete" id="confirmDeleteBtn">
                <i class="fas fa-trash-alt"></i> Eliminar
            </button>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInsumo').addEventListener('keyup', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('.producto-item').forEach(item => {
        item.style.display = item.dataset.nombre.includes(term) ? 'flex' : 'none';
    });
});

let currentForm = null;

function confirmDelete(button) {
    currentForm = button.closest('form');
    document.getElementById('modalInsumoName').textContent = `"${currentForm.querySelector('.producto-nombre').textContent}"`;
    document.getElementById('confirmModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('confirmModal').style.display = 'none';
    currentForm = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (currentForm) currentForm.submit();
    closeModal();
});

window.onclick = function(e) {
    if (e.target == document.getElementById('confirmModal')) closeModal();
};
</script>

<style>
    .producto-delete-container { position: relative; min-height: 100vh; background: linear-gradient(145deg, #f1faee 0%, #f1faee 100%); font-family: 'Poppins', 'Segoe UI', sans-serif; padding: 20px 0; overflow-x: hidden; }
    .water-elements { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; }
    .water-bean { position: absolute; width: 15px; height: 7px; background: #457b9d; border-radius: 50%; opacity: 0.1; animation: float 20s infinite linear; transform: rotate(45deg); }
    .bean-1 { top: 15%; left: 5%; } .bean-2 { bottom: 20%; right: 5%; animation-delay: 5s; } .bean-3 { top: 40%; left: 8%; animation-delay: 8s; } .bean-4 { bottom: 30%; right: 8%; animation-delay: 12s; } .bean-5 { top: 70%; left: 3%; animation-delay: 15s; }
    @keyframes float { from { transform: translateY(0) rotate(45deg); opacity: 0.1; } to { transform: translateY(-100vh) rotate(405deg); opacity: 0; } }
    .producto-card { background: rgba(255,255,255,0.98); border-radius: 30px; box-shadow: 0 20px 40px rgba(69,123,157,0.4); position: relative; z-index: 10; overflow: hidden; animation: fadeInUp 0.8s ease; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .producto-card-header { background: linear-gradient(135deg, #457b9d 0%, #457b9d 100%); color: white; padding: 25px 30px; display: flex; align-items: center; gap: 20px; position: relative; overflow: hidden; }
    .delete-header { background: linear-gradient(135deg, #b71c1c 0%, #c62828 100%) !important; }
    .header-icon { width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
    .header-title h4 { margin: 0; font-weight: 700; font-size: 1.5rem; }
    .header-title p { margin: 5px 0 0; opacity: 0.9; font-size: 0.9rem; }
    .water-decoration-header { margin-left: auto; font-size: 1.5rem; }
    .water-decoration-header span { margin: 0 5px; animation: bounce 2s infinite; display: inline-block; }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    .producto-card-body { padding: 35px; }
    .producto-card-footer { padding: 15px; text-align: center; border-top: 2px dashed #a8dadc; }
    .water-beans-footer { display: flex; justify-content: center; gap: 10px; }
    .water-beans-footer span { width: 12px; height: 18px; background: #457b9d; border-radius: 50%; transform: rotate(45deg); animation: bounce 2s infinite; display: inline-block; opacity: 0.5; }
    .search-bar-modern { position: relative; }
    .search-bar-modern i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #457b9d; z-index: 1; }
    .search-bar-modern input { padding-left: 45px; background: white; border: 2px solid #a8dadc; border-radius: 50px; height: 50px; width: 100%; font-size: 1rem; transition: all 0.3s ease; }
    .search-bar-modern input:focus { outline: none; border-color: #457b9d; box-shadow: 0 0 0 4px rgba(69,123,157,0.1); }
    .productos-list { max-height: 500px; overflow-y: auto; padding-right: 10px; }
    .productos-list::-webkit-scrollbar { width: 8px; }
    .productos-list::-webkit-scrollbar-track { background: #f1faee; border-radius: 10px; }
    .productos-list::-webkit-scrollbar-thumb { background: #457b9d; border-radius: 10px; }
    .producto-item { background: linear-gradient(145deg, #ffffff, #faf5f0); border-radius: 20px; padding: 20px; margin-bottom: 15px; box-shadow: 0 5px 15px rgba(69,123,157,0.08); transition: all 0.3s ease; border: 1px solid rgba(69,123,157,0.1); display: flex; align-items: center; justify-content: space-between; gap: 20px; }
    .producto-item:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(69,123,157,0.4); }
    .producto-info { display: flex; align-items: center; gap: 20px; flex: 1; }
    .producto-imagen { width: 70px; height: 70px; border-radius: 15px; overflow: hidden; background: linear-gradient(145deg, #a8dadc, #a8dadc); display: flex; align-items: center; justify-content: center; }
    .imagen-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #457b9d; }
    .producto-detalles { flex: 1; }
    .producto-nombre { margin: 0 0 5px; color: #a8dadc; font-weight: 600; font-size: 1.1rem; }
    .producto-descripcion { margin: 0 0 8px; color: #8B6B4F; font-size: 0.9rem; }
    .producto-precio { display: inline-block; background: linear-gradient(145deg, #457b9d, #457b9d); color: white; padding: 5px 15px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; }
    .btn-delete-modern { background: linear-gradient(145deg, #ffebee, #ffcdd2); border: 2px solid #ef5350; color: #c62828; padding: 12px 25px; border-radius: 50px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px; font-size: 1rem; }
    .btn-delete-modern:hover { background: linear-gradient(145deg, #ffcdd2, #ef9a9a); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(198,40,40,0.3); }
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state-icon { width: 100px; height: 100px; background: linear-gradient(145deg, #a8dadc, #a8dadc); border-radius: 50px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 3rem; color: #457b9d; }
    .empty-state h3 { color: #a8dadc; font-size: 1.6rem; margin-bottom: 10px; }
    .empty-state p { color: #8B6B4F; margin-bottom: 20px; }
    .btn-empty-action { display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #457b9d, #457b9d); color: white; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
    .btn-empty-action:hover { transform: translateY(-3px); color: white; }
    .productos-footer { margin-top: 25px; padding-top: 20px; border-top: 2px dashed #a8dadc; display: flex; justify-content: flex-end; }
    .productos-count { background: linear-gradient(145deg, #457b9d, #457b9d); color: white; padding: 10px 25px; border-radius: 50px; font-weight: 500; display: inline-flex; align-items: center; gap: 10px; }
    .alert-modern { padding: 18px 20px; border-radius: 15px; display: flex; align-items: center; gap: 12px; }
    .alert-success-modern { background: linear-gradient(145deg, #d4edda, #c3e6cb); border-left: 6px solid #28a745; color: #155724; }
    .alert-error-modern { background: linear-gradient(145deg, #f8d7da, #f5c6cb); border-left: 6px solid #dc3545; color: #721c24; }
    .alert-modern i { font-size: 1.5rem; }
    .modal-confirm { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); z-index: 1000; align-items: center; justify-content: center; }
    .modal-content { background: white; border-radius: 30px; width: 90%; max-width: 400px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.3); animation: slideUp 0.3s ease; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(50px); } to { opacity: 1; transform: translateY(0); } }
    .modal-header { background: linear-gradient(135deg, #b71c1c 0%, #c62828 100%); color: white; padding: 30px; text-align: center; }
    .modal-icon { font-size: 3rem; margin-bottom: 15px; }
    .modal-header h3 { margin: 0; font-size: 1.5rem; }
    .modal-body { padding: 30px; text-align: center; }
    .modal-body p { margin: 0 0 15px; color: #a8dadc; font-size: 1rem; }
    .product-name { background: #f1faee; padding: 12px; border-radius: 12px; font-weight: 600; color: #457b9d !important; }
    .modal-footer { padding: 20px 30px; display: flex; gap: 15px; justify-content: center; border-top: 2px dashed #a8dadc; }
    .btn-cancel { background: linear-gradient(145deg, #f5f5f5, #e0e0e0); border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; color: #666; cursor: pointer; transition: all 0.3s ease; flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .btn-cancel:hover { background: linear-gradient(145deg, #e0e0e0, #d5d5d5); transform: translateY(-2px); }
    .btn-confirm-delete { background: linear-gradient(145deg, #c62828, #b71c1c); border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; color: white; cursor: pointer; transition: all 0.3s ease; flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 5px 15px rgba(198,40,40,0.4); }
    .btn-confirm-delete:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(198,40,40,0.5); }
    @media (max-width: 768px) {
        .producto-card-header { flex-direction: column; text-align: center; padding: 20px; }
        .water-decoration-header { margin: 0 auto; }
        .producto-card-body { padding: 25px; }
        .producto-item { flex-direction: column; text-align: center; }
        .producto-info { flex-direction: column; }
        .producto-actions { width: 100%; }
        .btn-delete-modern { width: 100%; justify-content: center; }
        .modal-footer { flex-direction: column; }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endsection
