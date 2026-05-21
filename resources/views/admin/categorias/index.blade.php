@extends('layouts.admin')

@section('content')
    <h1>
        Listado de categorías
    </h1>
    <hr>

    {{-- Tabla de categorías --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                {{-- Titulo y boton agregar --}}
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Categorías registradas</h4>
                        <a href="{{ route('admin.categorias.create') }}"><button type="button" class="btn btn-success">
                                <i class="bi bi-plus-lg"></i> crear nueva
                            </button>
                        </a>
                    </div>
                </div>
                {{-- Tabla de categorías --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ url('admin/categorias') }}" method="GET" class="mt-3">
                                <div class="input-group">
                                    <input type="text" name="buscar" class="form-control" placeholder="Buscar..."
                                        value="{{ $_REQUEST['buscar'] ?? '' }}">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i>
                                        Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{ url('admin/categorias') }}" class="btn btn-success"><i
                                                class="bi bi-trash"></i> Limpiar</a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="text-align: center">Nro</th>
                                    <th style="text-align: center">Nombre</th>
                                    <th style="text-align: center">Slug</th>
                                    <th style="text-align: center">Descripción</th>
                                    <th style="text-align: center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categorias as $categoria)
                                    <tr>
                                        <td>{{ $categorias->firstItem() + $loop->index }}</td>
                                        <td>{{ $categoria->nombre }}</td>
                                        <td>{{ $categoria->slug }}</td>
                                        <td>{{ $categoria->descripcion }}</td>
                                        
                                        {{--Botones de acciones--}}
                                        <td style="text-align: center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('admin.categorias.show', $categoria->id) }}"
                                                    class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Ver</a>
                                                <a href="{{ route('admin.categorias.edit', $categoria->id) }}"
                                                    class="btn btn-primary btn-sm"><i class="bi bi-pencil-fill"></i>
                                                    Editar</a>
                                                <button type="buttom" class="btn btn-danger btn-sm"
                                                    onclick="preguntar{{ $categoria->id }}(event)">
                                                    <i class="bi bi-trash-fill"></i> Eliminar
                                                </button>
                                            </div>

                                            <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" method="POST"
                                                id="miFormulario{{ $categoria->id }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                            </form>
                                            <script>
                                                function preguntar{{ $categoria->id }}(event) {
                                                    event.preventDefault();
                                                    swalWithBootstrapButtons = Swal.mixin({
                                                        customClass: {
                                                            confirmButton: "btn btn-success",
                                                            cancelButton: "btn btn-danger"
                                                        },
                                                        buttonsStyling: true
                                                    });
                                                    swalWithBootstrapButtons.fire({
                                                        title: "¿Estas seguro de eliminar al usuario?",
                                                        text: "",
                                                        icon: "warning",
                                                        showCancelButton: true,
                                                        confirmButtonText: "Si, eliminar",
                                                        cancelButtonText: "No, cancelar",
                                                        reverseButtons: false
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            document
                                                                .getElementById('miFormulario{{ $categoria->id }}')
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
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginacion --}}
                    @if ($categorias->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $categorias->firstItem() }} a {{ $categorias->lastItem() }} de
                                {{ $categorias->total() }}
                                categorías
                            </div>
                            <div>
                                {{ $categorias->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
