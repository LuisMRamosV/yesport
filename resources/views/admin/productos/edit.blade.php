@extends('layouts.admin')

@section('content')
    <h1>Editar producto: "{{ $producto->nombre }}"</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    <h4>Modificar producto</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nombre</label>
                                    <input type="text" name="nombre" class="form-control"
                                        value="{{ old('nombre', $producto->nombre) }}" required>

                                    @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Categoría</label>

                                    <select name="categoria_id" class="form-control" required>

                                        <option value="">Seleccione</option>

                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->id }}"
                                                {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>

                                                {{ $categoria->nombre }}

                                            </option>
                                        @endforeach

                                    </select>

                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">

                                    <label>Código</label>

                                    <input type="text" name="codigo" class="form-control"
                                        value="{{ old('codigo', $producto->codigo) }}" required>

                                    @error('codigo')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">

                                    <label>Descripción corta</label>

                                    <input type="text" name="descripcion_corta" class="form-control"
                                        value="{{ old('descripcion_corta', $producto->descripcion_corta) }}">

                                </div>
                            </div>

                        </div>

                        <br>

                        <div class="row">

                            <div class="col-md-3">

                                <label>Precio</label>

                                <input type="number" name="precio_compra" class="form-control"
                                    value="{{ old('precio_compra', $producto->precio_compra) }}" step="50"
                                    min="0" required>

                            </div>

                            <div class="col-md-3">

                                <label>Stock</label>

                                <input type="number" name="stock" class="form-control"
                                    value="{{ old('stock', $producto->stock) }}" step="1" min="0" required>

                            </div>

                            <div class="col-md-6">

                                <label>Descripción larga</label>

                                <textarea name="descripcion_larga" class="form-control" rows="2">{{ old('descripcion_larga', $producto->descripcion_larga) }}</textarea>

                            </div>

                        </div>

                        <hr>

                        <h5>Agregar nuevas imágenes</h5>

                        <div class="row">

                            <div class="col-md-12">

                                <input type="file" name="imagenes[]" class="form-control" multiple accept="image/*"
                                    onchange="previewImagenes(event)">

                                @error('imagenes.*')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        <br>

                        <div class="row" id="previewContainer"></div>

                        <br>

                        <a href="{{ url('admin/productos') }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-success">
                            Guardar cambios
                        </button>

                    </form>

                    <hr>

                    <h5>Imágenes actuales</h5>

                    <button class="btn btn-danger mb-3" onclick="eliminarSeleccionadas()">
                        <i class="bi bi-trash"></i> Eliminar seleccionadas
                    </button>

                    <div class="row">

                        @foreach ($producto->imagenes as $imagen)
                            <div class="col-md-3 mb-3 text-center">

                                <div style="position:relative">

                                    <input type="checkbox" class="check-imagen" value="{{ $imagen->id }}"
                                        style="position:absolute;top:10px;left:10px;width:20px;height:20px">

                                    <img src="{{ asset('storage/' . $imagen->imagen) }}" class="img-fluid"
                                        style="border-radius:10px">

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>
            </div>
        </div>
    </div>

    <form id="formEliminarMultiple" action="{{ route('admin.productos.imagenes.eliminarMasivo') }}" method="POST"
        style="display:none">

        @csrf
        @method('DELETE')

        <input type="hidden" name="imagenes" id="imagenesSeleccionadas">

    </form>

    <script>
        function previewImagenes(event) {

            const container = document.getElementById('previewContainer');
            container.innerHTML = '';

            const files = event.target.files;

            for (let i = 0; i < files.length; i++) {

                let col = document.createElement('div');
                col.className = "col-md-3";

                let img = document.createElement('img');

                img.src = URL.createObjectURL(files[i]);
                img.style.width = "100%";
                img.style.marginTop = "10px";
                img.style.borderRadius = "10px";

                col.appendChild(img);
                container.appendChild(col);

            }

        }

        function eliminarSeleccionadas() {

            let seleccionadas = [];

            document.querySelectorAll('.check-imagen:checked').forEach((checkbox) => {
                seleccionadas.push(checkbox.value);
            });

            if (seleccionadas.length === 0) {

                Swal.fire('Selecciona al menos una imagen');
                return;

            }

            Swal.fire({
                title: '¿Eliminar imágenes?',
                text: 'No podrás recuperarlas',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {

                if (result.isConfirmed) {

                    document.getElementById('imagenesSeleccionadas').value = seleccionadas;

                    document.getElementById('formEliminarMultiple').submit();

                }

            });

        }
    </script>
@endsection
