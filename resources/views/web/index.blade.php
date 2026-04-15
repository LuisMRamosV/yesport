@extends('layouts.web')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <!-- Swiper principal -->
        <div class="swiper heroSwiper init-swiper">

            <div class="swiper-wrapper">

                @foreach ($heroProductos as $producto)
                    <div class="swiper-slide">

                        <!-- Hero container dentro de cada slide -->
                        <div class="hero-container">

                            <div class="hero-slide">

                                <div class="hero-content">
                                    <h1 class="hero-title">{{ $producto->nombre }}</h1>

                                    <p class="hero-description">
                                        {{ $producto->descripcion_corta }}
                                    </p>

                                    <div class="hero-actions">
                                        <a href="{{ url('producto/' . $producto->id) }}" class="btn-primary">
                                            Ver producto
                                        </a>
                                    </div>
                                </div>

                                <div class="hero-visuals">

                                    <div class="product-showcase">

                                        <div class="product-card">

                                            <img src="{{ asset('storage/' . optional($producto->imagenes->first())->imagen) }}"
                                                alt="{{ $producto->nombre }}">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

            <!-- Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>

            <!-- Config -->
            <script type="application/json" class="swiper-config">
                {"loop":true,"speed":800,"autoplay":{"delay":5000},"pagination":{"el":".swiper-pagination","clickable":true},"navigation":{"nextEl":".swiper-button-next","prevEl":".swiper-button-prev"}}
            </script>

        </div>

    </section>
    <!-- /Hero Section -->


    <!-- Best Sellers Section -->
    <section id="best-sellers" class="best-sellers section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Lo más vendido</h2>
            <p>Explora nuestros productos.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-5">


                <!-- Producto -->
                @foreach ($productos as $producto)
                    <div class="col-lg-3 col-md-6">
                        <div class="product-item">
                            <div class="product-image">
                                @php
                                    $imagen_producto = $producto->imagenes->first();
                                    $imagen = $imagen_producto->imagen ?? '';

                                @endphp
                                <img src="{{ asset('storage/' . $imagen) }}" alt="Product Image" class="img-fluid"
                                    loading="lazy">
                                <div class="product-actions">

                                    {{-- favoritos --}}
                                    <form action="{{ url('/favoritos') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                        <button type="submit" class="action-btn wishlist-btn">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </form>

                                    <a href="{{ url('/producto/' . $producto->id) }}" class="action-btn quickview-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <form action="{{ url('/carrito/agregar') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button class="cart-btn">Agregar al carrito</button>
                                </form>


                            </div>
                            <div class="product-info">
                                <div class="product-category">{{ $producto->nombre }}</div>
                                <h4 class="product-name">
                                    <a
                                        href="{{ url('/producto/' . $producto->id) }}">{{ $producto->descripcion_corta }}</a>
                                </h4>
                                <div class="product-rating">
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </div>
                                    <span class="rating-count">(38)</span>
                                    <span class="badge bg-danger">{{ $producto->stock }} disponibles</span>
                                </div>
                                <div class="product-price">
                                    {{-- <span class="old-price">$240.00</span> --}}
                                    <span
                                        class="current-price">{{ $ajuste->divisa . ' ' . $producto->precio_compra }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
                <!-- End Product0 -->
                {{-- Paginacion --}}
                @if ($productos->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                        <div class="text-muted">
                            Mostrando {{ $productos->firstItem() }} a {{ $productos->lastItem() }} de
                            {{ $productos->total() }}
                            productos
                        </div>
                        <div>
                            {{ $productos->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif


            </div>
        </div>
    </section><!-- /Best Sellers Section -->
@endsection
