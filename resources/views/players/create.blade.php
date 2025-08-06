@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header con efecto gradiente -->
    <div class="text-center mb-5 p-4 rounded-3" style="background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%);">
        <h1 class="display-5 fw-bold text-white mb-3">
            <i class="fas fa-user-plus me-2"></i> Registrar Nuevo Jugador
        </h1>
        <p class="lead text-white-50 mb-0">Complete todos los campos requeridos</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Columna izquierda - Información básica -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="team_id" class="form-label fw-bold">
                                        <i class="fas fa-users me-2 text-purple"></i>Equipo <span class="text-danger">*</span>
                                    </label>
                                    <select name="team_id" class="form-select @error('team_id') is-invalid @enderror" required>
                                        <option value="">Seleccione un equipo</option>
                                        @foreach($teams as $team)
                                        <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                                            {{ $team->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('team_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="fas fa-id-card me-2 text-purple"></i>Nombre completo <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="number" class="form-label fw-bold">
                                        <i class="fas fa-hashtag me-2 text-purple"></i>Número de camiseta <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="number" class="form-control @error('number') is-invalid @enderror" 
                                           value="{{ old('number') }}" min="1" max="99" required>
                                    @error('number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Columna derecha - Foto y estadísticas iniciales -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="photo" class="form-label fw-bold">
                                        <i class="fas fa-camera me-2 text-purple"></i>Fotografía (opcional)
                                    </label>
                                    <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" 
                                           accept="image/*" id="photoUpload">
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-3 text-center">
                                        <div class="avatar-preview mx-auto" id="photoPreview">
                                            <div class="avatar-initials bg-light-purple text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-user fa-2x"></i>
                                            </div>
                                        </div>
                                        <small class="text-muted">Previsualización</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3 text-purple fw-bold">
                            <i class="fas fa-chart-line me-2"></i>Estadísticas Iniciales
                        </h5>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="goals" class="form-label">Goles</label>
                                    <input type="number" name="goals" class="form-control" value="{{ old('goals', 0) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="assists" class="form-label">Asistencias</label>
                                    <input type="number" name="assists" class="form-control" value="{{ old('assists', 0) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="yellow_cards" class="form-label">Tarjetas amarillas</label>
                                    <input type="number" name="yellow_cards" class="form-control" value="{{ old('yellow_cards', 0) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="red_cards" class="form-label">Tarjetas rojas</label>
                                    <input type="number" name="red_cards" class="form-control" value="{{ old('red_cards', 0) }}" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('players.index') }}" class="btn btn-outline-secondary me-3">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-purple-gradient px-4">
                                <i class="fas fa-save me-2"></i> Registrar Jugador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-purple { background-color: #6f42c1; }
    .text-purple { color: #6f42c1; }
    
    .btn-purple-gradient {
        background: linear-gradient(to right, #6f42c1, #8e44ad);
        color: white;
        border: none;
    }
    .btn-purple-gradient:hover {
        background: linear-gradient(to right, #5e35b1, #7d3c98);
        color: white;
    }
    
    .avatar-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #f0f0f0;
    }
    .avatar-initials {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<script>
    // Preview de la foto al seleccionar
    document.getElementById('photoUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');
        
        if (file) {
            if (file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="img-fluid w-100 h-100" style="object-fit: cover;">`;
                }
                reader.readAsDataURL(file);
            }
        } else {
            preview.innerHTML = `
                <div class="avatar-initials bg-light-purple text-white d-flex align-items-center justify-content-center">
                    <i class="fas fa-user fa-2x"></i>
                </div>
            `;
        }
    });
</script>
@endsection