@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header con efecto neón -->
    <div class="text-center mb-5 p-4 rounded-4" style="background: rgba(111, 66, 193, 0.1); border: 1px solid rgba(111, 66, 193, 0.3); box-shadow: 0 0 15px rgba(111, 66, 193, 0.2);">
        <h1 class="display-4 fw-bold text-white mb-3" style="text-shadow: 0 0 10px rgba(255,255,255,0.3);">
            <i class="fas fa-users me-2"></i> PLANTILLA DE JUGADORES
        </h1>
        <p class="lead text-white-50 mb-0">Gestión completa del roster de jugadores</p>
    </div>

    <!-- Controles superiores -->
    <div class="d-flex justify-content-between align-items-center mb-4 px-3">
        <div class="search-box" style="width: 300px;">
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-white border-0"><i class="fas fa-search text-purple"></i></span>
                <input type="text" class="form-control border-0" placeholder="Buscar jugadores..." id="playerSearch" style="height: 50px;">
            </div>
        </div>
        <a href="{{ route('players.create') }}" class="btn btn-lg btn-purple-neon rounded-pill px-4 shadow" style="height: 50px;">
            <i class="fas fa-plus-circle me-2"></i> NUEVO JUGADOR
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4 mx-3 shadow" role="alert" style="border-left: 5px solid #28a745;">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x me-3"></i>
                <div>
                    <h5 class="mb-0">¡Operación exitosa!</h5>
                    <p class="mb-0">{{ session('success') }}</p>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Grid de tarjetas -->
    <div class="row g-4 px-3" id="playersGrid">
        @forelse($players as $player)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card player-card h-100 shadow border-0 overflow-hidden" style="transform-style: preserve-3d;">
                <div class="card-header position-relative p-0" style="height: 180px; overflow: hidden;">
                    @if($player->photo)
                        <img src="{{ Storage::url($player->photo) }}" class="img-fluid w-100 h-100" style="object-fit: cover; filter: brightness(0.8);">
                    @else
                        <div class="w-100 h-100" style="background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%);"></div>
                    @endif
                    <div class="player-number position-absolute" style="top: 15px; right: 15px;">
                        <span class="badge rounded-pill bg-white text-purple fw-bold fs-5 shadow">#{{ $player->number ?? '--' }}</span>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                        <h5 class="text-white mb-0">{{ $player->name }}</h5>
                        @if($player->team)
                        <div class="d-flex align-items-center">
                            <span class="team-badge me-2" style="background-color: {{ $player->team->color ?? '#6f42c1' }};"></span>
                            <small class="text-white">{{ $player->team->name }}</small>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="player-stats d-flex justify-content-around text-center py-3">
                        <div class="px-2">
                            <div class="stat-value text-success fw-bold">{{ $player->goals }}</div>
                            <div class="stat-label text-muted small">GOLES</div>
                        </div>
                        <div class="px-2">
                            <div class="stat-value text-info fw-bold">{{ $player->assists }}</div>
                            <div class="stat-label text-muted small">ASIST.</div>
                        </div>
                        <div class="px-2">
                            <div class="stat-value text-warning fw-bold">{{ $player->yellow_cards }}</div>
                            <div class="stat-label text-muted small">AMAR.</div>
                        </div>
                        <div class="px-2">
                            <div class="stat-value text-danger fw-bold">{{ $player->red_cards }}</div>
                            <div class="stat-label text-muted small">ROJAS</div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-0 p-3">
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('players.show', $player) }}" class="btn btn-action btn-primary rounded-circle mx-2 shadow" 
                           data-bs-toggle="tooltip" title="Ver detalle">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('players.edit', $player) }}" class="btn btn-action btn-warning rounded-circle mx-2 shadow" 
                           data-bs-toggle="tooltip" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('players.destroy', $player) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-action btn-danger rounded-circle mx-2 shadow" 
                                    data-bs-toggle="tooltip" title="Eliminar"
                                    onclick="return confirm('¿Estás seguro de eliminar este jugador?')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Efecto hover -->
                <div class="card-hover-effect"></div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow border-0" style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                <div class="card-body text-center py-5">
                    <div class="empty-state-icon mb-4">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h4 class="text-white mb-3">No hay jugadores registrados</h4>
                    <p class="text-white-50 mb-4">Comienza agregando nuevos jugadores a tu plantilla</p>
                    <a href="{{ route('players.create') }}" class="btn btn-purple-neon px-4 py-2">
                        <i class="fas fa-plus me-2"></i> AGREGAR PRIMER JUGADOR
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if($players->hasPages())
    <div class="d-flex justify-content-center mt-5">
        <div class="pagination-container shadow">
            {{ $players->links() }}
        </div>
    </div>
    @endif
</div>

<style>
    :root {
        --purple-primary: #6f42c1;
        --purple-secondary: #8e44ad;
        --purple-light: rgba(111, 66, 193, 0.1);
        --purple-dark: #5e35b1;
    }
    
    body {
        background-color: #f8f9fa;
        background-image: linear-gradient(135deg, rgba(111, 66, 193, 0.03) 0%, rgba(142, 68, 173, 0.03) 100%);
    }
    
    /* Efecto neón */
    .btn-purple-neon {
        background: linear-gradient(to right, var(--purple-primary), var(--purple-secondary));
        color: white;
        border: none;
        position: relative;
        overflow: hidden;
        z-index: 1;
        transition: all 0.3s ease;
    }
    
    .btn-purple-neon:hover {
        color: white;
        box-shadow: 0 0 10px rgba(111, 66, 193, 0.7), 0 0 20px rgba(111, 66, 193, 0.5);
        transform: translateY(-2px);
    }
    
    .btn-purple-neon::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: 0.5s;
        z-index: -1;
    }
    
    .btn-purple-neon:hover::before {
        left: 100%;
    }
    
    /* Tarjeta de jugador */
    .player-card {
        border-radius: 15px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        position: relative;
        overflow: visible;
        border: none;
    }
    
    .player-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 30px rgba(111, 66, 193, 0.3) !important;
    }
    
    .player-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 15px;
        background: linear-gradient(135deg, rgba(111, 66, 193, 0.1) 0%, rgba(142, 68, 173, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: -1;
    }
    
    .player-card:hover::after {
        opacity: 1;
    }
    
    /* Efecto hover avanzado */
    .card-hover-effect {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at center, rgba(111, 66, 193, 0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none;
    }
    
    .player-card:hover .card-hover-effect {
        opacity: 1;
    }
    
    /* Botones de acción */
    .btn-action {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn-action:hover {
        transform: translateY(-3px) scale(1.1);
    }
    
    /* Badge de equipo */
    .team-badge {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }
    
    /* Estadísticas */
    .player-stats {
        background: rgba(111, 66, 193, 0.03);
        border-top: 1px solid rgba(0,0,0,0.05);
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    
    .stat-value {
        font-weight: bold;
        font-size: 1.2rem;
        line-height: 1;
    }
    
    .stat-label {
        font-size: 0.65rem;
        color: #6c757d;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    
    /* Estado vacío */
    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(111, 66, 193, 0.1);
        border-radius: 50%;
        color: var(--purple-primary);
        font-size: 2rem;
    }
    
    /* Paginación */
    .pagination-container .pagination {
        background: white;
        border-radius: 50px;
        padding: 5px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .pagination-container .page-item.active .page-link {
        background: linear-gradient(to right, var(--purple-primary), var(--purple-secondary));
        border-color: transparent;
    }
    
    .pagination-container .page-link {
        border: none;
        color: var(--purple-primary);
        margin: 0 5px;
        border-radius: 50% !important;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Responsive */
    @media (max-width: 767.98px) {
        .player-card {
            max-width: 100%;
        }
        
        .search-box {
            width: 100% !important;
        }
    }
</style>

<script>
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                animation: true,
                placement: 'top'
            });
        });
        
        // Búsqueda de jugadores
        document.getElementById('playerSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const cards = document.querySelectorAll('.player-card');
            
            cards.forEach(card => {
                const playerName = card.querySelector('h5').textContent.toLowerCase();
                const teamName = card.querySelector('.team-badge + small') ? 
                                card.querySelector('.team-badge + small').textContent.toLowerCase() : '';
                const playerNumber = card.querySelector('.player-number').textContent.toLowerCase();
                
                if (playerName.includes(searchTerm) || teamName.includes(searchTerm) || playerNumber.includes(searchTerm)) {
                    card.closest('.col').style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.closest('.col').style.display = 'none';
                    }, 300);
                }
            });
        });
        
        // Efecto de aparición inicial
        const cards = document.querySelectorAll('.player-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>

<script>
    // Efecto de aparición para las tarjetas
    document.querySelectorAll('.player-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });
</script>
@endsection