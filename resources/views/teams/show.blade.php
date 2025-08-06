@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h3 class="mb-0 text-purple">
                        <i class="fas fa-users me-2"></i>Detalles del Equipo
                    </h3>
                    <div>
                        <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Columna izquierda - Logo e info básica -->
                        <div class="col-md-4 text-center">
                            <div class="mb-4">
                                @if($team->logo)
                                <img src="{{ $team->logo }}" class="img-fluid rounded-circle border" style="width: 200px; height: 200px; object-fit: cover;">
                                @else
                                <div class="d-flex align-items-center justify-content-center rounded-circle border" 
                                     style="width: 200px; height: 200px; background-color: {{ $team->color ?? '#6f42c1' }}; margin: 0 auto;">
                                    <i class="fas fa-shield-alt fa-4x text-white"></i>
                                </div>
                                @endif
                            </div>
                            
                            <h3 class="mb-1">{{ $team->name }}</h3>
                            @if($team->short_name)
                            <p class="text-muted mb-3">{{ $team->short_name }}</p>
                            @endif
                            
                            <div class="d-flex align-items-center justify-content-center mb-4">
                                <span class="team-badge me-2" style="background-color: {{ $team->color ?? '#6f42c1' }};"></span>
                                <span class="fw-bold">{{ $team->color ?? '#6f42c1' }}</span>
                            </div>
                        </div>
                        
                        
                        <!-- Columna derecha - Detalles y jugadores -->
                        <div class="col-md-8">
                            <div class="card mb-4 border-0 shadow-sm">
                                <div class="card-header bg-light-purple text-white">
                                    <i class="fas fa-info-circle me-2"></i> Información
                                </div>
                                <div class="card-body">
                                    @if($team->description)
                                    <p class="card-text">{{ $team->description }}</p>
                                    @else
                                    <p class="text-muted">No hay descripción disponible</p>
                                    @endif
                                    
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="fas fa-calendar-alt text-purple me-2"></i>
                                                <div>
                                                    <div class="small text-muted">Creado el</div>
                                                    <div>{{ $team->created_at->format('d/m/Y') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="fas fa-user-friends text-purple me-2"></i>
                                                <div>
                                                    <div class="small text-muted">Jugadores</div>
                                                    <div>{{ $team->players_count ?? 0 }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mb-4 border-0 shadow-sm">
                                <div class="card-header bg-light-purple text-white">
                                    <i class="fas fa-futbol me-2"></i> Jugadores
                                </div>
                                <div class="card-body">
                                    @if($team->players && $team->players->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Nombre</th>
                                                        <th>Posición</th>
                                                        <th>Dorsal</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($team->players as $player)
                                                    <tr>
                                                        <td>{{ $player->name }}</td>
                                                        <td>{{ $player->position ?? '--' }}</td>
                                                        <td>#{{ $player->dorsal ?? '--' }}</td>
                                                        <td>
                                                            <a href="{{ route('players.show', $player) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="fas fa-exclamation-circle fa-2x text-muted mb-3"></i>
                                            <p class="text-muted">No hay jugadores en este equipo</p>
                                            <a href="{{ route('players.create') }}" class="btn btn-sm btn-purple">
                                                <i class="fas fa-plus me-1"></i> Agregar jugador
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('teams.edit', $team) }}" class="btn btn-warning me-2">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </a>
                                <form action="{{ route('teams.destroy', $team) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('¿Estás seguro de eliminar este equipo?')">
                                        <i class="fas fa-trash-alt me-1"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-purple { background-color: #6f42c1; }
    .text-purple { color: #6f42c1; }
    
    /* Badge de color */
    .team-badge {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: inline-block;
    }
    
    .btn-purple {
        background-color: #6f42c1;
        color: white;
    }
</style>
@endsection