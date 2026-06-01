@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-gear text-warning me-2"></i>Configuración de tu Perfil</h5>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom">
                
                <form action="{{ route('perfil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nombre Completo</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="bg-light p-3 rounded mb-3 border">
                        <small class="text-muted d-block mb-2"><strong>¿Deseas cambiar tu contraseña?</strong> Deje los siguientes campos vacíos si quiere mantener la contraseña actual.</small>
                        
                        <div class="mb-2">
                            <label for="password" class="form-label small fw-semibold">Nueva Contraseña</label>
                            <input type="password" class="form-control form-control-sm" id="password" name="password" placeholder="Mínimo 6 caracteres">
                        </div>

                        <div>
                            <label for="password_confirmation" class="form-label small fw-semibold">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control form-control-sm" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm">
                            <i class="bi bi-check-lg"></i> Guardar Cambios de Perfil
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection