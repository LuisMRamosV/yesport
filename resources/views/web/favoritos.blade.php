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
                    <span>Menú</span>
                </button>
            </div>

            <div class="row g-4">
                {{-- COLUMNA IZQUIERDA: MENÚ --}}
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
                                        role="tab" aria-controls="wishlist" aria-selected="true">
                                        <i class="bi bi-heart-fill text-danger"></i>
                                        <span>Mis productos</span>
                                        <span class="badge">{{ $productos_favoritos->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="orders-tab" data-bs-toggle="tab" href="#orders" role="tab"
                                        aria-controls="orders" aria-selected="false">
                                        <i class="bi bi-box-seam"></i>
                                        <span>Pedidos</span>
                                        <span class="badge">{{ $ordenes->total() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="settings-tab" data-bs-toggle="tab" href="#settings"
                                        role="tab" aria-controls="settings" aria-selected="false">
                                        <i class="bi bi-file-person-fill"></i>
                                        <span>Perfil</span>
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

                {{-- COLUMNA DERECHA: CONTENIDOS --}}
                <div class="col-lg-9">
                    <div class="content-area">
                        <div class="tab-content" id="accountTabsContent">

                            {{-- PESTAÑA 1: FAVORITOS --}}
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

                                                <form action="{{ route('web.favoritos.destroy', $favorito->id) }}"
                                                    method="POST" id="miFormulario{{ $favorito->id }}" class="d-inline">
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
                                                <p class="text-muted mb-4">Parece que aún no has guardado productos.
                                                    Explora nuestra tienda y encuentra algo que te guste.</p>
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

                            {{-- PESTAÑA 2: PEDIDOS --}}
                            <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                                <div class="section-header" data-aos="fade-up">
                                    <h2>Mis Pedidos</h2>
                                    <div class="header-actions">
                                        <div class="search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" placeholder="Buscar pedidos..." />
                                        </div>
                                        <div class="dropdown">
                                            <button class="filter-btn" data-bs-toggle="dropdown">
                                                <i class="bi bi-funnel"></i>
                                                <span>Filtrar</span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">Todos los pedidos</a></li>
                                                <li><a class="dropdown-item" href="#">Pendiente</a></li>
                                                <li><a class="dropdown-item" href="#">Procesado</a></li>
                                                <li><a class="dropdown-item" href="#">Enviado</a></li>
                                                <li><a class="dropdown-item" href="#">Entregado</a></li>
                                                <li><a class="dropdown-item" href="#">Cancelado</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="orders-grid">
                                    @forelse($ordenes as $order)
                                        <div class="order-card" data-aos="fade-up" data-aos-delay="100">
                                            <div class="order-header">
                                                <div class="order-id">
                                                    <span class="label">ID del Pedido:</span>
                                                    <span class="value">#{{ $order->codigo_pedido }}</span>
                                                </div>
                                                <div class="order-date">
                                                    {{ $order->created_at->isoFormat('D [de] MMMM, YYYY') }}</div>
                                            </div>
                                            <div class="order-content">
                                                <div class="product-grid">
                                                    @foreach ($order->detalles->take(3) as $detalle)
                                                        @php
                                                            $img_det =
                                                                $detalle->producto->imagenes->first()->imagen ?? '';
                                                        @endphp
                                                        <img src="{{ $img_det ? asset('storage/' . $img_det) : asset('assets/img/product/product-1.webp') }}"
                                                            alt="Producto" loading="lazy" />
                                                    @endforeach
                                                </div>
                                                <div class="order-info">
                                                    @php
                                                        // Definimos los colores para cada estado
                                                        $badgeColors = [
                                                            'PENDIENTE' => 'bg-secondary',
                                                            'PROCESADO' => 'bg-info',
                                                            'ENVIADO' => 'bg-primary',
                                                            'ENTREGADO' => 'bg-success',
                                                            'CANCELADO' => 'bg-danger',
                                                        ];

                                                        // Normalizamos el estado a mayúsculas
                                                        $estado = strtoupper(trim($order->estado));
                                                        // Obtenemos el color, si no existe ponemos uno por defecto (bg-dark)
                                                        $color = $badgeColors[$estado] ?? 'bg-dark';
                                                    @endphp

                                                    <div class="info-row">
                                                        <span>Estado</span>
                                                        <span class="badge {{ $color }}">
                                                            @switch($estado)
                                                                @case('PENDIENTE')
                                                                    Pendiente
                                                                @break

                                                                @case('PROCESADO')
                                                                    Procesado
                                                                @break

                                                                @case('ENVIADO')
                                                                    Enviado
                                                                @break

                                                                @case('ENTREGADO')
                                                                    Entregado
                                                                @break

                                                                @case('CANCELADO')
                                                                    Cancelado
                                                                @break

                                                                @default
                                                                    {{ $estado }}
                                                            @endswitch
                                                        </span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span>Artículos</span>
                                                        <span>{{ $order->detalles->sum('cantidad') }}
                                                            {{ $order->detalles->sum('cantidad') == 1 ? 'artículo' : 'artículos' }}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span>Total</span>
                                                        <span class="price">${{ number_format($order->total, 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="order-footer">
                                                <button type="button" class="btn-track" data-bs-toggle="collapse"
                                                    data-bs-target="#tracking-{{ $order->id }}"
                                                    aria-expanded="false">Rastrear Pedido</button>
                                                <button type="button" class="btn-details" data-bs-toggle="collapse"
                                                    data-bs-target="#details-{{ $order->id }}"
                                                    aria-expanded="false">Ver Detalles</button>
                                            </div>

                                            <div class="collapse tracking-info" id="tracking-{{ $order->id }}">
                                                @php
                                                    // Normalizamos a mayúsculas y quitamos espacios
                                                    $estadoActual = strtoupper(trim($order->estado));
                                                @endphp

                                                <div class="tracking-timeline">
                                                    <div
                                                        class="timeline-item {{ in_array($estadoActual, ['PENDIENTE', 'PROCESANDO', 'ENVIADO', 'ENTREGADO']) ? 'completed' : '' }}">
                                                        <div class="timeline-icon"><i class="bi bi-check-circle-fill"></i>
                                                        </div>
                                                        <div class="timeline-content">
                                                            <h5>Pedido Recibido</h5>
                                                            <p>Tu pedido ha sido registrado correctamente.</p>
                                                            <span
                                                                class="timeline-date">{{ $order->created_at->isoFormat('D [de] MMMM, YYYY - h:mm A') }}</span>
                                                        </div>
                                                    </div>

                                                    @if ($estadoActual == 'CANCELADO')
                                                        <div class="timeline-item active">
                                                            <div class="timeline-icon"><i class="bi bi-x-circle-fill"></i>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <h5>Cancelado</h5>
                                                                <p>Este pedido ha sido cancelado.</p>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div
                                                            class="timeline-item {{ $estadoActual == 'PROCESANDO' ? 'active' : (in_array($estadoActual, ['ENVIADO', 'ENTREGADO']) ? 'completed' : '') }}">
                                                            <div class="timeline-icon"><i class="bi bi-gear-fill"></i>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <h5>Procesando</h5>
                                                                {{-- Buscamos 'PROCESANDO' en el historial --}}
                                                                @php $h = $order->historial->where('estado', 'PROCESANDO')->first(); @endphp
                                                                @if ($h)
                                                                    <span
                                                                        class="timeline-date">{{ \Carbon\Carbon::parse($h->created_at)->isoFormat('D [de] MMMM, YYYY - h:mm A') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div
                                                            class="timeline-item {{ $estadoActual == 'ENVIADO' ? 'active' : ($estadoActual == 'ENTREGADO' ? 'completed' : '') }}">
                                                            <div class="timeline-icon"><i class="bi bi-truck"></i></div>
                                                            <div class="timeline-content">
                                                                <h5>En Tránsito</h5>
                                                                @php $h = $order->historial->where('estado', 'ENVIADO')->first(); @endphp
                                                                @if ($h)
                                                                    <span
                                                                        class="timeline-date">{{ \Carbon\Carbon::parse($h->created_at)->isoFormat('D [de] MMMM, YYYY - h:mm A') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div
                                                            class="timeline-item {{ $estadoActual == 'ENTREGADO' ? 'completed' : '' }}">
                                                            <div class="timeline-icon"><i class="bi bi-house-door"></i>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <h5>Entregado</h5>
                                                                @php $h = $order->historial->where('estado', 'ENTREGADO')->first(); @endphp
                                                                @if ($h)
                                                                    <span
                                                                        class="timeline-date">{{ \Carbon\Carbon::parse($h->created_at)->isoFormat('D [de] MMMM, YYYY - h:mm A') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="collapse order-details" id="details-{{ $order->id }}">
                                                <div class="details-content">
                                                    @if ($order->notas_envio)
                                                        <div class="detail-section">
                                                            <h5>Notas de Envío</h5>
                                                            <div class="address-info">
                                                                <p>{{ $order->notas_envio }}</p>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="detail-section">
                                                        <h5>Artículos ({{ $order->detalles->count() }})</h5>
                                                        <div class="order-items">
                                                            @foreach ($order->detalles as $detalle)
                                                                <div class="item">
                                                                    @php
                                                                        $img_det_single =
                                                                            $detalle->producto->imagenes->first()
                                                                                ->imagen ?? '';
                                                                    @endphp
                                                                    <img src="{{ $img_det_single ? asset('storage/' . $img_det_single) : asset('assets/img/product/product-1.webp') }}"
                                                                        alt="Producto" loading="lazy" />
                                                                    <div class="item-info">
                                                                        <h6>{{ $detalle->producto->nombre ?? 'Producto sin nombre' }}
                                                                        </h6>
                                                                        <div class="item-meta">
                                                                            @if ($detalle->color)
                                                                                <span class="sku">Color:
                                                                                    {{ $detalle->color->nombre }}</span>
                                                                            @endif
                                                                            @if ($detalle->talla)
                                                                                <span class="sku">Talla:
                                                                                    {{ $detalle->talla->nombre }}</span>
                                                                            @endif
                                                                            <span class="qty">Cant:
                                                                                {{ $detalle->cantidad }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="item-price">
                                                                        ${{ number_format($detalle->precio_unitario, 2) }}
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <div class="detail-section">
                                                        <h5>Detalles de Precio</h5>
                                                        <div class="price-breakdown">
                                                            <div class="price-row total">
                                                                <span>Total</span>
                                                                <span>${{ number_format($order->total, 2) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="detail-section">
                                                        <h5>Dirección de Envío</h5>
                                                        <div class="address-info">
                                                            <p>
                                                                {{ $order->nombre_receptor }}<br />
                                                                {{ $order->direccion }}<br />
                                                                {{ $order->ciudad }}
                                                            </p>
                                                            <p class="contact">Tel: {{ $order->telefono }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                            <div class="text-center py-5">
                                                <p>Aún no has realizado ningún pedido.</p>
                                            </div>
                                        @endforelse
                                    </div>

                                    <div class="pagination-wrapper data-aos-fade-up">
                                        {{ $ordenes->links() }}
                                    </div>
                                </div>

                                {{-- PESTAÑA 3: CONFIGURACIÓN / PERFIL --}}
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
                                                            value="{{ old('name', $user_auth->name) }}" required>
                                                        @error('name')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Correo Electrónico</label>
                                                        <input type="email" name="email"
                                                            class="form-control @error('email') is-invalid @enderror"
                                                            value="{{ old('email', $user_auth->email) }}" required>
                                                        @error('email')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Teléfono</label>
                                                        <input type="text" name="telefono"
                                                            class="form-control @error('telefono') is-invalid @enderror"
                                                            value="{{ old('telefono', $user_auth->telefono ?? '') }}">
                                                        @error('telefono')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Ciudad</label>
                                                        <input type="text" name="ciudad"
                                                            class="form-control @error('ciudad') is-invalid @enderror"
                                                            value="{{ old('ciudad', $user_auth->ciudad ?? '') }}">
                                                        @error('ciudad')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label">Dirección Residencial</label>
                                                        <input type="text" name="direccion"
                                                            class="form-control @error('direccion') is-invalid @enderror"
                                                            value="{{ old('direccion', $user_auth->direccion ?? '') }}">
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
                                                        onclick="confirmAccountDeletion()">Eliminar Cuenta</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div> {{-- .tab-content (Cierre correcto englobando las 3 pestañas) --}}
                        </div> {{-- .content-area --}}
                    </div> {{-- .col-lg-9 --}}
                </div> {{-- .row --}}
            </div> {{-- .container --}}
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Evaluamos cuál pestaña debe ser la activa
                let activeTabId = 'wishlist-tab';

                @if (session('tab'))
                    activeTabId = "{{ session('tab') }}-tab";
                @elseif ($errors->any())
                    activeTabId = 'settings-tab';
                @endif

                let targetTab = document.querySelector('#' + activeTabId);
                if (targetTab) {
                    // Solo si la pestaña objetivo NO es la de favoritos (que ya viene activa en el HTML), forzamos el cambio
                    if (activeTabId !== 'wishlist-tab') {
                        document.querySelectorAll('.menu-nav .nav-link').forEach(btn => btn.classList.remove('active'));
                        document.querySelectorAll('.tab-content .tab-pane').forEach(pane => pane.classList.remove(
                            'active', 'show'));

                        targetTab.classList.add('active');
                        let tabInstance = new bootstrap.Tab(targetTab);
                        tabInstance.show();
                    }
                }

                // Alertas SweetAlert
                @if (session('mensaje'))
                    Swal.fire({
                        icon: "{{ session('icono') ?? 'success' }}",
                        title: "{{ session('icono') == 'success' ? '¡Hecho!' : 'Información' }}",
                        text: "{{ session('mensaje') }}",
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

                @if ($errors->any())
                    Swal.fire({
                        icon: 'error',
                        title: 'Revisa los datos',
                        html: `<ul style="text-align: left; max-height: 200px; overflow-y: auto;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>`,
                        confirmButtonColor: '#252223'
                    });
                @endif
            });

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
                        }
                    }
                });
            }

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
