@extends('layouts.admin')

@section('content')
    <h1>Listado de productos</h1>
    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="card">

                {{-- HEADER --}}
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">

                        <h4 class="mb-0">Productos registrados</h4>

                        <div class="d-flex gap-2">

                            <button class="btn btn-danger" onclick="activarSeleccion()">
                                <i class="bi bi-check2-square"></i> Seleccionar
                            </button>

                            <button class="btn btn-danger d-none" id="btnEliminarMasivo" onclick="eliminarSeleccionados()">
                                <i class="bi bi-trash"></i> Eliminar seleccionados
                            </button>

                            <a href="{{ url('admin/productos/create') }}">
                                <button type="button" class="btn btn-success">
                                    <i class="bi bi-plus-lg"></i> Agregar
                                </button>
                            </a>

                        </div>

                    </div>
                </div>

                <div class="card-body">

                    {{-- BUSCADOR --}}
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ url('admin/productos') }}" method="GET" class="mt-3">
                                <div class="input-group">

                                    <input type="text" name="buscar" class="form-control" placeholder="Buscar..."
                                        value="{{ $_REQUEST['buscar'] ?? '' }}">

                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-search"></i> Buscar
                                    </button>

                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{ url('admin/productos') }}" class="btn btn-success">
                                            <i class="bi bi-trash"></i> Limpiar
                                        </a>
                                    @endif

                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- FORM ELIMINAR MASIVO --}}
                    <form action="{{ url('admin/productos/eliminar-masivo') }}" method="POST" id="formEliminarMasivo">
                        @csrf
                        @method('DELETE')

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead>
                                    <tr>

                                        <th class="col-check d-none text-center">
                                            <input type="checkbox" id="checkAll">
                                        </th>

                                        <th class="text-center">Nro</th>
                                        <th class="text-center">Categoría</th>
                                        <th class="text-center">Nombre</th>
                                        <th class="text-center">Código</th>
                                        <th class="text-center">Descripcion corta</th>
                                        <th class="text-center">Precio</th>
                                        <th class="text-center">Stock</th>
                                        <th class="text-center">Acciones</th>

                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($productos as $producto)
                                        <tr>

                                            <td class="col-check d-none text-center">
                                                <input type="checkbox" class="checkItem" name="ids[]"
                                                    value="{{ $producto->id }}">
                                            </td>

                                            <td class="text-center">
                                                {{ $productos->firstItem() + $loop->index }}
                                            </td>

                                            <td class="text-center">
                                                {{ $producto->categoria->nombre }}
                                            </td>

                                            <td class="text-center">
                                                {{ $producto->nombre }}
                                            </td>

                                            <td class="text-center">
                                                {{ $producto->codigo }}
                                            </td>

                                            <td class="text-center">
                                                {{ $producto->descripcion_corta }}
                                            </td>

                                            <td class="text-center">
                                                {{ $ajuste->divisa . ' ' . $producto->precio_compra }}
                                            </td>

                                            <td class="text-center">
                                                {{ $producto->stock }}
                                            </td>

                                            <td class="text-center">

                                                <div class="btn-group btn-group-sm">

                                                    <a href="{{ url('/admin/producto/' . $producto->id) }}"
                                                        class="btn btn-info">
                                                        <i class="bi bi-eye">Ver</i>
                                                    </a>

                                                    {{-- <a href="{{ url('/admin/producto/' . $producto->id . '/imagenes') }}"
                                                        class="btn btn-success">
                                                        <i class="bi bi-image"></i>
                                                    </a> --}}

                                                    <a href="{{ url('/admin/producto/' . $producto->id . '/edit') }}"
                                                        class="btn btn-primary">
                                                        <i class="bi bi-pencil-fill">Editar</i>
                                                    </a>

                                                    <button type="button" class="btn btn-danger"
                                                        onclick="preguntar{{ $producto->id }}(event)">
                                                        <i class="bi bi-trash-fill">Eliminar</i>
                                                    </button>

                                                </div>

                                                <form action="{{ url('/admin/producto/' . $producto->id) }}" method="POST"
                                                    id="miFormulario{{ $producto->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>

                                                <script>
                                                    function preguntar{{ $producto->id }}(event) {

                                                        event.preventDefault();

                                                        Swal.fire({
                                                            title: "¿Eliminar producto?",
                                                            icon: "warning",
                                                            showCancelButton: true,
                                                            confirmButtonText: "Si, eliminar"
                                                        }).then((result) => {

                                                            if (result.isConfirmed) {
                                                                document.getElementById('miFormulario{{ $producto->id }}').submit();
                                                            }

                                                        });

                                                    }
                                                </script>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </form>

                    {{-- PAGINACION --}}
                    @if ($productos->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">

                            <div class="text-muted">
                                Mostrando {{ $productos->firstItem() }}
                                a {{ $productos->lastItem() }}
                                de {{ $productos->total() }} productos
                            </div>

                            <div>
                                {{ $productos->links('pagination::bootstrap-4') }}
                            </div>

                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    {{-- JS SELECCION MASIVA --}}
    <script>
        function activarSeleccion() {

            let columnas = document.querySelectorAll('.col-check');
            columnas.forEach(col => {
                col.classList.toggle('d-none');
            });

            document.getElementById('btnEliminarMasivo').classList.toggle('d-none');

        }

        document.getElementById('checkAll').addEventListener('click', function() {

            let checks = document.querySelectorAll('.checkItem');

            checks.forEach(c => {
                c.checked = this.checked;
            });

        });

        function eliminarSeleccionados() {

            let seleccionados = document.querySelectorAll('.checkItem:checked');

            if (seleccionados.length === 0) {
                Swal.fire('Seleccione al menos un producto');
                return;
            }

            Swal.fire({
                title: "¿Eliminar productos seleccionados?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar"
            }).then((result) => {

                if (result.isConfirmed) {
                    document.getElementById('formEliminarMasivo').submit();
                }

            });

        }
    </script>
@endsection
