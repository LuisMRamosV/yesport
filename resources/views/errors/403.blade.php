@extends('layouts.web')

@section('content')   

    <!-- Error 403 Section -->
    <section id="error-403" class="error-403 section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="text-center">
                <div class="error-icon mb-4" data-aos="zoom-in" data-aos-delay="200">
                    <i class="bi bi-exclamation-circle"></i>
                </div>

                <h1 class="error-code mb-4" data-aos="fade-up" data-aos-delay="300">403</h1>

                <h2 class="error-title mb-3" data-aos="fade-up" data-aos-delay="400">Acceso Denegado</h2>

                <p class="error-text mb-4" data-aos="fade-up" data-aos-delay="500">
                    No tienes los permisos necesarios para acceder a esta página.
                </p>               

                <div class="error-action" data-aos="fade-up" data-aos-delay="700">
                    <a href="{{url('/')}}" class="btn btn-primary">De regreso al inicio</a>
                </div>
            </div>

        </div>

    </section><!-- /Error 404 Section -->
@endsection