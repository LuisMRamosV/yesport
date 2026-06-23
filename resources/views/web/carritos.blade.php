@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Carrito de compras</h1>
        </div>
    </div>
    <section id="cart" class="cart section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row">
                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="cart-items">
                        <div class="cart-header d-none d-lg-block">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <h5>Productos</h5>
                                </div>
                                <div class="col-lg-2 text-center">
                                    <h5>Precio</h5>
                                </div>
                                <div class="col-lg-2 text-center">
                                    <h5>Cantidad</h5>
                                </div>
                                <div class="col-lg-2 text-center">
                                    <h5>Subtotal</h5>
                                </div>
                            </div>
                        </div>

                        @php
                            $total = 0;
                        @endphp

                        @foreach ($carritos as $carrito)
                            {{-- CORRECCIÓN: Buscamos dinámicamente el stock real de la variante específica en este carrito --}}
                            @php
                                $stockVariante = 0;
                                if ($carrito->color_id && $carrito->talla_id) {
                                    $variacionExacta = $carrito->producto->variaciones
                                        ->where('color_id', $carrito->color_id)
                                        ->where('talla_id', $carrito->talla_id)
                                        ->first();
                                    $stockVariante = $variacionExacta ? $variacionExacta->stock : 0;
                                } else {
                                    // Si por alguna razón el producto no maneja variantes, usamos su stock base
                                    $stockVariante = $carrito->producto->stock;
                                }
                            @endphp

                            <div class="cart-item" id="item-carrito-{{ $carrito->id }}">
                                <div class="row align-items-center">
                                    <div class="col-lg-6 col-12 mt-3 mt-lg-0 mb-lg-0 mb-3">
                                        <div class="product-info d-flex align-items-center">
                                            <div class="product-image">
                                                @php
                                                    $imagen_producto = $carrito->producto->imagenes->first();
                                                    $imagen = $imagen_producto->imagen ?? '';
                                                @endphp
                                                <img src="{{ asset('storage/' . $imagen) }}" alt="Product"
                                                    class="img-fluid" loading="lazy">
                                            </div>
                                            <div class="product-details">
                                                <h6 class="product-title">{{ $carrito->producto->nombre }}</h6>

                                                <div class="product-meta mb-2 d-flex flex-wrap gap-2 align-items-center">
                                                    @if ($carrito->color)
                                                        <div class="d-flex align-items-center me-2">
                                                            <span class="small text-muted me-1">Color:</span>
                                                            <span class="d-inline-block rounded-circle border"
                                                                style="width: 18px; height: 18px; background-color: {{ $carrito->color->codigo_hex ?? '#ccc' }};"
                                                                title="{{ $carrito->color->nombre }}">
                                                            </span>
                                                            <small
                                                                class="ms-1 text-dark fw-medium">{{ $carrito->color->nombre }}</small>
                                                        </div>
                                                    @else
                                                        <small class="text-muted me-2">Color: N/A</small>
                                                    @endif

                                                    @if ($carrito->talla)
                                                        <div class="d-flex align-items-center">
                                                            <span class="small text-muted me-1">Talla:</span>
                                                            <span
                                                                class="badge bg-light text-dark border px-2 py-1 font-monospace fw-bold"
                                                                style="font-size: 0.75rem;">
                                                                {{ $carrito->talla->nombre }}
                                                            </span>
                                                        </div>
                                                    @else
                                                        <small class="text-muted">Talla: N/A</small>
                                                    @endif
                                                </div>

                                                {{-- CORRECCIÓN: Mostramos de forma precisa las existencias de su color y talla seleccionados --}}
                                                <span class="badge text-bg-danger mb-2">{{ $stockVariante }}
                                                    disponibles</span>
                                                <br>

                                                <form action="{{ url('/carrito/' . $carrito->id) }}" method="POST"
                                                    id="miFormulario{{ $carrito->id }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger btn-sm" type="button"
                                                        onclick="preguntar{{ $carrito->id }}(event)">
                                                        <i class="bi bi-trash"></i> Quitar
                                                    </button>
                                                </form>
                                                <script>
                                                    function preguntar{{ $carrito->id }}(event) {
                                                        event.preventDefault();
                                                        swalWithBootstrapButtons = Swal.mixin({
                                                            customClass: {
                                                                confirmButton: "btn btn-success",
                                                                cancelButton: "btn btn-danger"
                                                            },
                                                            buttonsStyling: true
                                                        });
                                                        swalWithBootstrapButtons.fire({
                                                            title: "¿Esta seguro de eliminar el producto del carrito?",
                                                            text: "",
                                                            icon: "question",
                                                            showCancelButton: true,
                                                            confirmButtonText: "Si, eliminar",
                                                            cancelButtonText: "No, cancelar",
                                                            reverseButtons: false
                                                        }).then((result) => {
                                                            if (result.isConfirmed) {
                                                                document.getElementById('miFormulario{{ $carrito->id }}').submit();
                                                            } else {
                                                                swalWithBootstrapButtons.fire({
                                                                    title: "¡Cancelado!",
                                                                    icon: "error",
                                                                    timer: 1000,
                                                                    showConfirmButton: false
                                                                });
                                                            }
                                                        });
                                                    }
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-12 mt-3 mt-lg-0 text-center">
                                        <div class="price-tag">
                                            <span class="current-price"
                                                data-precio="{{ $carrito->producto->precio_compra }}">
                                                {{ $ajuste->divisa . ' ' . $carrito->producto->precio_compra }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-12 mt-3 mt-lg-0 text-center">
                                        <div class="quantity-selector d-inline-flex align-items-center border rounded">
                                            <button type="button" class="cart-btn-ajax px-2 py-1"
                                                onclick="modificarCantidad({{ $carrito->id }}, -1)">
                                                <i class="bi bi-dash"></i>
                                            </button>

                                            {{-- CORRECCIÓN: El límite 'max' ahora respeta estrictamente el stock de la variante --}}
                                            <input type="number" class="quantity-input text-center border-0"
                                                style="width: 45px; background: transparent;"
                                                id="input-cantidad-{{ $carrito->id }}" value="{{ $carrito->cantidad }}"
                                                min="1" max="{{ $stockVariante }}"
                                                onchange="ajaxActualizarCarrito({{ $carrito->id }}, this.value)">

                                            <button type="button" class="cart-btn-ajax px-2 py-1"
                                                onclick="modificarCantidad({{ $carrito->id }}, 1)">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-12 mt-3 mt-lg-0 text-center">
                                        <div class="item-total">
                                            @php
                                                $subtotal = $carrito->producto->precio_compra * $carrito->cantidad;
                                                $total += $subtotal;
                                            @endphp
                                            <span id="subtotal-{{ $carrito->id }}" class="clase-subtotales"
                                                data-subtotal="{{ $subtotal }}">
                                                {{ $ajuste->divisa . ' ' . $subtotal }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="cart-actions">
                            <div class="row">
                                <div class="col-lg-6 mb-3 mb-lg-0"></div>
                                <div class="col-lg-6 text-md-end">
                                    <form action="{{ url('/carrito/limpiar') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-remove">
                                            <i class="bi bi-trash"></i> Borrar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mt-4 mt-lg-0" data-aos="fade-up" data-aos-delay="300">
                    <div class="cart-summary">
                        <h4 class="summary-title">Resumen del pedido</h4>

                        <div class="summary-total">
                            <span class="summary-label">Total</span>
                            <span class="summary-value" id="total-general-vista" data-divisa="{{ $ajuste->divisa }}">
                                {{ $ajuste->divisa . ' ' . $total }}
                            </span>
                        </div>

                        <div class="checkout-button">
                            <a href="{{ route('web.checkout') }}" class="btn btn-accent w-100">
                                Confirmar pedido <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="continue-shopping">
                            <a href="{{ url('/') }}" class="btn btn-link w-100">
                                <i class="bi bi-arrow-left"></i> Seguir comprando
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .cart-btn-ajax {
            background: none;
            border: none;
            color: #555;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .cart-btn-ajax:hover {
            color: #000;
        }

        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .quantity-input {
            -moz-appearance: textfield;
        }
    </style>

    <script>
        function modificarCantidad(carritoId, cambio) {
            const input = document.getElementById(`input-cantidad-${carritoId}`);
            let nuevaCantidad = parseInt(input.value) + cambio;
            const min = parseInt(input.min) || 1;
            const max = parseInt(input.max);

            if (nuevaCantidad >= min && nuevaCantidad <= max) {
                input.value = nuevaCantidad;
                ajaxActualizarCarrito(carritoId, nuevaCantidad);
            }
        }

        function ajaxActualizarCarrito(carritoId, cantidad) {
            const url = "{{ url('/carrito/actualizar') }}";

            // CORRECCIÓN UX: Si el usuario escribe manualmente un número que supera el stock máximo de la variante, lo frena
            const input = document.getElementById(`input-cantidad-${carritoId}`);
            const max = parseInt(input.max);
            if (cantidad > max) {
                cantidad = max;
                input.value = max;
            }

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        _method: 'PUT',
                        carrito_id: carritoId,
                        cantidad: cantidad
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const contenedorItem = document.getElementById(`item-carrito-${carritoId}`);
                    const precioUnitario = parseFloat(contenedorItem.querySelector('.current-price').getAttribute(
                        'data-precio'));

                    const nuevoSubtotal = precioUnitario * cantidad;
                    const elementoSubtotal = document.getElementById(`subtotal-${carritoId}`);
                    const divisa = document.getElementById('total-general-vista').getAttribute('data-divisa');

                    elementoSubtotal.innerText = `${divisa} ${nuevoSubtotal}`;
                    elementoSubtotal.setAttribute('data-subtotal', nuevoSubtotal);

                    let nuevoTotalGeneral = 0;
                    document.querySelectorAll('.clase-subtotales').forEach(span => {
                        nuevoTotalGeneral += parseFloat(span.getAttribute('data-subtotal'));
                    });

                    document.getElementById('total-general-vista').innerText = `${divisa} ${nuevoTotalGeneral}`;
                })
                .catch(error => {
                    console.error('Error al actualizar el carrito:', error);
                });
        }
    </script>
@endsection
