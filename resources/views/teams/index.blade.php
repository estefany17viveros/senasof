@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="text-center mb-5 p-4 rounded-3" style="background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%);">
        <h1 class="display-5 fw-bold text-white mb-3">
            <i class="fas fa-users"></i> Equipos Registrados
        </h1>
        <p class="lead text-white-50 mb-0">Gestión completa de los equipos del torneo</p>
    </div>

    <!-- Controles -->
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('teams.create') }}" class="btn btn-purple-gradient rounded-pill px-4">
            <i class="fas fa-plus-circle me-2"></i> Nuevo Equipo
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Grid de equipos -->
    <div class="row g-4">
        @forelse($teams as $team)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card team-card h-100 shadow-sm border-0">
                <div class="card-header position-relative p-0" style="height: 120px; overflow: hidden;">
                    @if($team->logo)
                    <img src="{{ $team->logo }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
                    @else
                    <div class="d-flex align-items-center justify-content-center w-100 h-100 bg-light">
                        <i class="fas fa-shield-alt fa-3x text-muted"></i>
                    </div>
                    @endif
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">{{ $team->name }}</h5>
                    <p class="text-muted small mb-3">
                        {{ $team->players_count ?? 0 }} jugadores
                    </p>
                </div>
                <div class="card-footer bg-white border-0 pt-0 pb-3">
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-primary rounded-circle mx-1" 
                           data-bs-toggle="tooltip" title="Ver detalle">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('teams.edit', $team) }}" class="btn btn-sm btn-outline-warning rounded-circle mx-1" 
                           data-bs-toggle="tooltip" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('teams.destroy', $team) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle mx-1" 
                                    data-bs-toggle="tooltip" title="Eliminar"
                                    onclick="return confirm('¿Estás seguro de eliminar este equipo?')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <i class="fas fa-exclamation-circle fa-3x text-muted mb-4"></i>
                    <h4 class="text-muted">No hay equipos registrados</h4>
                    <p class="text-muted mb-4">Comienza agregando nuevos equipos al torneo</p>
                    <a href="{{ route('teams.create') }}" class="btn btn-purple-gradient">
                        <i class="fas fa-plus me-2"></i> Agregar primer equipo
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<style>
    .btn-purple-gradient {
        background: linear-gradient(to right, #6f42c1, #8e44ad);
        color: white;
        border: none;
    }
    .btn-purple-gradient:hover {
        background: linear-gradient(to right, #5e35b1, #7d3c98);
        color: white;
    }
    .team-card {
        border-radius: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(111, 66, 193, 0.15) !important;
    }
</style>

<script>
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection