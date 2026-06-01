@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card shadow border-0 mt-3">
            <div class="card-header bg-dark text-white text-center py-3 border-0">
                <h4 class="mb-0 fw-bold"><i class="bi bi-lock-fill me-2 text-warning"></i>Acceso al Catálogo</h4>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom">
                
                <p class="text-muted text-center small mb-4">
                    Ingresa tus credenciales manuales para administrar o comprar música.
                </p>

                <form action="{{ url('/login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="ejemplo@musical.com" 
                                   required 
                                   autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="••••••••" 
                                   required>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <div class="card bg-light border-0 mt-4 shadow-sm">
            <div class="card-body py-2 px-3 text-center text-muted small">
                <strong>Cuentas del Seeder:</strong> <br>
                <span class="badge bg-dark text-warning">Admin:</span> admin@musical.com (admin123) <br>
                <span class="badge bg-secondary">User:</span> user@musical.com (user123)
            </div>
        </div>

    </div>
</div>
@endsection