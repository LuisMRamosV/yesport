    @extends('layouts.web')

    @section('content')
        <main class="main">

            <div class="page-title light-background">
                <div class="container d-lg-flex justify-content-between align-items-center">
                    <h1 class="mb-2 mb-lg-0">Checkout</h1>
                    <nav class="breadcrumbs">
                        <ol>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="current">Checkout</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <section id="checkout" class="checkout section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row">
                        <div class="col-lg-7">
                            <div class="checkout-container" data-aos="fade-up">
                                <form class="checkout-form" action="{{ route('web.orden.store') }}" method="POST">
                                    @csrf

                                    <div class="checkout-section" id="customer-info">
                                        <div class="section-header">
                                            <div class="section-number">1</div>
                                            <h3>Información del Cliente</h3>
                                        </div>
                                        <div class="section-content">
                                            <div class="form-group">
                                                <label for="nombre_receptor">Nombre del Receptor</label>
                                                <input type="text" name="nombre_receptor" class="form-control"
                                                    id="nombre_receptor"
                                                    value="{{ old('nombre_receptor', $user_auth->name) }}"
                                                    placeholder="Nombre de quien recibe" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="telefono">Teléfono de Contacto</label>
                                                <input type="tel" class="form-control" name="telefono" id="telefono"
                                                    value="{{ old('telefono', $user_auth->telefono ?? '') }}"
                                                    placeholder="Número de teléfono" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="checkout-section" id="shipping-address">
                                        <div class="section-header">
                                            <div class="section-number">2</div>
                                            <h3>Dirección de Envío</h3>
                                        </div>
                                        <div class="section-content">
                                            <div class="form-group">
                                                <label for="direccion">Dirección Residencial</label>
                                                <input type="text" class="form-control" name="direccion" id="direccion"
                                                    value="{{ old('direccion', $user_auth->direccion ?? '') }}"
                                                    placeholder="Calle, Avenida, Número de casa o apartamento" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="ciudad">Ciudad</label>
                                                <input type="text" name="ciudad" class="form-control" id="ciudad"
                                                    value="{{ old('ciudad', $user_auth->ciudad ?? '') }}"
                                                    placeholder="Ciudad" required>
                                            </div>
                                            <div class="form-group mt-3">
                                                <label for="notas_envio">Notas de Envío (Opcional)</label>
                                                <textarea class="form-control" name="notas_envio" id="notas_envio" rows="3"
                                                    placeholder="Indicaciones adicionales para la entrega..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="checkout-section" id="payment-method">
                                        <div class="section-header">
                                            <div class="section-number">3</div>
                                            <h3>Método de Pago</h3>
                                        </div>
                                        <div class="section-content">
                                            <div class="payment-options">
                                                <div class="payment-option active">
                                                    <input type="radio" name="payment_method_status" id="cod"
                                                        checked>
                                                    <label for="cod">
                                                        <span class="payment-icon"><i class="bi bi-cash-coin"></i></span>
                                                        <span class="payment-label">Pago Contra Entrega</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="payment-details" id="cod-details">
                                                <p class="payment-info"
                                                    style="color: #6c757d; font-size: 0.95rem; line-height: 1.5;">
                                                    Pagarás en efectivo en el mismo instante en que el repartidor se
                                                    presente en
                                                    tu puerta a entregarte el paquete. Por favor, asegúrate de tener el
                                                    monto
                                                    exacto disponible.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="checkout-section" id="order-review">
                                        <div class="section-header">
                                            <div class="section-number">4</div>
                                            <h3>Revisar y Confirmar</h3>
                                        </div>
                                        <div class="section-content">
                                            <div class="form-check terms-check">
                                                <input class="form-check-input" type="checkbox" id="terms"
                                                    name="terms" required>
                                                <label class="form-check-label" for="terms">
                                                    Estoy de acuerdo con los <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#termsModal">Términos y Condiciones</a> y la <a
                                                        href="#" data-bs-toggle="modal"
                                                        data-bs-target="#privacyModal">Política de Privacidad</a>
                                                </label>
                                            </div>
                                            <div class="place-order-container">
                                                <button type="button" class="btn btn-primary place-order-btn"
                                                    onclick="validarYEnviar(this)" style="cursor: pointer;">

                                                    <span class="btn-text">Realizar Pedido</span>
                                                    <span class="btn-price">
                                                        {{ $ajuste->divisa }} {{ number_format($total_carrito, 2) }}
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- COLUMNA DERECHA: RESUMEN DE LA ORDEN --}}
                        <div class="col-lg-5">
                            <div class="order-summary" data-aos="fade-left" data-aos-delay="200">
                                <div class="order-summary-header">
                                    <h3>Resumen del Pedido</h3>
                                    <span class="item-count">{{ $items_carrito->count() }}
                                        {{ $items_carrito->count() == 1 ? 'Artículo' : 'Artículos' }}</span>
                                </div>

                                <div class="order-summary-content">
                                    <div class="order-items">
                                        @foreach ($items_carrito as $item)
                                            <div class="order-item">
                                                <div class="order-item-image">
                                                    @php
                                                        $imagen_producto = $item->producto->imagenes->first();
                                                        $imagen = $imagen_producto->imagen ?? '';
                                                    @endphp
                                                    <img src="{{ $imagen ? asset('storage/' . $imagen) : asset('assets/img/product/product-1.webp') }}"
                                                        alt="Product" class="img-fluid" loading="lazy">
                                                </div>
                                                <div class="order-item-details">
                                                    <h4>{{ $item->producto->nombre }}</h4>
                                                    <p class="order-item-variant">
                                                        @if ($item->color)
                                                            Color: {{ $item->color->nombre }}
                                                        @endif
                                                        @if ($item->talla)
                                                            | Talla: {{ $item->talla->nombre }}
                                                        @endif
                                                    </p>
                                                    <div class="order-item-price">
                                                        <span class="quantity">{{ $item->cantidad }} ×</span>
                                                        <span class="price">{{ $ajuste->divisa }}
                                                            {{ number_format($item->producto->precio_compra, 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="order-totals">
                                        <div class="order-total d-flex justify-content-between">
                                            <span>Total a Pagar</span>
                                            <span>{{ $ajuste->divisa }} {{ number_format($total_carrito, 2) }}</span>
                                        </div>
                                    </div>

                                    <div class="secure-checkout">
                                        <div class="secure-checkout-header">
                                            <i class="bi bi-shield-lock"></i>
                                            <span>Compra 100% Segura</span>
                                        </div>
                                        <div class="payment-icons">
                                            <i class="bi bi-cash-coin text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="termsModalLabel">Términos y Condiciones</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Aquí van los términos y condiciones de la tienda...</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary"
                                        data-bs-dismiss="modal">Entendido</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="privacyModalLabel">Política de Privacidad</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Aquí va la política de privacidad de los datos de la tienda...</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary"
                                        data-bs-dismiss="modal">Entendido</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </section>
        </main>


        <script>
            function validarYEnviar(boton) {
                // 1. Buscamos el formulario más cercano
                const form = boton.closest('form');

                // 2. Usamos el método checkValidity() que trae el navegador
                if (form.checkValidity()) {
                    // Si todo es válido, enviamos
                    form.submit();
                } else {
                    // Si hay errores (vacíos o campos mal llenados), 
                    // disparamos el reporte de errores nativo para que el usuario vea qué falta
                    form.reportValidity();
                }
            }
        </script>
    @endsection
