@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Iniciar sesión</h1>
        </div>
    </div>
    <section id="login" class="login section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="auth-container" data-aos="fade-in" data-aos-delay="200">
                        <div class="auth-form login-form active">
                            <div class="form-header">
                                <h3>Bienvenido de nuevo</h3>
                                <p>Inicie sesión en su cuenta</p>
                            </div>
                            {{-- 1. Alerta general de errores (Opcional si usas SweetAlert) --}}
                            @if ($errors->any())
                                <div class="alert alert-danger py-2 mb-4">
                                    <ul class="mb-0" style="font-size: 0.85rem;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form action="{{ url('/web/login') }}" method="POST" class="auth-form-content">
                                @csrf
                                {{-- Input de Email --}}
                                <div class="input-group mb-1"> {{-- Bajamos el margin para el error --}}
                                    <span class="input-icon">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Correo electronico" value="{{ old('email') }}" required
                                        autocomplete="email">
                                </div>
                                @error('email')
                                    <div class="text-danger mb-3" style="font-size: 0.8rem;">{{ $message }}</div>
                                @enderror
                                {{-- Input de Password --}}
                                <div class="input-group mb-1">
                                    <span class="input-icon">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Contraseña" required autocomplete="current-password">
                                    <span class="password-toggle">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <div class="text-danger mb-3" style="font-size: 0.8rem;">{{ $message }}</div>
                                @enderror

                                <div class="form-options mb-4 mt-2">
                                    <div class="remember-me">
                                        <input type="checkbox" name="remember" id="rememberLogin">
                                        <label for="rememberLogin">Recuérdame</label>
                                    </div>
                                    <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
                                </div>

                                <button type="submit" class="auth-btn primary-btn mb-3">
                                    Iniciar sesión
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                <div class="divider">
                                    <span>or</span>
                                </div>

                                <button type="button" class="auth-btn social-btn">
                                    <i class="bi bi-google"></i>
                                    Continuar con Google
                                </button>

                                <div class="switch-form">
                                    <span>¿No tienes una cuenta?</span>
                                    <a href="{{ url('/web/registro') }}" class="switch-btn">Crear cuenta</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
