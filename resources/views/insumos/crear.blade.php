@extends('layouts.app')
@section('content')

<div class="producto-create-container">
    <div class="water-elements">
        <div class="water-bean bean-1"></div>
        <div class="water-bean bean-2"></div>
        <div class="water-bean bean-3"></div>
        <div class="water-bean bean-4"></div>
        <div class="water-bean bean-5"></div>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="producto-card">
                    <div class="producto-card-header">
                        <div class="header-icon"><i class="fas fa-plus-circle"></i></div>
                        <div class="header-title">
                            <h4><i class="fas fa-boxes"></i> Añadir insumo</h4>
                            <p>Registra un nuevo insumo en el sistema</p>
                        </div>
                        <div class="water-decoration-header">
                            <span>📦</span><span>✨</span><span>📦</span>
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

                        @if($errors->any())
                        <div class="alert-modern alert-error-modern mb-4">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div class="alert-content">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('insumos.store') }}">
                            @csrf

                            <div class="form-group-modern">
                                <label class="form-label-modern">
                                    <i class="fas fa-tag"></i> Nombre del insumo
                                </label>
                                <div class="input-wrapper-modern">
                                    <input type="text" name="nombre" class="form-control-modern"
                                           placeholder="Ej: Azúcar" value="{{ old('nombre') }}" required>
                                    <span class="focus-border"></span>
                                </div>
                            </div>

                            <div class="form-group-modern">
                                <label class="form-label-modern">
                                    <i class="fas fa-pencil-alt"></i> Descripción
                                </label>
                                <div class="input-wrapper-modern">
                                    <textarea name="descripcion" class="form-control-modern"
                                              placeholder="Describe el insumo..." required rows="3">{{ old('descripcion') }}</textarea>
                                    <span class="focus-border"></span>
                                </div>
                            </div>

                            <div class="form-group-modern">
                                <label class="form-label-modern">
                                    <i class="fas fa-ruler"></i> Unidad de medida
                                </label>
                                <div class="input-wrapper-modern">
                                    <input type="text" name="unidad_medida" class="form-control-modern"
                                           placeholder="Ej: kg, litros, piezas" value="{{ old('unidad_medida') }}" required>
                                    <span class="focus-border"></span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">
                                            <i class="fas fa-boxes"></i> Cantidad inicial
                                        </label>
                                        <div class="input-wrapper-modern">
                                            <input type="number" step="0.01" name="cantidad" class="form-control-modern"
                                                   placeholder="0" min="0" value="{{ old('cantidad', 0) }}" required>
                                            <span class="focus-border"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-modern">
                                        <label class="form-label-modern">
                                            <i class="fas fa-exclamation-triangle"></i> Cantidad mínima
                                        </label>
                                        <div class="input-wrapper-modern">
                                            <input type="number" step="0.01" name="cantidad_minima" class="form-control-modern"
                                                   placeholder="0" min="0" value="{{ old('cantidad_minima', 5) }}" required>
                                            <span class="focus-border"></span>
                                        </div>
                                        <small class="form-text-modern">
                                            <i class="fas fa-info-circle"></i> Alerta cuando baje de esta cantidad
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit-modern">
                                <i class="fas fa-save"></i> Guardar insumo
                                <span class="btn-overlay"></span>
                            </button>
                        </form>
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

<style>
    .producto-create-container {
        position: relative;
        min-height: 100vh;
        background: linear-gradient(145deg, #f1faee 0%, #f1faee 100%);
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        padding: 20px 0;
        overflow-x: hidden;
    }
    .water-elements { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; }
    .water-bean { position: absolute; width: 15px; height: 7px; background: #457b9d; border-radius: 50%; opacity: 0.1; animation: float 20s infinite linear; transform: rotate(45deg); }
    .bean-1 { top: 15%; left: 5%; animation-delay: 0s; }
    .bean-2 { bottom: 20%; right: 5%; animation-delay: 5s; }
    .bean-3 { top: 40%; left: 8%; animation-delay: 8s; }
    .bean-4 { bottom: 30%; right: 8%; animation-delay: 12s; }
    .bean-5 { top: 70%; left: 3%; animation-delay: 15s; }
    @keyframes float { from { transform: translateY(0) rotate(45deg); opacity: 0.1; } to { transform: translateY(-100vh) rotate(405deg); opacity: 0; } }
    .producto-card { background: rgba(255,255,255,0.98); border-radius: 30px; box-shadow: 0 20px 40px rgba(69,123,157,0.4); position: relative; z-index: 10; overflow: hidden; animation: fadeInUp 0.8s ease; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .producto-card-header { background: linear-gradient(135deg, #457b9d 0%, #457b9d 100%); color: white; padding: 25px 30px; display: flex; align-items: center; gap: 20px; position: relative; overflow: hidden; }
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
    .form-group-modern { margin-bottom: 25px; }
    .form-label-modern { display: block; margin-bottom: 10px; color: #a8dadc; font-weight: 600; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-label-modern i { margin-right: 8px; color: #457b9d; }
    .input-wrapper-modern { position: relative; }
    .form-control-modern { width: 100%; padding: 14px 20px; border: 2px solid #a8dadc; border-radius: 15px; font-size: 1rem; transition: all 0.3s ease; background: white; color: #a8dadc; }
    .form-control-modern:focus { outline: none; border-color: #457b9d; box-shadow: 0 0 0 4px rgba(69,123,157,0.1); }
    textarea.form-control-modern { min-height: 100px; resize: vertical; }
    .focus-border { position: absolute; bottom: 0; left: 50%; width: 0; height: 3px; background: linear-gradient(90deg, #457b9d, #a8dadc); transition: all 0.3s ease; transform: translateX(-50%); border-radius: 3px; }
    .form-control-modern:focus ~ .focus-border { width: 100%; }
    .form-text-modern { display: flex; align-items: center; gap: 5px; margin-top: 8px; color: #a8dadc; font-size: 0.85rem; }
    .row { display: flex; flex-wrap: wrap; margin: 0 -10px 15px; }
    .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 10px; }
    @media (max-width: 768px) { .col-md-6 { flex: 0 0 100%; max-width: 100%; } }
    .btn-submit-modern { background: linear-gradient(135deg, #457b9d 0%, #457b9d 100%); color: white; border: none; border-radius: 15px; padding: 16px 30px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; width: 100%; text-transform: uppercase; box-shadow: 0 8px 20px rgba(69,123,157,0.3); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-submit-modern:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(69,123,157,0.4); }
    .btn-overlay { position: absolute; top: 50%; left: 50%; width: 0; height: 0; border-radius: 50%; background: rgba(255,255,255,0.3); transform: translate(-50%,-50%); transition: width 0.5s, height 0.5s; }
    .btn-submit-modern:hover .btn-overlay { width: 300px; height: 300px; }
    .alert-modern { padding: 18px 20px; border-radius: 15px; display: flex; align-items: center; gap: 12px; margin-bottom: 1rem; }
    .alert-success-modern { background: linear-gradient(145deg, #d4edda, #c3e6cb); border-left: 6px solid #28a745; color: #155724; }
    .alert-error-modern { background: linear-gradient(145deg, #f8d7da, #f5c6cb); border-left: 6px solid #dc3545; color: #721c24; }
    .alert-modern i { font-size: 1.5rem; }
    input[type=number].form-control-modern { -moz-appearance: textfield; }
    input[type=number].form-control-modern::-webkit-outer-spin-button,
    input[type=number].form-control-modern::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endsection
