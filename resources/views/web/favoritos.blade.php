@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Mi Cuenta</h1>
        </div>
    </div>
    <section id="account" class="account section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="mobile-menu d-lg-none mb-4">
                <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#profileMenu">
                    <i class="bi bi-grid"></i>
                    <span>Menu</span>
                </button>
            </div>

            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="profile-menu collapse d-lg-block" id="profileMenu">
                        <div class="user-info" data-aos="fade-right">
                            <div class="user-avatar">
                                <img src="{{ asset('storage/' . $ajuste->logo) }}" alt="Profile" loading="lazy">
                                <span class="status-badge"><i class="bi bi-shield-check"></i></span>
                            </div>
                            <h4>{{ $user_auth->name }}</h4>
                            <div class="user-status">
                                <i class="bi bi-award"></i>
                                <span>{{ $user_auth->roles->first()->name ?? 'Cliente' }}</span>
                            </div>
                        </div>

                        <nav class="menu-nav">
                            <ul class="nav flex-column" id="accountTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="wishlist-tab" data-bs-toggle="tab" href="#wishlist"
                                        role="tab">
                                        <i class="bi bi-heart-fill text-danger"></i>
                                        <span>Mis productos</span>
                                        <span class="badge">{{ $productos_favoritos->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="settings-tab" data-bs-toggle="tab" href="#settings"
                                        role="tab">
                                        <i class="bi bi-gear-fill text-secondary"></i>
                                        <span>Configuración</span>
                                    </a>
                                </li>
                                <li class="nav-item mt-3">
                                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                        @csrf
                                        <a href="#"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                            class="nav-link text-danger">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>Cerrar Sesión</span>
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="content-area">
                        <div class="tab-content" id="accountTabsContent">
                            <div class="tab-pane fade show active" id="wishlist" role="tabpanel"
                                aria-labelledby="wishlist-tab">
                                <div class="section-header" data-aos="fade-up">
                                    <h2>Favoritos</h2>
                                </div>
                                <div class="wishlist-grid">
                                    @forelse ($productos_favoritos as $favorito)
                                        <div class="wishlist-card" data-aos="fade-up" data-aos-delay="100">
                                            <div class="wishlist-image">
                                                @php
                                                    $imagen_producto = $favorito->producto->imagenes->first();
                                                    $imagen = $imagen_producto->imagen ?? '';
                                                @endphp
                                                <img src="{{ asset('/storage/' . $imagen) }}" alt="Product" loading="lazy">

                                                <form action="{{ route('web.favoritos.destroy', $favorito->id) }}" method="POST"
                                                    id="miFormulario{{ $favorito->id }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn-remove" type="button"
                                                        onclick="confirmarEliminarFavorito('{{ $favorito->id }}')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                                <div class="sale-badge">{{ $favorito->producto->stock }} disponibles</div>
                                            </div>
                                            <div class="wishlist-content">
                                                <a href="{{ url('/producto/' . $favorito->producto->id) }}">
                                                    <h4>{{ $favorito->producto->nombre }}</h4>
                                                </a>
                                                <div class="product-meta">
                                                    <div class="price">
                                                        <span
                                                            class="current">{{ $ajuste->divisa . ' ' . $favorito->producto->precio_compra }}</span>
                                                    </div>
                                                </div>
                                                <form action="{{ url('/carrito/agregar') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="producto_id"
                                                        value="{{ $favorito->producto->id }}">
                                                    <input type="hidden" name="cantidad" value="1">
                                                    <button class="btn-add-cart">Agregar al carrito</button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12 d-flex justify-content-center align-items-center py-5"
                                            data-aos="fade-up">
                                            <div class="empty-state text-center" style="max-width: 500px;">
                                                <div class="mb-4">
                                                    <i class="bi bi-heart-break display-1"
                                                        style="color: #6c757d; opacity: 0.5;"></i>
                                                </div>

                                                <h3 class="mt-4 mb-3"
                                                    style="font-family: var(--heading-font); font-weight: 700;">Tu lista de
                                                    favoritos está vacía</h3>

                                                <p class="text-muted mb-4">
                                                    Parece que aún no has guardado productos. Explora nuestra tienda y
                                                    encuentra algo que te guste.
                                                </p>

                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ url('/') }}" class="btn-save"
                                                        style="text-decoration: none; display: inline-block; padding: 10px 30px; border-radius: 4px; color: #fff; background: linear-gradient(45deg, #1a1a1a, #252223); transition: 0.3s; border: none; font-weight: 500;">
                                                        <i class="bi bi-shop me-2"></i> Explorar productos
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>


                            <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                                <div class="section-header" data-aos="fade-up">
                                    <h2>Configuración de la Cuenta</h2>
                                </div>

                                <div class="settings-content">
                                    <div class="settings-section" data-aos="fade-up">
                                        <h3>Información Personal</h3>
                                        <form action="{{ route('web.update') }}" method="POST" class="settings-form">
                                            @csrf
                                            @method('PUT')

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Nombre Completo</label>
                                                    <input type="text" name="name"
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        value="{{ $user_auth->name }}" required>
                                                    @error('name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Correo Electrónico</label>
                                                    <input type="email" name="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        value="{{ $user_auth->email }}" required>
                                                    @error('email')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Teléfono</label>
                                                    <input type="tel" name="telefono"
                                                        class="form-control @error('telefono') is-invalid @enderror"
                                                        value="{{ $user_auth->telefono ?? '' }}">
                                                    @error('telefono')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Ciudad</label>
                                                    <input type="text" name="ciudad"
                                                        class="form-control @error('ciudad') is-invalid @enderror"
                                                        value="{{ $user_auth->ciudad ?? '' }}">
                                                    @error('ciudad')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label">Dirección Residencial</label>
                                                    <input type="text" name="direccion"
                                                        class="form-control @error('direccion') is-invalid @enderror"
                                                        value="{{ $user_auth->direccion ?? '' }}">
                                                    @error('direccion')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-buttons mt-4">
                                                <button type="submit" class="btn-save">Guardar Cambios</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="settings-section mt-4" data-aos="fade-up" data-aos-delay="100">
                                        <h3>Seguridad</h3>
                                        <form action="{{ route('web.password.update') }}" method="POST"
                                            class="settings-form">
                                            @csrf
                                            @method('PUT')

                                            <div class="row g-3">
                                                <div class="col-md-12">
                                                    <label class="form-label">Contraseña Actual</label>
                                                    <input type="password" name="current_password"
                                                        class="form-control @error('current_password') is-invalid @enderror"
                                                        required>
                                                    @error('current_password')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Nueva Contraseña</label>
                                                    <input type="password" name="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        required>
                                                    @error('password')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Confirmar Nueva Contraseña</label>
                                                    <input type="password" name="password_confirmation"
                                                        class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="form-buttons mt-4">
                                                <button type="submit" class="btn-save">Actualizar Contraseña</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="settings-section danger-zone mt-4" data-aos="fade-up"
                                        data-aos-delay="200">
                                        <h3>Borrar Cuenta</h3>
                                        <div class="danger-zone-content">
                                            <p>Una vez que elimines tu cuenta, no hay vuelta atrás. Por favor, asegúrate.
                                            </p>
                                            <form action="{{ route('web.account.delete') }}" method="POST"
                                                id="deleteAccountForm">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn-danger"
                                                    onclick="confirmAccountDeletion()">
                                                    Eliminar Cuenta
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
        </div>
    </section>

    <script>
        // 1. Detección automática de mensajes de sesión de Laravel
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Hecho!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#252223'
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#252223'
                });
            @endif

            // Manejo de errores de validación (ej. el 422 de la contraseña)
            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Revisa los datos',
                    html: `<ul style="text-align: left;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>`,
                    confirmButtonColor: '#252223'
                });
            @endif
        });

        // 2. Función para eliminar cuenta (Danger Zone)
        function confirmAccountDeletion() {
            Swal.fire({
                title: '¿Estás completamente seguro?',
                text: "Esta acción eliminará tu cuenta permanentemente y no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#252223',
                confirmButtonText: 'Sí, eliminar mi cuenta',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('deleteAccountForm');
                    if (form) {
                        form.submit();
                    } else {
                        console.error('No se encontró el formulario deleteAccountForm');
                    }
                }
            });
        }

        // 3. Función para quitar de favoritos
        function confirmarEliminarFavorito(id) {
            Swal.fire({
                title: '¿Quitar de favoritos?',
                text: "El producto ya no aparecerá en tu lista.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#252223',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, quitar',
                cancelButtonText: 'No',
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('miFormulario' + id);
                    if (form) {
                        form.submit();
                    }
                }
            });
        }
    </script>
@endsection
