@extends('layouts.web')

@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Tienda</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Inicio</a></li>
                        <li class="current">Tienda</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <div class="container">
            <div class="row">
                <div class="col-lg-4 sidebar">
                    <div class="widgets-container">

                        <!-- Product Categories Widget -->
                        <div class="product-categories-widget widget-item">
                            <h3 class="widget-title">Categorías</h3>
                            <ul class="category-tree list-unstyled mb-0">
                                <li class="category-item mb-3">
                                    <div class="d-flex justify-content-between align-items-center category-header">
                                        <a href="{{ route('tienda.index') }}" class="category-link fw-bold">
                                            <i class="bi bi-grid-fill me-2"></i>Ver Todo el Catálogo
                                        </a>
                                    </div>
                                </li>
                                @foreach ($categorias_menu as $super)
                                    <li class="category-item">
                                        <div class="d-flex justify-content-between align-items-center category-header collapsed"
                                            data-bs-toggle="collapse" data-bs-target="#categories-super-{{ $super->id }}"
                                            aria-expanded="false" aria-controls="categories-super-{{ $super->id }}">

                                            <a href="{{ route('tienda.index', ['supercategoria' => $super->id]) }}"
                                                class="category-link">
                                                {{ $super->nombre }}
                                            </a>

                                            <span class="category-toggle">
                                                <i class="bi bi-chevron-down"></i>
                                                <i class="bi bi-chevron-up"></i>
                                            </span>
                                        </div>

                                        <ul id="categories-super-{{ $super->id }}"
                                            class="subcategory-list list-unstyled collapse ps-3 mt-2">

                                            @foreach ($super->subcategorias as $sub)
                                                <li class="mb-2 mt-2">
                                                    <a href="{{ route('tienda.index', ['subcategoria' => $sub->id]) }}"
                                                        class="subcategory-link fw-semibold text-secondary small d-block border-bottom pb-1 mb-1">
                                                        {{ $sub->nombre }}
                                                    </a>

                                                    <ul class="list-unstyled ps-2">
                                                        @foreach ($sub->categorias as $cat)
                                                            <li class="py-1">
                                                                <a href="{{ route('tienda.index', ['categoria' => $cat->id]) }}"
                                                                    class="subcategory-link text-dark small">
                                                                    • {{ $cat->nombre }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @endforeach

                                        </ul>
                                    </li>
                                @endforeach

                            </ul>
                        </div><!--/Product Categories Widget -->


                        <!-- Brand Filter Widget -->
                        <h3 class="brand-filter-widget widget-item">Filter by Brand</h3><!--/Brand Filter Widget -->
                        <!-- Color Filter Widget -->
                        <div class="color-filter-widget widget-item">
                            <h3 class="widget-title">Filter by Color</h3>
                            <div class="color-filter-content">
                                <div class="color-options">
                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="black" id="color-black">
                                        <label class="form-check-label" for="color-black">
                                            <span class="color-swatch" style="background-color: #000000;"
                                                title="Black"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="white" id="color-white">
                                        <label class="form-check-label" for="color-white">
                                            <span class="color-swatch" style="background-color: #ffffff;"
                                                title="White"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="red" id="color-red">
                                        <label class="form-check-label" for="color-red">
                                            <span class="color-swatch" style="background-color: #e74c3c;"
                                                title="Red"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="blue" id="color-blue">
                                        <label class="form-check-label" for="color-blue">
                                            <span class="color-swatch" style="background-color: #3498db;"
                                                title="Blue"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="green" id="color-green">
                                        <label class="form-check-label" for="color-green">
                                            <span class="color-swatch" style="background-color: #2ecc71;"
                                                title="Green"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="yellow" id="color-yellow">
                                        <label class="form-check-label" for="color-yellow">
                                            <span class="color-swatch" style="background-color: #f1c40f;"
                                                title="Yellow"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="purple"
                                            id="color-purple">
                                        <label class="form-check-label" for="color-purple">
                                            <span class="color-swatch" style="background-color: #9b59b6;"
                                                title="Purple"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="orange"
                                            id="color-orange">
                                        <label class="form-check-label" for="color-orange">
                                            <span class="color-swatch" style="background-color: #e67e22;"
                                                title="Orange"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="pink" id="color-pink">
                                        <label class="form-check-label" for="color-pink">
                                            <span class="color-swatch" style="background-color: #fd79a8;"
                                                title="Pink"></span>
                                        </label>
                                    </div>

                                    <div class="form-check color-option">
                                        <input class="form-check-input" type="checkbox" value="brown" id="color-brown">
                                        <label class="form-check-label" for="color-brown">
                                            <span class="color-swatch" style="background-color: #795548;"
                                                title="Brown"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="filter-actions mt-3">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">Clear All</button>
                                    <button type="button" class="btn btn-sm btn-primary">Apply Filter</button>
                                </div>
                            </div>
                        </div><!--/Color Filter Widget -->
                        <!-- Brand Filter Widget -->
                        <div class="brand-filter-widget widget-item">
                            <h3 class="widget-title">Filter by Brand</h3>
                            <div class="brand-filter-content">
                                <div class="brand-search">
                                    <input type="text" class="form-control" placeholder="Search brands...">
                                    <i class="bi bi-search"></i>
                                </div>

                                <div class="brand-list">
                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand1">
                                            <label class="form-check-label" for="brand1">
                                                Nike
                                                <span class="brand-count">(24)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand2">
                                            <label class="form-check-label" for="brand2">
                                                Adidas
                                                <span class="brand-count">(18)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand3">
                                            <label class="form-check-label" for="brand3">
                                                Puma
                                                <span class="brand-count">(12)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand4">
                                            <label class="form-check-label" for="brand4">
                                                Reebok
                                                <span class="brand-count">(9)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand5">
                                            <label class="form-check-label" for="brand5">
                                                Under Armour
                                                <span class="brand-count">(7)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand6">
                                            <label class="form-check-label" for="brand6">
                                                New Balance
                                                <span class="brand-count">(6)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand7">
                                            <label class="form-check-label" for="brand7">
                                                Converse
                                                <span class="brand-count">(5)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="brand-item">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="brand8">
                                            <label class="form-check-label" for="brand8">
                                                Vans
                                                <span class="brand-count">(4)</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="brand-actions">
                                    <button class="btn btn-sm btn-outline-primary">Apply Filter</button>
                                    <button class="btn btn-sm btn-link">Clear All</button>
                                </div>
                            </div>
                        </div><!--/Brand Filter Widget -->
                    </div>
                </div>

                <div class="col-lg-8">
                    <!-- Category Header Section -->
                    <section id="category-header" class="category-header section">
                        <div class="container" data-aos="fade-up">
                            <form action="{{ route('tienda.index') }}" method="GET" class="filter-container mb-4"
                                data-aos="fade-up" data-aos-delay="100">

                                {{-- Mantenemos los filtros de categorías activos si existen en la URL --}}
                                @if (request('supercategoria'))
                                    <input type="hidden" name="supercategoria" value="{{ request('supercategoria') }}">
                                @endif
                                @if (request('subcategoria'))
                                    <input type="hidden" name="subcategoria" value="{{ request('subcategoria') }}">
                                @endif
                                @if (request('categoria'))
                                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                                @endif

                                <div class="row g-3">
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="filter-item search-form">
                                            <label for="productSearch" class="form-label">Buscar productos:</label>
                                            <div class="input-group">
                                                <input type="text" name="search" class="form-control"
                                                    id="productSearch" value="{{ request('search') }}"
                                                    placeholder="Search for products..." aria-label="Search for products">
                                                <button class="btn search-btn" type="submit">
                                                    <i class="bi bi-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-2">
                                        <div class="filter-item">
                                            <label for="priceRange" class="form-label">Rango de precios: </label>
                                            <select name="precio" class="form-select" id="priceRange"
                                                onchange="this.form.submit()">
                                                <option value="" {{ request('precio') == '' ? 'selected' : '' }}>
                                                    Todos los Precios</option>
                                                <option value="Menos_50k"
                                                    {{ request('precio') == 'Menos_50k' ? 'selected' : '' }}>Menos de
                                                    $50.000</option>
                                                <option value="50k_100k"
                                                    {{ request('precio') == '50k_100k' ? 'selected' : '' }}>$50.000 a
                                                    $100.000</option>
                                                <option value="100k_200k"
                                                    {{ request('precio') == '100k_200k' ? 'selected' : '' }}>$100.000 a
                                                    $200.000</option>
                                                <option value="200k_500k"
                                                    {{ request('precio') == '200k_500k' ? 'selected' : '' }}>$200.000 a
                                                    $500.000</option>
                                                <option value="500k_superior"
                                                    {{ request('precio') == '500k_superior' ? 'selected' : '' }}>$500.000 o
                                                    más</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-2">
                                        <div class="filter-item">
                                            <label for="sortBy" class="form-label">Ordenar por:</label>
                                            <select name="orden" class="form-select" id="sortBy"
                                                onchange="this.form.submit()">
                                                <option value="featured"
                                                    {{ request('orden') == 'featured' ? 'selected' : '' }}>
                                                    Destacados
                                                </option>
                                                <option value="price_low"
                                                    {{ request('orden') == 'price_low' ? 'selected' : '' }}>
                                                    Precio: Menor a Mayor
                                                </option>
                                                <option value="price_high"
                                                    {{ request('orden') == 'price_high' ? 'selected' : '' }}>
                                                    Precio: Mayor a Menor
                                                </option>
                                                <option value="rating"
                                                    {{ request('orden') == 'rating' ? 'selected' : '' }}>
                                                    Mejor Calificados
                                                </option>
                                                <option value="newest"
                                                    {{ request('orden') == 'newest' ? 'selected' : '' }}>
                                                    Más Recientes
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div id="contenedor-etiquetas">
                                    {{-- Aquí va todo tu bloque de Sección de Etiquetas de Filtros Activos Dinámicos --}}
                                    {{-- Sección de Etiquetas de Filtros Activos Dinámicos --}}
                                    @if (request()->filled('search') ||
                                            request()->filled('precio') ||
                                            request()->filled('orden') ||
                                            request()->filled('supercategoria') ||
                                            request()->filled('subcategoria') ||
                                            request()->filled('categoria'))
                                        <div class="row mt-3">
                                            <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                                                <div class="active-filters">
                                                    <span class="active-filter-label">Filtro activo:</span>
                                                    <div class="filter-tags">

                                                        {{-- Filtro de Búsqueda por Texto --}}
                                                        @if (request()->filled('search'))
                                                            <span class="filter-tag">
                                                                Búsqueda: "{{ request('search') }}"
                                                                <a href="{{ route('tienda.index', request()->except('search')) }}"
                                                                    class="filter-remove text-decoration-none text-reset">
                                                                    <i class="bi bi-x"></i>
                                                                </a>
                                                            </span>
                                                        @endif

                                                        {{-- Filtro de Rango de Precios --}}
                                                        @if (request()->filled('precio'))
                                                            <span class="filter-tag">
                                                                Precio:
                                                                @switch(request('precio'))
                                                                    @case('Menos_50k')
                                                                        Menos de $50.000
                                                                    @break

                                                                    @case('50k_100k')
                                                                        $50.000 a $100.000
                                                                    @break

                                                                    @case('100k_200k')
                                                                        $100.000 a $200.000
                                                                    @break

                                                                    @case('200k_500k')
                                                                        $200.000 a $500.000
                                                                    @break

                                                                    @case('500k_superior')
                                                                        $500.000 o más
                                                                    @break

                                                                    @default
                                                                        {{ str_replace('_', ' ', request('precio')) }}
                                                                @endswitch
                                                                <a href="{{ route('tienda.index', request()->except('precio')) }}"
                                                                    class="filter-remove text-decoration-none text-reset">
                                                                    <i class="bi bi-x"></i>
                                                                </a>
                                                            </span>
                                                        @endif

                                                        {{-- Filtro de Supercategoría --}}
                                                        @if (request()->filled('supercategoria'))
                                                            @php
                                                                $superActiva = $categorias_menu->firstWhere(
                                                                    'id',
                                                                    request('supercategoria'),
                                                                );
                                                            @endphp
                                                            @if ($superActiva)
                                                                <span class="filter-tag">
                                                                    Sección: {{ $superActiva->nombre }}
                                                                    <a href="{{ route('tienda.index', request()->except('supercategoria')) }}"
                                                                        class="filter-remove text-decoration-none text-reset">
                                                                        <i class="bi bi-x"></i>
                                                                    </a>
                                                                </span>
                                                            @endif
                                                        @endif

                                                        {{-- Filtro de Subcategoría --}}
                                                        @if (request()->filled('subcategoria'))
                                                            @php
                                                                $subActiva = null;
                                                                foreach ($categorias_menu as $super) {
                                                                    $encontrada = $super->subcategorias->firstWhere(
                                                                        'id',
                                                                        request('subcategoria'),
                                                                    );
                                                                    if ($encontrada) {
                                                                        $subActiva = $encontrada;
                                                                        break;
                                                                    }
                                                                }
                                                            @endphp
                                                            @if ($subActiva)
                                                                <span class="filter-tag">
                                                                    Línea: {{ $subActiva->nombre }}
                                                                    <a href="{{ route('tienda.index', request()->except('subcategoria')) }}"
                                                                        class="filter-remove text-decoration-none text-reset">
                                                                        <i class="bi bi-x"></i>
                                                                    </a>
                                                                </span>
                                                            @endif
                                                        @endif

                                                        {{-- Filtro de Categoría Final --}}
                                                        @if (request()->filled('categoria'))
                                                            @php
                                                                $catActiva = null;
                                                                foreach ($categorias_menu as $super) {
                                                                    foreach ($super->subcategorias as $sub) {
                                                                        $encontrada = $sub->categorias->firstWhere(
                                                                            'id',
                                                                            request('categoria'),
                                                                        );
                                                                        if ($encontrada) {
                                                                            $catActiva = $encontrada;
                                                                            break 2;
                                                                        }
                                                                    }
                                                                }
                                                            @endphp
                                                            @if ($catActiva)
                                                                <span class="filter-tag">
                                                                    Categoría: {{ $catActiva->nombre }}
                                                                    <a href="{{ route('tienda.index', request()->except('categoria')) }}"
                                                                        class="filter-remove text-decoration-none text-reset">
                                                                        <i class="bi bi-x"></i>
                                                                    </a>
                                                                </span>
                                                            @endif
                                                        @endif

                                                        <a href="{{ route('tienda.index') }}"
                                                            class="clear-all-btn text-decoration-none">Limpiar</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                            </form>
                        </div>
                    </section><!-- /Category Header Section -->

                    <!-- Category Product List Section -->

                    <section id="category-product-list" class="category-product-list section">
                        <div class="container" data-aos="fade-up" data-aos-delay="100">
                            <div class="row g-4">
                                <!-- Producto -->
                                <div class="row g-4" id="grilla-productos">
                                    @forelse($productos as $producto)
                                        <div class="col-6 col-xl-4">
                                            <div class="product-card" data-aos="zoom-in">
                                                <div class="product-image">
                                                    {{-- Imagen Principal --}}
                                                    @php
                                                        $imgPrincipal =
                                                            $producto->imagenes->first()->imagen ?? 'default.jpg';
                                                        $imgHover =
                                                            $producto->imagenes->skip(1)->first()->imagen ??
                                                            $imgPrincipal;
                                                    @endphp

                                                    <img src="{{ asset('storage/' . $imgPrincipal) }}"
                                                        class="main-image img-fluid" alt="{{ $producto->nombre }}">

                                                    {{-- Imagen al pasar el mouse (Hover) --}}
                                                    <img src="{{ asset('storage/' . $imgHover) }}"
                                                        class="hover-image img-fluid"
                                                        alt="{{ $producto->nombre }} Variant">

                                                    <div class="product-overlay">
                                                        <div class="product-actions">
                                                            <a href="{{ url('/producto/' . $producto->id) }}"
                                                                class="action-btn d-inline-flex align-items-center justify-content-center"
                                                                data-bs-toggle="tooltip" title="Quick View">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            {{-- Botón para añadir al carrito --}}
                                                            <button type="button" class="action-btn"
                                                                data-bs-toggle="tooltip" title="Add to Cart">
                                                                <i class="bi bi-cart-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="product-details">
                                                    {{-- Categoría del producto --}}
                                                    <div class="product-category">
                                                        {{ $producto->categoria->nombre ?? 'Sin Categoría' }}</div>

                                                    <h4 class="product-title">
                                                        <a
                                                            href="{{ url('/producto/' . $producto->id) }}">{{ $producto->nombre }}</a>
                                                    </h4>

                                                    <div class="product-meta">
                                                        {{-- Precio --}}
                                                        <div class="product-price">
                                                            ${{ number_format($producto->precio_compra, 2) }}</div>

                                                        {{-- Calificación (Estática por ahora o dinámica si tienes tabla de reviews) --}}
                                                        <div class="product-rating">
                                                            <i class="bi bi-star-fill"></i>
                                                            4.8 <span>(42)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-center fs-1">No se encontraron productos disponibles.</p>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Product 2 -->
                                <div class="col-6 col-xl-4">
                                    <div class="product-card" data-aos="zoom-in" data-aos-delay="100">
                                        <div class="product-image">
                                            <img src="assets/img/product/product-m-1.webp" class="main-image img-fluid"
                                                alt="Product">
                                            <img src="assets/img/product/product-m-2.webp" class="hover-image img-fluid"
                                                alt="Product Variant">
                                            <div class="product-overlay">
                                                <div class="product-actions">
                                                    <button type="button" class="action-btn" data-bs-toggle="tooltip"
                                                        title="Quick View">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button type="button" class="action-btn" data-bs-toggle="tooltip"
                                                        title="Add to Cart">
                                                        <i class="bi bi-cart-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="product-badge new">New</div>
                                        </div>
                                        <div class="product-details">
                                            <div class="product-category">Men's Collection</div>
                                            <h4 class="product-title"><a href="product-details.html">Elit Consectetur</a>
                                            </h4>
                                            <div class="product-meta">
                                                <div class="product-price">$95.00</div>
                                                <div class="product-rating">
                                                    <i class="bi bi-star-fill"></i>
                                                    4.6 <span>(28)</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                    </section><!-- /Category Product List Section -->

                    <!-- Category Pagination Section -->
                    <section id="category-pagination" class="category-pagination section">
                        <div class="container">
                            @if ($productos->hasPages())
                                <nav class="d-flex justify-content-center" aria-label="Page navigation">
                                    <ul>
                                        {{-- Previous Page Link --}}
                                        @if ($productos->onFirstPage())
                                            <li class="disabled">
                                                <span aria-hidden="true">
                                                    <i class="bi bi-arrow-left"></i>
                                                    <span class="d-none d-sm-inline">Previous</span>
                                                </span>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $productos->previousPageUrl() }}" aria-label="Previous page">
                                                    <i class="bi bi-arrow-left"></i>
                                                    <span class="d-none d-sm-inline">Previous</span>
                                                </a>
                                            </li>
                                        @endif

                                        {{-- Pagination Elements --}}
                                        @foreach ($productos->render()->elements as $element)
                                            {{-- "Three Dots" Separator --}}
                                            @if (is_string($element))
                                                <li class="ellipsis">{{ $element }}</li>
                                            @endif

                                            {{-- Array Of Links --}}
                                            @if (is_array($element))
                                                @foreach ($element as $page => $url)
                                                    @if ($page == $productos->currentPage())
                                                        <li><a href="javascript:void(0)"
                                                                class="active">{{ $page }}</a></li>
                                                    @else
                                                        <li><a href="{{ $url }}">{{ $page }}</a></li>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                        {{-- Next Page Link --}}
                                        @if ($productos->hasMorePages())
                                            <li>
                                                <a href="{{ $productos->nextPageUrl() }}" aria-label="Next page">
                                                    <span class="d-none d-sm-inline">Next</span>
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </li>
                                        @else
                                            <li class="disabled">
                                                <span aria-hidden="true">
                                                    <span class="d-none d-sm-inline">Next</span>
                                                    <i class="bi bi-arrow-right"></i>
                                                </span>
                                            </li>
                                        @endif
                                    </ul>
                                </nav>
                            @endif
                        </div>
                    </section><!-- /Category Pagination Section -->
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('.filter-container');
                const searchInput = document.getElementById('productSearch');

                if (!form) return;

                // Función principal para buscar los datos por AJAX
                function filtrarTienda() {
                    const formData = new FormData(form);
                    const params = new URLSearchParams(formData);

                    // Removemos campos vacíos para mantener limpia la URL
                    for (const [key, value] of [...params.entries()]) {
                        if (!value) params.delete(key);
                    }

                    const url = `${form.action}?${params.toString()}`;

                    // Actualizamos la URL del navegador de forma estética sin recargar
                    window.history.pushState({}, '', url);

                    // Petición en segundo plano al controlador de Laravel
                    fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');

                            // Reemplazamos los fragmentos dinámicos (Grilla, Etiquetas y Paginación)
                            document.getElementById('grilla-productos').innerHTML = doc.getElementById(
                                'grilla-productos').innerHTML;
                            document.getElementById('contenedor-etiquetas').innerHTML = doc.getElementById(
                                'contenedor-etiquetas').innerHTML;

                            // Reemplazamos la sección de paginación para actualizar los números activos
                            const paginationControl = document.getElementById('category-pagination');
                            const incomingPagination = doc.getElementById('category-pagination');
                            if (paginationControl && incomingPagination) {
                                paginationControl.innerHTML = incomingPagination.innerHTML;
                            }

                            // Refrescar las animaciones AOS de la plantilla para los nuevos productos
                            if (typeof AOS !== 'undefined') {
                                AOS.refresh();
                            }

                            // Volver a inicializar los tooltips de Bootstrap si se usan en la grilla
                            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                                [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(
                                    tooltipTriggerEl));
                            }
                        })
                        .catch(error => console.error('Error al filtrar:', error));
                }

                // 1. ESCUCHAR SELECTS (Precio y Ordenamiento)
                form.querySelectorAll('select').forEach(select => {
                    select.removeAttribute('onchange'); // Quitamos el comportamiento antiguo de recarga
                    select.addEventListener('change', function() {
                        // Al alterar un filtro manual, reseteamos la paginación a la página 1
                        const pageInput = form.querySelector('input[name="page"]');
                        if (pageInput) pageInput.value = '1';
                        filtrarTienda();
                    });
                });

                // 2. BUSCADOR EN TIEMPO REAL (Espera 400ms tras dejar de escribir)
                if (searchInput) {
                    let timeout = null;
                    searchInput.addEventListener('input', function() {
                        clearTimeout(timeout);
                        // Al escribir una búsqueda, reiniciamos el paginador a la página 1
                        const pageInput = form.querySelector('input[name="page"]');
                        if (pageInput) pageInput.value = '1';

                        timeout = setTimeout(() => {
                            filtrarTienda();
                        }, 400);
                    });
                }

                // 3. ENLACES DE CATEGORÍAS, FILTROS Y PAGINACIÓN (Sin recargar)
                document.addEventListener('click', function(e) {
                    const link = e.target.closest('a');

                    // Verificamos si es un enlace válido de la tienda o un link de paginación numérico (?page=)
                    if (link && (link.href.includes('/tienda') || link.href.includes('page='))) {
                        e.preventDefault(); // Detener recarga de página

                        const urlObj = new URL(link.href);
                        const page = urlObj.searchParams.get('page');

                        // Si el link trae un número de página, se lo inyectamos temporalmente al formulario
                        let pageInput = form.querySelector('input[name="page"]');
                        if (page) {
                            if (!pageInput) {
                                pageInput = document.createElement('input');
                                pageInput.type = 'hidden';
                                pageInput.name = 'page';
                                form.appendChild(pageInput);
                            }
                            pageInput.value = page;
                        } else if (pageInput) {
                            // Si se cambia bruscamente de categoría desde un menú, volvemos a la página 1
                            pageInput.value = '1';
                        }

                        // Seteamos o eliminamos inputs ocultos de categorías en el formulario principal
                        const superCat = urlObj.searchParams.get('supercategoria');
                        const subCat = urlObj.searchParams.get('subcategoria');
                        const cat = urlObj.searchParams.get('categoria');

                        if (urlObj.searchParams.has('supercategoria') || urlObj.searchParams.has(
                            'subcategoria') || urlObj.searchParams.has('categoria') || link.search === "") {
                            actualizarInputHidden('supercategoria', superCat);
                            actualizarInputHidden('subcategoria', subCat);
                            actualizarInputHidden('categoria', cat);
                        }

                        // Si el enlace limpia todo el catálogo, reseteamos el formulario físico por completo
                        if (!superCat && !subCat && !cat && !page && urlObj.search === "") {
                            form.reset();
                            if (searchInput) searchInput.value = '';
                            if (pageInput) pageInput.remove();
                        }

                        filtrarTienda();
                    }
                });

                function actualizarInputHidden(name, value) {
                    let input = form.querySelector(`input[name="${name}"]`);
                    if (value) {
                        if (!input) {
                            input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = name;
                            form.appendChild(input);
                        }
                        input.value = value;
                    } else if (input) {
                        input.remove();
                    }
                }
            });
        </script>
    @endpush
@endsection
