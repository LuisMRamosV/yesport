@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">
            Datos del producto: "{{ $producto->nombre }}"
        </h1>

        <a href="{{ url('admin/productos') }}" class="btn btn-secondary">
            <i class="bi bi-x-lg"></i> Regresar
        </a>
    </div>


    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">

                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">

                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <p><i class="bi bi-card-text"></i> {{ $producto->nombre }}</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="nombre">Categoria</label>
                                <p><i class="bi bi-tags"></i> {{ $producto->categoria->nombre }}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="codigo">Código</label>
                                <p><i class="bi bi-upc-scan"></i> {{ $producto->codigo }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="descripcion_corta">Descripción corta</label>
                                <p><i class="bi bi-file-text"></i> {{ $producto->descripcion_corta }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="precio_compra">Precio</label>
                                        <p><i class="bi bi-currency-dollar"></i> {{ $producto->precio_compra }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stock">Stock</label>
                                        <p><i class="bi bi-boxes"></i> {{ $producto->stock }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="descripcion_larga">Descripción Larga</label>
                                        <p><i class="bi bi-file-text"></i> {{ $producto->descripcion_larga }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>


                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Imágenes del producto

                        <div style="float: right">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">
                                <i class="bi bi-plus-lg"></i> cargar Imágenes
                            </button>
                        </div>
                    </h4>
                </div>
                <div class="card-body">

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Cargar imagen del producto</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ url('/admin/producto/' . $producto->id . '/upload_imagen') }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="logo" class="form-label">Imágen del producto(*)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="bi bi-image"></i></span>
                                                        <input type="file" name="imagen" id="imagen"
                                                            onchange="mostrarImagen(event)"
                                                            class="form-control @error('imagen') is-invalid @enderror"
                                                            accept="image/*"required>
                                                        @error('imagen')
                                                            <div class="invalid-feedback"> {{ $message }} </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                {{-- Vista previa del logo seleccionado --}}
                                                <center>
                                                    <img src="" id="preview1"
                                                        style="max-width:200px; margin-top: 10px" alt="">
                                                </center>

                                                <script>
                                                    const mostrarImagen = e =>
                                                        document.getElementById('preview1').src = URL.createObjectURL(e.target.files[0]);
                                                </script>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-12">

                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cerrar</button>
                                                <button type="submit" class="btn btn-primary">Guardar</button>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        @foreach ($producto->imagenes as $imagen)
                            <div class="col-md-3" style="margin-bottom: 20px;">
                                <div class="card">
                                    <img src="{{ asset('storage/' . $imagen->imagen) }}" class="card-img-top"
                                        alt="Imagen del producto">


                                    <form action="{{ url('/admin/producto/imagen/' . $imagen->id . '/destroy_imagen') }}"
                                        method="POST" id="miFormulario{{ $imagen->id }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="buttom" class="btn btn-danger btn-sm btn-block"
                                            onclick="preguntar{{ $imagen->id }}(event)">
                                            <i class="bi bi-trash-fill"></i> Eliminar
                                        </button>

                                    </form>
                                    <script>
                                        function preguntar{{ $imagen->id }}(event) {
                                            event.preventDefault();
                                            swalWithBootstrapButtons = Swal.mixin({
                                                customClass: {
                                                    confirmButton: "btn btn-success",
                                                    cancelButton: "btn btn-danger"
                                                },
                                                buttonsStyling: false
                                            });
                                            swalWithBootstrapButtons.fire({
                                                title: "¿Estas seguro de eliminar esta Imagen?",
                                                text: "",
                                                icon: "warning",
                                                showCancelButton: true,
                                                confirmButtonText: "Si, eliminar",
                                                cancelButtonText: "No, cancelar",
                                                reverseButtons: true
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    document
                                                        .getElementById('miFormulario{{ $imagen->id }}')
                                                        .submit();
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
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
