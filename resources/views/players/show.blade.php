@extends('layouts.app')

@section('content')
<div class="container py-3 py-md-4">
    <!-- Header con efecto gradiente -->
    <div class="text-center mb-4 mb-md-5 p-3 p-md-4 rounded-3" style="background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%);">
        <h1 class="display-6 display-md-5 fw-bold text-white mb-2 mb-md-3">
            <i class="fas fa-user-circle me-2"></i> DETALLE DEL JUGADOR
        </h1>
        <p class="lead text-white-50 mb-0">Información completa del jugador</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="row g-0 flex-column-reverse flex-md-row">
                    <!-- Columna derecha - Información -->
                    <div class="col-md-7">
                        <div class="card-body p-3 p-md-4 p-lg-5">
                            <div class="d-flex justify-content-between align-items-start mb-3 mb-md-4">
                                <div>
                                    <h2 class="text-purple fw-bold mb-1 fs-4 fs-md-3">{{ $player->name }}</h2>
                                    <div class="d-flex align-items-center mb-2 mb-md-3">
                                        @if($player->team)
                                        <span class="team-badge me-2" style="background-color: {{ $player->team->color ?? '#6f42c1' }};"></span>
                                        <h5 class="mb-0 fs-6 fs-md-5">{{ $player->team->name }}</h5>
                                        @else
                                        <span class="text-muted">Sin equipo asignado</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-outline-purple rounded-circle btn-sm" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="{{ route('players.edit', $player->id) }}"><i class="fas fa-edit me-2"></i>Editar</a></li>
                                        <li>
                                            <form action="{{ route('players.destroy', $player->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('¿Estás seguro de eliminar este jugador?')">
                                                    <i class="fas fa-trash-alt me-2"></i>Eliminar
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <hr class="my-3 my-md-4">

                            <div class="row">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="info-card h-100">
                                        <h5 class="text-purple mb-2 mb-md-3 fs-5"><i class="fas fa-info-circle me-2"></i>Información Básica</h5>
                                        <div class="d-flex mb-2">
                                            <span class="text-muted me-2 me-md-3" style="min-width: 80px;">Número:</span>
                                            <span class="fw-bold">{{ $player->number }}</span>
                                        </div>
                                        <div class="d-flex mb-2">
                                            <span class="text-muted me-2 me-md-3" style="min-width: 80px;">Equipo:</span>
                                            <span class="fw-bold">{{ $player->team->name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex">
                                            <span class="text-muted me-2 me-md-3" style="min-width: 80px;">Registrado:</span>
                                            <span class="fw-bold">{{ $player->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-card h-100">
                                        <h5 class="text-purple mb-2 mb-md-3 fs-5"><i class="fas fa-chart-bar me-2"></i>Estadísticas</h5>
                                        <div class="stats-grid">
                                            <div class="stat-item bg-success-light">
                                                <div class="stat-value">{{ $player->goals }}</div>
                                                <div class="stat-label">Goles</div>
                                            </div>
                                            <div class="stat-item bg-info-light">
                                                <div class="stat-value">{{ $player->assists }}</div>
                                                <div class="stat-label">Asistencias</div>
                                            </div>
                                            <div class="stat-item bg-warning-light">
                                                <div class="stat-value">{{ $player->yellow_cards }}</div>
                                                <div class="stat-label">Amarillas</div>
                                            </div>
                                            <div class="stat-item bg-danger-light">
                                                <div class="stat-value">{{ $player->red_cards }}</div>
                                                <div class="stat-label">Rojas</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-md-row justify-content-between mt-4">
                                <a href="{{ route('players.index') }}" class="btn btn-outline-purple px-3 px-md-4 mb-2 mb-md-0">
                                    <i class="fas fa-arrow-left me-2"></i> Volver
                                </a>
                                <a href="{{ route('players.edit', $player->id) }}" class="btn btn-purple-gradient px-3 px-md-4">
                                    <i class="fas fa-edit me-2"></i> Editar
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Columna izquierda - Foto -->
                    <div class="col-md-5 position-relative">
                        @if($player->photo)
                        <img src="{{ Storage::url($player->photo) }}" class="img-fluid w-100" style="object-fit: cover; min-height: 300px; max-height: 400px;">
                        @else
                        <div class="d-flex align-items-center justify-content-center h-100 bg-light-purple" style="min-height: 300px;">
                            <div class="text-center p-3 p-md-4">
                                <i class="fas fa-user fa-4x fa-md-5x text-white mb-2 mb-md-3"></i>
                                <h4 class="text-white fs-5 fs-md-4">Sin foto disponible</h4>
                            </div>
                        </div>
                        @endif
                        <div class="player-number-badge">
                            <span class="badge rounded-pill bg-white text-purple fw-bold fs-4 fs-md-3 shadow">#{{ $player->number }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --purple-primary: #6f42c1;
        --purple-secondary: #8e44ad;
    }
    
    .bg-light-purple {
        background-color: var(--purple-primary);
    }
    
    .text-purple {
        color: var(--purple-primary);
    }
    
    .btn-purple-gradient {
        background: linear-gradient(to right, var(--purple-primary), var(--purple-secondary));
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-purple-gradient:hover {
        background: linear-gradient(to right, #5e35b1, #7d3c98);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(111, 66, 193, 0.3);
    }
    
    .btn-outline-purple {
        border: 1px solid var(--purple-primary);
        color: var(--purple-primary);
        transition: all 0.3s ease;
    }
    
    .btn-outline-purple:hover {
        background: var(--purple-primary);
        color: white;
    }
    
    .player-number-badge {
        position: absolute;
        top: 15px;
        right: 15px;
    }
    
    .team-badge {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 3px rgba(0,0,0,0.2);
    }
    
    .info-card {
        background: rgba(255, 255, 255, 0.7);
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }
    
    .stat-item {
        padding: 10px;
        border-radius: 6px;
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .stat-item:hover {
        transform: translateY(-3px);
    }
    
    .stat-value {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 3px;
    }
    
    .stat-label {
        font-size: 0.7rem;
        color: #6c757d;
    }
    
    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1);
        color: #28a745;
    }
    
    .bg-info-light {
        background-color: rgba(23, 162, 184, 0.1);
        color: #17a2b8;
    }
    
    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }
    
    .bg-danger-light {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        border-radius: 8px;
        font-size: 0.9rem;
    }
    
    .dropdown-item {
        padding: 6px 12px;
        transition: all 0.3s ease;
    }
    
    .dropdown-item:hover {
        background-color: rgba(111, 66, 193, 0.1);
        color: var(--purple-primary);
    }
    
    @media (max-width: 767.98px) {
        .card-body {
            padding: 1.5rem !important;
        }
        
        .player-number-badge .badge {
            font-size: 1.1rem !important;
            padding: 0.35em 0.65em;
        }
        
        .info-card {
            padding: 1rem;
        }
        
        .stat-value {
            font-size: 1.1rem;
        }
    }
    
    @media (max-width: 575.98px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .player-number-badge {
            top: 10px;
            right: 10px;
        }
    }
</style>

<script>
    // Inicializar dropdowns
    document.addEventListener('DOMContentLoaded', function() {
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl)
        });
    });
</script>
@endsection