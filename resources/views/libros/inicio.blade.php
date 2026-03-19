@extends('layouts.app')
@section('content')

<div class="aqua-master">
    <!-- Hero Section -->
    <div class="hero-epic">
        <div class="hero-bg-pattern"></div>
        <div class="container-fluid px-4 px-lg-5">
            <div class="hero-flex-row">
                <div class="hero-text-col">
                    @if ($user)
                    <div class="welcome-chip">
                        <span class="chip-glow"></span>
                        <i class="fas fa-crown me-2"></i> Bienvenido de vuelta
                    </div>
                    <h1 class="hero-title">{{ $user->nombre }}</h1>
                    <div class="hero-role-badge">
                        <i class="fas fa-id-card me-2"></i>
                        {{ $user->user_tipo == '0' ? 'Administrador' : 'Repartidor' }}
                    </div>
                    @else
                    <div class="welcome-chip">
                        <i class="fas fa-tint me-2"></i> Invitado
                    </div>
                    <h1 class="hero-title">Bienvenido a AquaPura</h1>
                    @endif
                    <p class="hero-description">
                        La plataforma definitiva para gestionar tu purificadora de agua.
                        Control total de inventario, pedidos y entregas en tiempo real.
                    </p>
                    <div class="hero-cta-group">
                        <button class="cta-primary">
                            <i class="fas fa-rocket me-2"></i> Comenzar ahora
                        </button>
                        <button class="cta-secondary">
                            <i class="fas fa-play-circle me-2"></i> Ver demo
                        </button>
                    </div>
                </div>
                <div class="hero-visual-col">
                    <div class="aqua-showcase">
                        <div class="floating-card card-1">
                            <i class="fas fa-chart-line"></i>
                            <span>+45% ventas</span>
                        </div>
                        <div class="floating-card card-2">
                            <i class="fas fa-users"></i>
                            <span>128 clientes</span>
                        </div>
                        <div class="floating-card card-3">
                            <i class="fas fa-clock"></i>
                            <span>tiempo real</span>
                        </div>
                        <div class="main-drop">
                            <div class="steam-animation"></div>
                            <i class="fas fa-tint"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-bottom-wave">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white" />
            </svg>
        </div>
    </div>

    <!-- Métricas -->
    <div class="metrics-section">
        <div class="container">
            <div class="metrics-grid">
                <div class="metric-item">
                    <div class="metric-value">150+</div>
                    <div class="metric-label">Clientes activos</div>
                </div>
                <div class="metric-item">
                    <div class="metric-value">12k</div>
                    <div class="metric-label">Pedidos gestionados</div>
                </div>
                <div class="metric-item">
                    <div class="metric-value">99.9%</div>
                    <div class="metric-label">Uptime garantizado</div>
                </div>
                <div class="metric-item">
                    <div class="metric-value">24/7</div>
                    <div class="metric-label">Soporte técnico</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="features-premium">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Todo lo que necesitas</span>
                <h2 class="section-title-modern">Gestiona tu purificadora <span class="text-gradient">como un experto</span></h2>
                <p class="section-subtitle-modern">Herramientas profesionales para el negocio del agua</p>
            </div>
            <div class="features-grid-premium">
                <div class="feature-card-premium">
                    <div class="card-icon"><i class="fas fa-truck"></i></div>
                    <h3>Gestión de Entregas</h3>
                    <p>Asigna cargas a repartidores y rastrea cada entrega en tiempo real.</p>
                    <div class="card-stats"><span><i class="fas fa-bolt"></i> Rutas optimizadas</span></div>
                </div>
                <div class="feature-card-premium">
                    <div class="card-icon"><i class="fas fa-warehouse"></i></div>
                    <h3>Control de Icard-premium">
                    <div class="card-icon"><i class="fas fa-warehouse"></i></div>
                    <h3>Control de Inventario</h3>
                    <p>Monitorea stock, alertas de mínimos y gestión de insumos automática.</p>
                    <div class="card-stats"><span><i class="fas fa-check"></i> Alertas en tiempo real</span></div>
                </div>
                <div class="feature-card-premium">
                    <div class="card-icon"><i class="fas fa-chart-pie"></i></div>
                    <h3>Analytics Avanzado</h3>
                    <p>Reportes de ventas, predicción de demanda y análisis de tendencias.</p>
                    <div class="card-stats"><span><i class="fas fa-chart-line"></i> +35% eficiencia</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Showcase -->
    <div class="showcase-moderno">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="showcase-text">
                        <span class="showcase-tag">Interfaz moderna</span>
                        <h2>Diseñado para <span class="text-gradient">resultados</span></h2>
                        <p>Paneles intuitivos, visualización de datos en tiempo real y una experiencia fluida en todos tus dispositivos.</p>
                        <ul class="showcase-list">
                            <li><i class="fas fa-check-circle"></i> Dashboard personalizable</li>
                            <li><i class="fas fa-check-circle"></i> Gestión de rutas y repartidores</li>
                            <li><i class="fas fa-check-circle"></i> Actualizaciones en vivo</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center">
                    <div class="showcase-grid">
                        <div class="showcase-item large">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" alt="Dashboard">
                            <div class="showcase-overlay"><span>Panel principal</span></div>
                        </div>
                        <div class="showcase-item small">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1115&q=80" alt="Analytics">
                            <div class="showcase-overlay"><span>Analytics</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Final -->
    <div class="cta-final">
        <div class="container">
            <div class="cta-card">
                <h2>¿Listo para optimizar tu purificadora?</h2>
                <p>Únete a cientos de negocios que ya confían en AquaPura</p>
            </div>
        </div>
    </div>
</div>

<style>
    .aqua-master {
        background: #f1faee;
        overflow-x: hidden;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
    }

    /* Hero */
    .hero-epic {
        position: relative;
        background: linear-gradient(145deg, #1d3557 0%, #457b9d 100%);
        color: white;
        overflow: hidden;
        margin: 0;
        width: 100%;
    }

    .hero-inner {
        width: 100%;
    }

    .hero-flex-row {
        display: flex;
        flex-direction: row;
        align-items: center;
        min-height: 100vh;
        width: 100%;
    }

    .hero-text-col {
        flex: 1;
        padding-left: 3rem !important;
        padding-top: 4rem;
        padding-bottom: 4rem;
    }

    .hero-visual-col {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 4rem;
        padding-bottom: 4rem;
    }

    @media (max-width: 768px) {
        .hero-flex-row { flex-direction: column; }
        .hero-text-col { padding-left: 1.5rem !important; }
        .hero-visual-col { padding-top: 0; }
    }

    .min-vh-80 { min-height: 80vh; }
    .hero-bg-pattern {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-image:
            radial-gradient(circle at 30% 40%, rgba(168,218,220,0.15) 0%, transparent 30%),
            radial-gradient(circle at 70% 60%, rgba(230,57,70,0.1) 0%, transparent 35%);
        pointer-events: none;
    }

    .welcome-chip {
        display: inline-flex;
        align-items: center;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1.5rem;
        border-radius: 40px;
        font-size: 0.95rem;
        border: 1px solid rgba(168,218,220,0.4);
        margin-bottom: 1.5rem;
        position: relative;
    }

    .chip-glow {
        position: absolute;
        width: 100%; height: 100%;
        background: radial-gradient(circle at center, rgba(168,218,220,0.3) 0%, transparent 70%);
        filter: blur(10px);
        top: 0; left: 0;
    }

    .hero-title {
        font-size: clamp(2rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        background: linear-gradient(to right, #fff, #a8dadc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 1rem;
    }

    .hero-role-badge {
        background: rgba(168,218,220,0.2);
        backdrop-filter: blur(8px);
        padding: 0.75rem 2rem;
        border-radius: 60px;
        display: inline-block;
        border: 1px solid rgba(168,218,220,0.4);
        margin-bottom: 2rem;
    }

    .hero-description {
        font-size: 1.15rem;
        line-height: 1.7;
        opacity: 0.9;
        max-width: 500px;
        margin-bottom: 2.5rem;
    }

    .hero-cta-group {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .cta-primary {
        background: #e63946;
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.05rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px -5px rgba(230,57,70,0.4);
        cursor: pointer;
    }

    .cta-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 30px -5px rgba(230,57,70,0.5);
    }

    .cta-secondary {
        background: transparent;
        border: 2px solid rgba(255,255,255,0.4);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        transition: 0.3s;
        cursor: pointer;
    }

    .cta-secondary:hover {
        border-color: #a8dadc;
        background: rgba(255,255,255,0.08);
    }

    /* Aqua Showcase */
    .hero-visual-col {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 4rem;
        padding-bottom: 4rem;
    }

    .aqua-showcase {
        position: relative;
        width: 380px;
        height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-drop {
        width: 150px;
        height: 150px;
        background: linear-gradient(145deg, #a8dadc, #457b9d);
        border-radius: 50% 50% 40% 40%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        color: white;
        box-shadow: 0 20px 35px rgba(0,0,0,0.3), inset 0 -5px 10px rgba(0,0,0,0.15);
        position: relative;
        animation: float-main 6s ease-in-out infinite;
        z-index: 1;
        flex-shrink: 0;
    }

    .steam-animation {
        position: absolute;
        top: -25px; left: 50%;
        transform: translateX(-50%);
        width: 18px; height: 18px;
        background: rgba(255,255,255,0.5);
        border-radius: 50%;
        filter: blur(6px);
        animation: steam-rise 3s infinite;
    }

    .floating-card {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(8px);
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        border: 1px solid rgba(168,218,220,0.4);
        color: #1d3557;
        font-weight: 600;
        font-size: 0.85rem;
        white-space: nowrap;
        position: absolute;
        animation: float 4s ease-in-out infinite;
    }

    .card-1 { top: 30px;   left: 0;   animation-delay: 0s; }
    .card-2 { top: 30px;   right: 0;  animation-delay: 1s; }
    .card-3 { bottom: 30px; left: 50%; transform: translateX(-50%); animation-delay: 2s; }

    .floating-card i { color: #457b9d; }

    /* Wave */
    .hero-bottom-wave { line-height: 0; }
    .hero-bottom-wave svg { display: block; width: 100%; }

    /* Metrics */
    .metrics-section {
        padding: 3rem 0;
        background: white;
    }

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
        text-align: center;
    }

    .metric-value {
        font-size: 2.8rem;
        font-weight: 800;
        color: #457b9d;
        line-height: 1.2;
    }

    .metric-label {
        color: #1d3557;
        font-weight: 500;
        letter-spacing: 0.5px;
        margin-top: 0.3rem;
    }

    /* Features */
    .features-premium {
        padding: 5rem 0;
        background: #f1faee;
    }

    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-tag {
        background: rgba(69,123,157,0.1);
        color: #457b9d;
        padding: 0.3rem 1.2rem;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .section-title-modern {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1d3557;
        margin-bottom: 0.5rem;
    }

    .section-subtitle-modern {
        color: #457b9d;
        font-size: 1.05rem;
    }

    .text-gradient {
        background: linear-gradient(135deg, #457b9d, #e63946);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .features-grid-premium {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        max-width: 1100px;
        margin: 0 auto;
    }

    .feature-card-premium {
        background: white;
        padding: 2.5rem 2rem;
        border-radius: 30px;
        box-shadow: 0 10px 30px rgba(69,123,157,0.12);
        transition: 0.3s ease;
        border: 1px solid rgba(168,218,220,0.3);
    }

    .feature-card-premium:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(69,123,157,0.2);
    }

    .card-icon {
        font-size: 2.5rem;
        color: #e63946;
        margin-bottom: 1.2rem;
    }

    .feature-card-premium h3 {
        color: #1d3557;
        font-weight: 700;
        margin-bottom: 0.8rem;
    }

    .feature-card-premium p {
        color: #457b9d;
        line-height: 1.6;
    }

    .card-stats {
        margin-top: 1.2rem;
        padding-top: 1rem;
        border-top: 1px solid #a8dadc;
        color: #457b9d;
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Showcase */
    .showcase-moderno {
        padding: 5rem 0;
        background: white;
    }

    .showcase-tag {
        background: rgba(69,123,157,0.1);
        color: #457b9d;
        padding: 0.3rem 1.2rem;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .showcase-text h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: #1d3557;
        margin-bottom: 1rem;
    }

    .showcase-text p {
        color: #457b9d;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }

    .showcase-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .showcase-list li {
        color: #1d3557;
        padding: 0.4rem 0;
        font-weight: 500;
    }

    .showcase-list li i {
        color: #e63946;
        margin-right: 0.6rem;
    }

    .showcase-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        align-items: stretch;
        width: 100%;
        max-width: 620px;
        padding: 0 2rem;
    }

    .showcase-item {
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .showcase-item img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        object-position: center;
        transition: 0.5s;
        display: block;
    }

    .showcase-item:hover img { transform: scale(1.05); }

    .showcase-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: linear-gradient(to top, rgba(29,53,87,0.8), transparent);
        color: white;
        padding: 1.5rem 1rem 0.8rem;
        font-weight: 600;
    }

    /* CTA Final */
    .cta-final {
        padding: 4rem 0;
        background: #f1faee;
    }

    .cta-card {
        background: linear-gradient(135deg, #1d3557 0%, #457b9d 100%);
        color: white;
        padding: 4rem 2rem;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 20px 40px rgba(69,123,157,0.3);
    }

    .cta-card h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.8rem;
    }

    .cta-card p {
        opacity: 0.85;
        font-size: 1.05rem;
    }

    /* Animaciones */
    @keyframes float-main {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @keyframes steam-rise {
        0% { opacity: 0; transform: translateX(-50%) scale(0.5); }
        50% { opacity: 0.8; transform: translateX(-50%) translateY(-20px) scale(1); }
        100% { opacity: 0; transform: translateX(-50%) translateY(-40px) scale(1.5); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    @media (max-width: 992px) {
        .aqua-showcase { height: 260px; }
        .card-1 { top: 10px; left: 5%; }
        .card-2 { top: 10px; right: 5%; }
        .metrics-grid { grid-template-columns: repeat(2, 1fr); }
        .features-grid-premium { grid-template-columns: 1fr; }
        .showcase-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 576px) {
        .hero-cta-group { justify-content: center; }
        .metrics-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .cta-card { border-radius: 20px; padding: 2.5rem 1.5rem; }
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
