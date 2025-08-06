@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header con efecto gradiente -->
    <div class="text-center mb-5 p-4 rounded-3" style="background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%);">
        <h1 class="display-5 fw-bold text-white mb-3">
            <i class="fas fa-user-edit me-2"></i> EDITAR JUGADOR
        </h1>
        <p class="lead text-white-50 mb-0">Actualiza la información del jugador</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('players.update', $player->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Columna izquierda - Información básica -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="team_id" class="form-label fw-bold text-purple">
                                        <i class="fas fa-users me-2"></i>Equipo <span class="text-danger">*</span>
                                    </label>
                                    <select name="team_id" class="form-select @error('team_id') is-invalid @enderror" required>
                                        @foreach($teams as $team)
                                        <option value="{{ $team->id }}" {{ $player->team_id == $team->id ? 'selected' : '' }}>
                                            {{ $team->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('team_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="name" class="form-label fw-bold text-purple">
                                        <i class="fas fa-id-card me-2"></i>Nombre completo <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $player->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="number" class="form-label fw-bold text-purple">
                                        <i class="fas fa-hashtag me-2"></i>Número de camiseta <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="number" class="form-control @error('number') is-invalid @enderror" 
                                           value="{{ old('number', $player->number) }}" min="1" max="99" required>
                                    @error('number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Columna derecha - Foto -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-purple">
                                        <i class="fas fa-camera me-2"></i>Fotografía del jugador
                                    </label>
                                    
                                    <div class="text-center mb-3">
                                        @if($player->photo)
                                        <div class="avatar-preview mb-3 mx-auto" style="width: 150px; height: 150px;">
                                            <img src="{{ Storage::url($player->photo) }}" class="img-fluid rounded-circle border shadow-sm w-100 h-100" style="object-fit: cover;">
                                        </div>
                                        <div class="form-check d-flex justify-content-center mb-3">
                                            <input class="form-check-input me-2" type="checkbox" id="remove_photo" name="remove_photo">
                                            <label class="form-check-label text-danger" for="remove_photo">
                                                Eliminar foto actual
                                            </label>
                                        </div>
                                        @else
                                        <div class="avatar-preview mb-3 mx-auto" style="width: 150px; height: 150px;">
                                            <div class="d-flex align-items-center justify-content-center w-100 h-100 rounded-circle bg-light-purple text-white">
                                                <i class="fas fa-user fa-3x"></i>
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <div class="file-upload-wrapper">
                                        <input type="file" name="photo" id="photoUpload" class="form-control @error('photo') is-invalid @enderror" 
                                               accept="image/*">
                                        @error('photo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <label for="photoUpload" class="btn btn-outline-purple w-100 mt-2">
                                            <i class="fas fa-upload me-2"></i> Seleccionar nueva foto
                                        </label>
                                    </div>
                                    <small class="text-muted">Formatos: JPG, PNG. Máx. 2MB</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3 text-purple fw-bold">
                            <i class="fas fa-chart-line me-2"></i>Estadísticas
                        </h5>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="goals" class="form-label">Goles</label>
                                    <input type="number" name="goals" class="form-control" 
                                           value="{{ old('goals', $player->goals) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="assists" class="form-label">Asistencias</label>
                                    <input type="number" name="assists" class="form-control" 
                                           value="{{ old('assists', $player->assists) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="yellow_cards" class="form-label">Amarillas</label>
                                    <input type="number" name="yellow_cards" class="form-control" 
                                           value="{{ old('yellow_cards', $player->yellow_cards) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="red_cards" class="form-label">Rojas</label>
                                    <input type="number" name="red_cards" class="form-control" 
                                           value="{{ old('red_cards', $player->red_cards) }}" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('players.index') }}" class="btn btn-outline-secondary me-3 px-4">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-purple-gradient px-4">
                                <i class="fas fa-save me-2"></i> Actualizar Jugador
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
        transition: all 0.3s ease;
    }
    .btn-purple-gradient:hover {
        background: linear-gradient(to right, #5e35b1, #7d3c98);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(111, 66, 193, 0.3);
    }
    
    .btn-outline-purple {
        border: 1px solid #6f42c1;
        color: #6f42c1;
        transition: all 0.3s ease;
    }
    .btn-outline-purple:hover {
        background: #6f42c1;
        color: white;
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .file-upload-wrapper {
        position: relative;
    }
    .file-upload-wrapper input[type="file"] {
        opacity: 0;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        cursor: pointer;
    }
    
    .avatar-preview {
        border: 2px dashed #ddd;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
    }
</style>

<script>
    // Preview de la nueva foto seleccionada
    document.getElementById('photoUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.querySelector('.avatar-preview');
        
        if (file && file.type.match('image.*')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded-circle border shadow-sm w-100 h-100" style="object-fit: cover;">`;
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Manejar el checkbox de eliminar foto
    document.getElementById('remove_photo')?.addEventListener('change', function() {
        const preview = document.querySelector('.avatar-preview');
        if (this.checked) {
            preview.innerHTML = `
                <div class="d-flex align-items-center justify-content-center w-100 h-100 rounded-circle bg-light-purple text-white">
                    <i class="fas fa-user fa-3x"></i>
                </div>
            `;
        } else {
            preview.innerHTML = `
                <img src="{{ Storage::url($player->photo) }}" class="img-fluid rounded-circle border shadow-sm w-100 h-100" style="object-fit: cover;">
            `;
        }
    });
</script>
@endsection