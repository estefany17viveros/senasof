@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h3 class="mb-0 text-purple">
                        <i class="fas fa-edit me-2"></i>Editar Equipo
                    </h3>
                    <a href="{{ route('teams.show', $team) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('teams.update', $team) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-4 text-center">
                                <div class="avatar-upload mb-3">
                                    <div class="avatar-preview" id="logoPreview">
                                        @if($team->logo)
                                        <img src="{{ $team->logo }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
                                        @else
                                        <div class="d-flex align-items-center justify-content-center w-100 h-100 bg-light">
                                            <i class="fas fa-shield-alt fa-3x text-muted"></i>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="avatar-edit">
                                        <input type="file" id="logoUpload" name="logo" accept="image/*">
                                        <label for="logoUpload" class="btn btn-sm btn-purple mt-2">
                                            <i class="fas fa-camera me-1"></i> Cambiar logo
                                        </label>
                                        @if($team->logo)
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="remove_logo" name="remove_logo">
                                            <label class="form-check-label small text-danger" for="remove_logo">
                                                Eliminar logo
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Nombre del equipo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $team->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="short_name" class="form-label">Nombre corto</label>
                                    <input type="text" class="form-control" id="short_name" 
                                           name="short_name" value="{{ old('short_name', $team->short_name) }}">
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="color" class="form-label">Color representativo</label>
                                    <input type="color" class="form-control form-control-color" id="color" 
                                           name="color" value="{{ old('color', $team->color ?? '#6f42c1') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $team->description) }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-purple-gradient px-4">
                                <i class="fas fa-save me-2"></i> Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-purple { color: #6f42c1; }
    
    .btn-purple-gradient {
        background: linear-gradient(to right, #6f42c1, #8e44ad);
        color: white;
        border: none;
    }
    
    /* Avatar upload */
    .avatar-upload {
        position: relative;
    }
    .avatar-preview {
        width: 160px;
        height: 160px;
        margin: 0 auto;
        border: 2px dashed #ddd;
        border-radius: 10px;
        overflow: hidden;
    }
    .avatar-edit input[type="file"] {
        display: none;
    }
</style>

<script>
    // Preview del logo al seleccionar
    document.getElementById('logoUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreview').innerHTML = 
                    `<img src="${e.target.result}" class="img-fluid w-100 h-100" style="object-fit: cover;">`;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection