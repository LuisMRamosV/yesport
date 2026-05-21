@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Nuevo producto </h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nombre">Nombre(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                        <input type="text" name="nombre" id="nombre" class="form-control"
                                            value="{{ old('nombre') }}" placeholder="Nombre del producto" required>
                                    </div>
                                    @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Categoria(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-tags"></i></span>
                                        <select name="categoria_id" class="form-control" required>
                                            <option value="">Seleccione una Categoría...</option>
                                            @foreach ($categorias as $categoria)
                                                <option value="{{ $categoria->id }}"
                                                    {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>

                                                    {{ $categoria->subCategoria?->supercategoria?->nombre }} →
                                                    
                                                    {{ $categoria->nombre }}

                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Código(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                                        <input type="text" name="codigo" class="form-control"
                                            value="{{ old('codigo') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Descripción corta</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-file-text"></i></span>
                                        <input type="text" name="descripcion_corta" class="form-control"
                                            value="{{ old('descripcion_corta') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Precio</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                        <input type="number" name="precio_compra" class="form-control"
                                            value="{{ old('precio_compra') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Stock</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                                        <input type="number" name="stock" class="form-control"
                                            value="{{ old('stock') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Descripción larga</label>
                                    <textarea name="descripcion_larga" class="form-control">{{ old('descripcion_larga') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- SUBIR IMÁGENES --}}
                        <div class="row">
                            <div class="col-md-12">
                                <label>Imágenes del producto</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-images"></i>
                                    </span>

                                    <input type="file" name="imagenes[]" class="form-control" multiple accept="image/*"
                                        onchange="previewImagenes(event)">

                                    @error('imagenes.*')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>

                        {{-- PREVIEW IMÁGENES --}}
                        <div class="row" id="previewContainer"></div>
                        <script>
                            function previewImagenes(event) {
                                const container = document.getElementById('previewContainer');
                                container.innerHTML = '';
                                const files = event.target.files;
                                for (let i = 0; i < files.length; i++) {
                                    const col = document.createElement('div');
                                    col.className = "col-md-3";
                                    const img = document.createElement('img');
                                    img.src = URL.createObjectURL(files[i]);
                                    img.style.width = "100%";
                                    img.style.marginTop = "10px";
                                    img.style.borderRadius = "10px";
                                    col.appendChild(img);
                                    container.appendChild(col);
                                }
                            }
                        </script>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-lg"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-floppy"></i> Agregar producto
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
