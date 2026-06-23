@extends('layouts.web')

@section('content')
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Detalles del producto: {{ $producto->nombre }}</h1>
            </div>
        </div>
        <section id="product-details" class="product-details section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row g-4">
                    <div class="col-lg-7" data-aos="zoom-in" data-aos-delay="150">
                        <div class="product-gallery">
                            <div class="main-showcase">
                                <div class="image-zoom-container">

                                    @php
                                        $imagen_producto = $producto->imagenes->first();
                                        $imagen = $imagen_producto->imagen ?? '';
                                    @endphp

                                    <img src="{{ asset('storage/' . $imagen) }}" alt="Product Main"
                                        class="img-fluid main-product-image drift-zoom" id="main-product-image"
                                        data-zoom="{{ asset('storage/' . $imagen) }}">

                                    <div class="image-navigation">
                                        <button class="nav-arrow prev-image image-nav-btn prev-image" type="button">
                                            <i class="bi bi-chevron-left"></i>
                                        </button>
                                        <button class="nav-arrow next-image image-nav-btn next-image" type="button">
                                            <i class="bi bi-chevron-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="thumbnail-grid">
                                @foreach ($producto->imagenes as $item)
                                    <div class="thumbnail-wrapper thumbnail-item active"
                                        data-image="{{ asset('storage/' . $item->imagen) }}">
                                        <img src="{{ asset('storage/' . $item->imagen) }}" lt="{{ $loop->iteration }}"
                                            alt="Produt thumbnail" class="img-fluid">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
                        <div class="product-details">
                            <div class="product-badge-container">
                                <span class="badge-category">{{ $producto->categoria->nombre }}</span>
                                <div class="rating-group">
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </div>
                                    <span class="review-text">(127 reviews)</span>
                                </div>
                            </div>

                            <h1 class="product-name">{{ $producto->nombre }}</h1>

                            <div class="pricing-section">
                                <div class="price-display">
                                    <span class="sale-price">{{ $ajuste->divisa . ' ' . $producto->precio_compra }}</span>
                                </div>
                            </div>

                            <div class="product-description">
                                <p>{{ $producto->descripcion_larga }}</p>
                            </div>

                            <div class="availability-status">
                                <div class="stock-indicator">
                                    <i class="bi bi-check-circle-fill"></i>
                                    {{-- 1. Se agrega id="stock-dinamico-txt" para cambiar el texto desde JS --}}
                                    <span class="stock-text" id="stock-dinamico-txt">{{ $producto->stock }}
                                        disponibles</span>
                                </div>
                            </div>

                            <div class="variant-section">
                                <div class="color-selection mb-4">
                                    <label class="variant-label">Colores disponibles:</label>
                                    <div class="color-grid" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                        @php
                                            $coloresUnicos = $producto->variaciones->unique('color_id');
                                        @endphp

                                        @foreach ($coloresUnicos as $index => $variacion)
                                            @if ($variacion->color)
                                                <div class="color-chip {{ $index === 0 ? 'active' : '' }}"
                                                    data-id="{{ $variacion->color_id }}"
                                                    data-color="{{ $variacion->color->nombre }}"
                                                    style="background: {{ $variacion->color->codigo_hex }};  cursor: pointer; position: relative;">
                                                    <span class="selection-check"><i class="bi bi-check"></i></span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="selected-variant mt-2">
                                        Seleccionado: <span
                                            id="color-seleccionado-txt">{{ $coloresUnicos->first()?->color?->nombre ?? 'Ninguno' }}</span>
                                    </div>
                                </div>

                                <div class="talla-selection">
                                    <label class="variant-label">Tallas disponibles:</label>
                                    <div class="color-grid" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                        @php
                                            $tallasUnicas = $producto->variaciones->unique('talla_id');
                                        @endphp

                                        @foreach ($tallasUnicas as $index => $variacion)
                                            @if ($variacion->talla)
                                                <div class="color-chip talla-chip" data-id="{{ $variacion->talla_id }}"
                                                    data-talla="{{ $variacion->talla->nombre }}"
                                                    style="background: #f8f9fa; color: #212529; border: 1px solid #dee2e6; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.85rem; position: relative; border-radius: 4px; cursor: pointer; user-select: none;">
                                                    {{ $variacion->talla->nombre }}
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="selected-variant mt-2">
                                        Talla: <span id="talla-seleccionada-txt">Ninguna</span>
                                    </div>
                                </div>

                                {{-- Mensaje de alerta de stock opcional --}}
                                <div id="stock-alerta-msj" class="text-danger fw-bold mt-2" style="display: none;">
                                    <i class="bi bi-exclamation-triangle"></i> Combinación sin stock disponible en este
                                    momento.
                                </div>
                            </div>

                            <style>
                                .talla-chip.active {
                                    border-color: #212529 !important;
                                    background-color: #81ffc0a1 !important;
                                    box-shadow: 0 0 0 1px #212921;
                                }

                                .talla-chip.disabled-variant {
                                    opacity: 0.25;
                                    background-color: #e9ecef !important;
                                    border-color: #dee2e6 !important;
                                    color: #6c757d !important;
                                    cursor: not-allowed !important;
                                    pointer-events: none;
                                    text-decoration: line-through;
                                }

                                .botones-compra-flex {
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    width: 100%;
                                }
                            </style>

                            <div class="purchase-section mt-4">
                                <div style="display: flex; align-items: flex-end; gap: 12px; width: 100%;">

                                    {{-- Formulario para el Carrito --}}
                                    <form action="{{ url('/carrito/agregar') }}" method="POST"
                                        style="flex-grow: 1; margin: 0;">
                                        @csrf

                                        <div class="quantity-control mb-3">
                                            <label class="control-label">Cantidad:</label>
                                            <div class="quantity-input-group">
                                                <div class="quantity-selector">
                                                    <button class="quantity-btn decrease" type="button">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    {{-- 2. Se agrega id="cantidad_input" para limitar el número máximo desde JS --}}
                                                    <input type="number" name="cantidad" id="cantidad_input"
                                                        class="quantity-input" value="1" min="1"
                                                        max="{{ $producto->stock }}">
                                                    <button class="quantity-btn increase" type="button">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="action-buttons">
                                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">

                                            <input type="hidden" name="color_id" id="color_seleccionado_input"
                                                value="{{ $coloresUnicos->first()?->color_id }}">
                                            {{-- 3. Se inicializa el valor con la primera talla única disponible por defecto --}}
                                            <input type="hidden" name="talla_id" id="talla_seleccionada_input"
                                                value="{{ $tallasUnicas->first()?->talla_id }}">

                                            <button type="submit" class="btn primary-action w-100"
                                                id="btn-agregar-carrito"
                                                style="height: 55px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                                <i class="bi bi-bag-plus"></i> Agregar al carrito
                                            </button>
                                        </div>
                                    </form>

                                    {{-- Formulario para Favoritos --}}
                                    <form action="{{ url('/favoritos') }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <div class="action-buttons">
                                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                            <button type="submit" class="btn icon-action"
                                                style="height: 60px; width: 60px; display: flex; align-items: center; justify-content: center; padding: 0;">
                                                <i class="bi bi-heart" style="font-size: 1.2rem;"></i>
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <div class="benefits-list">
                            <div class="benefit-item">
                                <i class="bi bi-truck"></i>
                                <span>Entrega gratuita en pedidos superiores a $75</span>
                            </div>
                            <div class="benefit-item">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>Devoluciones sin complicaciones de 45 días</span>
                            </div>
                            <div class="benefit-item">
                                <i class="bi bi-shield-check"></i>
                                <span>Garantía del fabricante de 3 años</span>
                            </div>
                            <div class="benefit-item">
                                <i class="bi bi-headset"></i>
                                <span>Atención al cliente 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-12">
                        <div class="info-tabs-container">
                            <nav class="tabs-navigation nav">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#ecommerce-product-details-5-overview"
                                    type="button">Descripción</button>
                                <button class="nav-link" data-bs-toggle="tab"
                                    data-bs-target="#ecommerce-product-details-5-technical" type="button">Detalles
                                    técnicos</button>
                                <button class="nav-link" data-bs-toggle="tab"
                                    data-bs-target="#ecommerce-product-details-5-customer-reviews" type="button">Reseñas
                                    (127)</button>
                            </nav>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="ecommerce-product-details-5-overview">
                                    <div class="overview-content">
                                        <div class="row g-4">
                                            <div class="col-lg-8">
                                                <div class="content-section">
                                                    <h3>Descripción general del producto</h3>
                                                    <p>{{ $producto->descripcion_larga }}</p>

                                                    <h4>Key Highlights</h4>
                                                    <div class="highlights-grid">
                                                        <div class="highlight-card">
                                                            <i class="bi bi-volume-up"></i>
                                                            <h5>Superior Audio</h5>
                                                            <p>Ut enim ad minima veniam quis nostrum exercitationem</p>
                                                        </div>
                                                        <div class="highlight-card">
                                                            <i class="bi bi-battery-charging"></i>
                                                            <h5>Long Battery</h5>
                                                            <p>Excepteur sint occaecat cupidatat non proident</p>
                                                        </div>
                                                        <div class="highlight-card">
                                                            <i class="bi bi-wifi"></i>
                                                            <h5>Wireless Tech</h5>
                                                            <p>Duis aute irure dolor in reprehenderit in voluptate</p>
                                                        </div>
                                                        <div class="highlight-card">
                                                            <i class="bi bi-person-check"></i>
                                                            <h5>Comfort Fit</h5>
                                                            <p>Lorem ipsum dolor sit amet consectetur adipiscing</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4">
                                                <div class="package-contents">
                                                    <h4>Package Contents</h4>
                                                    <ul class="contents-list">
                                                        <li><i class="bi bi-check-circle"></i>Premium Audio Device</li>
                                                        <li><i class="bi bi-check-circle"></i>Premium Carrying Case</li>
                                                        <li><i class="bi bi-check-circle"></i>USB-C Fast Charging Cable
                                                        </li>
                                                        <li><i class="bi bi-check-circle"></i>3.5mm Audio Connector</li>
                                                        <li><i class="bi bi-check-circle"></i>Quick Start Guide</li>
                                                        <li><i class="bi bi-check-circle"></i>Warranty Documentation</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="ecommerce-product-details-5-technical">
                                    <div class="technical-content">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <div class="tech-group">
                                                    <h4>Audio Specifications</h4>
                                                    <div class="spec-table">
                                                        <div class="spec-row">
                                                            <span class="spec-name">Frequency Range</span>
                                                            <span class="spec-value">15Hz - 25kHz</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Driver Diameter</span>
                                                            <span class="spec-value">50mm Dynamic</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Sensitivity</span>
                                                            <span class="spec-value">98dB SPL</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Impedance</span>
                                                            <span class="spec-value">24 Ohm</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">THD</span>
                                                            <span class="spec-value">&lt; 0.5%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="tech-group">
                                                    <h4>Connectivity &amp; Power</h4>
                                                    <div class="spec-table">
                                                        <div class="spec-row">
                                                            <span class="spec-name">Wireless Protocol</span>
                                                            <span class="spec-value">Bluetooth 5.3</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Range</span>
                                                            <span class="spec-value">Up to 30ft (10m)</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Battery Capacity</span>
                                                            <span class="spec-value">800mAh Li-ion</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Usage Time</span>
                                                            <span class="spec-value">35+ hours</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Charge Time</span>
                                                            <span class="spec-value">2.5 hours</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="tech-group">
                                                    <h4>Physical Dimensions</h4>
                                                    <div class="spec-table">
                                                        <div class="spec-row">
                                                            <span class="spec-name">Weight</span>
                                                            <span class="spec-value">285g</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Dimensions</span>
                                                            <span class="spec-value">190 x 165 x 82mm</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Ear Cup Material</span>
                                                            <span class="spec-value">Memory Foam</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Headband</span>
                                                            <span class="spec-value">Adjustable Steel</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="tech-group">
                                                    <h4>Advanced Features</h4>
                                                    <div class="spec-table">
                                                        <div class="spec-row">
                                                            <span class="spec-name">Noise Cancellation</span>
                                                            <span class="spec-value">Hybrid ANC</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Voice Assistant</span>
                                                            <span class="spec-value">Siri &amp; Google</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Microphone Type</span>
                                                            <span class="spec-value">Dual Array</span>
                                                        </div>
                                                        <div class="spec-row">
                                                            <span class="spec-name">Water Rating</span>
                                                            <span class="spec-value">IPX5</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="ecommerce-product-details-5-customer-reviews">
                                    <div class="reviews-content">
                                        <div class="reviews-header">
                                            <div class="rating-overview">
                                                <div class="average-score">
                                                    <div class="score-display">4.6</div>
                                                    <div class="score-stars">
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-fill"></i>
                                                        <i class="bi bi-star-half"></i>
                                                    </div>
                                                    <div class="total-reviews">127 customer reviews</div>
                                                </div>

                                                <div class="rating-distribution">
                                                    <div class="rating-row">
                                                        <span class="stars-label">5★</span>
                                                        <div class="progress-container">
                                                            <div class="progress-fill" style="width: 68%;"></div>
                                                        </div>
                                                        <span class="count-label">86</span>
                                                    </div>
                                                    <div class="rating-row">
                                                        <span class="stars-label">4★</span>
                                                        <div class="progress-container">
                                                            <div class="progress-fill" style="width: 22%;"></div>
                                                        </div>
                                                        <span class="count-label">28</span>
                                                    </div>
                                                    <div class="rating-row">
                                                        <span class="stars-label">3★</span>
                                                        <div class="progress-container">
                                                            <div class="progress-fill" style="width: 6%;"></div>
                                                        </div>
                                                        <span class="count-label">8</span>
                                                    </div>
                                                    <div class="rating-row">
                                                        <span class="stars-label">2★</span>
                                                        <div class="progress-container">
                                                            <div class="progress-fill" style="width: 3%;"></div>
                                                        </div>
                                                        <span class="count-label">4</span>
                                                    </div>
                                                    <div class="rating-row">
                                                        <span class="stars-label">1★</span>
                                                        <div class="progress-container">
                                                            <div class="progress-fill" style="width: 1%;"></div>
                                                        </div>
                                                        <span class="count-label">1</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="write-review-cta">
                                                <h4>Share Your Experience</h4>
                                                <p>Help others make informed decisions</p>
                                                <button class="btn review-btn">Write Review</button>
                                            </div>
                                        </div>

                                        <div class="customer-reviews-list">
                                            <div class="review-card">
                                                <div class="reviewer-profile">
                                                    <img src="assets/img/person/person-f-3.webp" alt="Customer"
                                                        class="profile-pic">
                                                    <div class="profile-details">
                                                        <div class="customer-name">Sarah Martinez</div>
                                                        <div class="review-meta">
                                                            <div class="review-stars">
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                            </div>
                                                            <span class="review-date">March 28, 2024</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h5 class="review-headline">Outstanding audio quality and comfort</h5>
                                                <div class="review-text">
                                                    <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                        accusantium doloremque laudantium, totam rem aperiam. Eaque ipsa
                                                        quae ab
                                                        illo inventore veritatis et quasi architecto beatae vitae dicta sunt
                                                        explicabo.</p>
                                                </div>
                                                <div class="review-actions">
                                                    <button class="action-btn"><i class="bi bi-hand-thumbs-up"></i>
                                                        Helpful
                                                        (12)</button>
                                                    <button class="action-btn"><i class="bi bi-chat-dots"></i>
                                                        Reply</button>
                                                </div>
                                            </div>

                                            <div class="review-card">
                                                <div class="reviewer-profile">
                                                    <img src="assets/img/person/person-m-5.webp" alt="Customer"
                                                        class="profile-pic">
                                                    <div class="profile-details">
                                                        <div class="customer-name">David Chen</div>
                                                        <div class="review-meta">
                                                            <div class="review-stars">
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star"></i>
                                                            </div>
                                                            <span class="review-date">March 15, 2024</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h5 class="review-headline">Great value, minor connectivity issues</h5>
                                                <div class="review-text">
                                                    <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut
                                                        fugit, sed quia consequuntur magni dolores eos qui ratione
                                                        voluptatem
                                                        sequi nesciunt. Overall satisfied with the purchase.</p>
                                                </div>
                                                <div class="review-actions">
                                                    <button class="action-btn"><i class="bi bi-hand-thumbs-up"></i>
                                                        Helpful
                                                        (8)</button>
                                                    <button class="action-btn"><i class="bi bi-chat-dots"></i>
                                                        Reply</button>
                                                </div>
                                            </div>

                                            <div class="review-card">
                                                <div class="reviewer-profile">
                                                    <img src="assets/img/person/person-f-7.webp" alt="Customer"
                                                        class="profile-pic">
                                                    <div class="profile-details">
                                                        <div class="customer-name">Emily Rodriguez</div>
                                                        <div class="review-meta">
                                                            <div class="review-stars">
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                                <i class="bi bi-star-fill"></i>
                                                            </div>
                                                            <span class="review-date">February 22, 2024</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h5 class="review-headline">Perfect for work-from-home setup</h5>
                                                <div class="review-text">
                                                    <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui
                                                        blanditiis
                                                        praesentium voluptatum deleniti atque corrupti quos dolores et quas
                                                        molestias excepturi sint occaecati cupiditate non provident.</p>
                                                </div>
                                                <div class="review-actions">
                                                    <button class="action-btn"><i class="bi bi-hand-thumbs-up"></i>
                                                        Helpful
                                                        (15)</button>
                                                    <button class="action-btn"><i class="bi bi-chat-dots"></i>
                                                        Reply</button>
                                                </div>
                                            </div>

                                            <div class="load-more-section">
                                                <button class="btn load-more-reviews">Show More Reviews</button>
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
    </main>

    {{-- Script para selección de variantes --}}
    <script>
        // Inyectamos todas las variaciones del producto desde PHP (Laravel) a JavaScript
        const variacionesProducto = @json($producto->variaciones);

        // Función encargada de evaluar y actualizar el estado de las tallas según el color activo
        function actualizarTallasDisponibles() {
            // Buscamos el chip de color que tiene la clase 'active' en este momento
            const colorActivo = document.querySelector('.color-chip:not(.talla-chip).active');
            if (!colorActivo) return;

            // Obtenemos su ID (convertido a entero para comparar correctamente)
            const colorId = parseInt(colorActivo.getAttribute('data-id'));

            // Sincronizar el input oculto del formulario con el ID del color activo
            document.getElementById('color_seleccionado_input').value = colorId;

            // Filtramos las variaciones del producto que correspondan a este color y tengan stock mayor a 0
            const variacionesConStock = variacionesProducto.filter(v => parseInt(v.color_id) === colorId && parseInt(v
                .stock) > 0);

            // Creamos una lista con los IDs de las tallas que sí tienen inventario disponible para este color
            const tallaIdsConStock = variacionesConStock.map(v => parseInt(v.talla_id));

            let primeraTallaSeleccionada = false;

            // Recorremos todos los chips de las tallas para activarlos o deshabilitarlos
            document.querySelectorAll('.talla-chip').forEach(chip => {
                const tallaId = parseInt(chip.getAttribute('data-id'));

                if (tallaIdsConStock.includes(tallaId)) {
                    // Si la talla tiene stock con este color, la habilitamos quitando la opacidad/bloqueo
                    chip.classList.remove('disabled-variant');

                    // Estrategia UX: Autoseleccionamos la primera talla válida que encontremos disponible
                    if (!primeraTallaSeleccionada) {
                        // Limpiamos la clase active de todas las tallas antes de marcar la primera con stock
                        document.querySelectorAll('.talla-chip').forEach(c => c.classList.remove('active'));

                        chip.classList.add('active');
                        document.getElementById('talla-seleccionada-txt').textContent = chip.getAttribute(
                            'data-talla');

                        // Sincronizamos el input oculto de la talla con el ID autoseleccionado
                        document.getElementById('talla_seleccionada_input').value = tallaId;
                        primeraTallaSeleccionada = true;
                    }
                } else {
                    // Si esta combinación de talla no tiene stock para el color actual, la deshabilitamos
                    chip.classList.remove('active');
                    chip.classList.add('disabled-variant');
                }
            });

            // ACTUALIZACIÓN DEL STOCK EN TIEMPO REAL (AUTOSELECCIÓN)
            const tallaActiva = document.querySelector('.talla-chip.active');
            const stockTextElement = document.getElementById('stock-dinamico-txt');
            const cantidadInput = document.getElementById('cantidad_input');

            if (tallaActiva) {
                const tallaId = parseInt(tallaActiva.getAttribute('data-id'));
                // Buscamos la variación exacta (Color + Talla)
                const variacionExacta = variacionesProducto.find(v => parseInt(v.color_id) === colorId && parseInt(v
                    .talla_id) === tallaId);

                if (variacionExacta) {
                    const stockReal = parseInt(variacionExacta.stock);

                    // Cambiamos el texto visual de las unidades disponibles
                    if (stockTextElement) {
                        stockTextElement.textContent = `${stockReal} disponibles`;
                    }

                    // Modificamos el valor máximo permitido en el input numérico
                    if (cantidadInput) {
                        cantidadInput.setAttribute('max', stockReal);
                        if (parseInt(cantidadInput.value) > stockReal) {
                            cantidadInput.value = stockReal; // Si el número era mayor, lo ajusta al tope real
                        }
                    }
                }
            }

            // Manejo alternativo si por alguna razón ese color no tuviera stock en ninguna de sus tallas
            const alertaMsj = document.getElementById('stock-alerta-msj');
            const btnCarrito = document.getElementById('btn-agregar-carrito');

            if (!primeraTallaSeleccionada) {
                document.getElementById('talla-seleccionada-txt').textContent = "No disponible";
                document.getElementById('talla_seleccionada_input').value =
                ""; // Vaciamos el input si no hay variantes válidas
                if (stockTextElement) stockTextElement.textContent = "0 disponibles";
                if (alertaMsj) alertaMsj.style.display = 'block';
                if (btnCarrito) btnCarrito.disabled = true; // Bloqueamos botón de compra
                if (cantidadInput) {
                    cantidadInput.setAttribute('max', 0);
                    cantidadInput.value = 1;
                }
            } else {
                if (alertaMsj) alertaMsj.style.display = 'none';
                if (btnCarrito) btnCarrito.disabled = false; // Desbloqueamos botón de compra
            }
        }

        // Lógica para cambios de Color
        document.querySelectorAll('.color-chip:not(.talla-chip)').forEach(chip => {
            chip.addEventListener('click', function() {
                // Quita active de todos los chips de color
                document.querySelectorAll('.color-chip:not(.talla-chip)').forEach(c => {
                    c.classList.remove('active');
                });

                // Activa solo el clickeado
                this.classList.add('active');

                // Actualiza el nombre del color dinámicamente en el texto descriptivo
                const nombreColor = this.getAttribute('data-color');
                document.getElementById('color-seleccionado-txt').textContent = nombreColor;

                // Sincronizar el input oculto de color inmediatamente al hacer click
                const idColor = this.getAttribute('data-id');
                document.getElementById('color_seleccionado_input').value = idColor;

                // ¡CRUCIAL!: Cada vez que el usuario cambie de color, recalculamos la disponibilidad de las tallas e inputs
                actualizarTallasDisponibles();
            });
        });

        // Lógica para cambios de Talla de forma manual
        document.querySelectorAll('.talla-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                // Evitamos que interactúe si la talla está deshabilitada (sin stock para el color actual)
                if (this.classList.contains('disabled-variant')) return;

                // Quita active de todos los chips de talla
                document.querySelectorAll('.talla-chip').forEach(c => {
                    c.classList.remove('active');
                });

                // Activa solo el clickeado
                this.classList.add('active');

                // Actualiza el texto de la talla dinámicamente y el ID del input oculto
                const nombreTalla = this.getAttribute('data-talla');
                const tallaId = this.getAttribute('data-id');

                document.getElementById('talla-seleccionada-txt').textContent = nombreTalla;
                document.getElementById('talla_seleccionada_input').value = tallaId;

                // RECALCULAR STOCK INMEDIATAMENTE AL CAMBIAR TALLA MANUALMENTE
                const colorActivo = document.querySelector('.color-chip:not(.talla-chip).active');
                if (colorActivo) {
                    const colorId = parseInt(colorActivo.getAttribute('data-id'));
                    const variacionExacta = variacionesProducto.find(v => parseInt(v.color_id) ===
                        colorId && parseInt(v.talla_id) === parseInt(tallaId));

                    if (variacionExacta) {
                        const stockReal = parseInt(variacionExacta.stock);
                        const stockTextElement = document.getElementById('stock-dinamico-txt');
                        const cantidadInput = document.getElementById('cantidad_input');

                        if (stockTextElement) stockTextElement.textContent = `${stockReal} disponibles`;
                        if (cantidadInput) {
                            cantidadInput.setAttribute('max', stockReal);
                            if (parseInt(cantidadInput.value) > stockReal) {
                                cantidadInput.value = stockReal;
                            }
                        }
                    }
                }
            });
        });

        // Evento inicial al cargar el documento
        document.addEventListener("DOMContentLoaded", function() {
            actualizarTallasDisponibles();
        });
    </script>
@endsection
