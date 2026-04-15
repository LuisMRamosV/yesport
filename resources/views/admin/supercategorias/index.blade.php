@extends('layouts.admin')

@section('content')
    <h1>
        Listado de categorías del desplegable
    </h1>
    <hr>

    {{-- Categorías principales registradas  --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                {{-- Titulo y boton agregar --}}
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Categorías principales registradas </h4>
                        <a href="{{ url('admin/supercategorias/create') }}"><button type="button" class="btn btn-success">
                                <i class="bi bi-plus-lg"></i> crear nueva
                            </button>
                        </a>
                    </div>
                </div>
                {{-- Tabla de categorías --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ url('admin/supercategorias') }}" method="GET" class="mt-3">
                                <div class="input-group">
                                    <input type="text" name="buscar_super" class="form-control" placeholder="Buscar..."
                                        value="{{ $_REQUEST['buscar_super'] ?? '' }}">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i>
                                        Buscar</button>
                                    @if (isset($_REQUEST['buscar_super']))
                                        <a href="{{ url('admin/supercategorias') }}" class="btn btn-success"><i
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
                                    <th style="text-align: center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($supercategorias as $supercategoria)
                                    <tr>
                                        <td style="text-align: center">{{ $supercategorias->firstItem() + $loop->index }}
                                        </td>
                                        <td style="text-align: center">{{ $supercategoria->nombre }}</td>

                                        <td style="text-align: center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ url('/admin/supercategoria/' . $supercategoria->id) }}"
                                                    class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Ver</a>
                                                <a href="{{ url('/admin/supercategoria/' . $supercategoria->id . '/edit') }}"
                                                    class="btn btn-primary btn-sm"><i class="bi bi-pencil-fill"></i>
                                                    Editar</a>
                                                <button type="button" class="btn btn-danger btn-sm btn-eliminar"
                                                    data-id="{{ $supercategoria->id }}"
                                                    data-nombre="{{ $supercategoria->nombre }}">
                                                    <i class="bi bi-trash-fill"></i> Eliminar
                                                </button>
                                            </div>

                                            <form action="{{ url('/admin/supercategoria/' . $supercategoria->id) }}"
                                                method="POST" class="d-inline eliminar-form">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginacion --}}
                    @if ($supercategorias->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $supercategorias->firstItem() }} a {{ $supercategorias->lastItem() }} de
                                {{ $supercategorias->total() }}
                                categorías
                            </div>
                            <div>
                                {{ $supercategorias->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>



        {{-- Subcategorías registradas  --}}
        <div class="col-md-6">
            <div class="card">
                {{-- Titulo y boton agregar --}}
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Subcategorías registradas </h4>
                        <a href="{{ url('admin/subcategorias/create') }}"><button type="button" class="btn btn-success">
                                <i class="bi bi-plus-lg"></i> crear nueva
                            </button>
                        </a>
                    </div>
                </div>
                {{-- Tabla de categorías --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ url('admin/supercategorias') }}" method="GET" class="mt-3">
                                <div class="input-group">
                                    <input type="text" name="buscar_sub" class="form-control" placeholder="Buscar..."
                                        value="{{ $_REQUEST['buscar_sub'] ?? '' }}">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i>
                                        Buscar</button>
                                    @if (isset($_REQUEST['buscar_sub']))
                                        <a href="{{ url('admin/supercategorias') }}" class="btn btn-success"><i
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
                                    <th style="text-align: center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subcategorias as $subcategoria)
                                    <tr>
                                        <td style="text-align: center">{{ $subcategorias->firstItem() + $loop->index }}
                                        </td>
                                        <td style="text-align: center">{{ $subcategoria->nombre }}</td>

                                        {{-- Botones de acciones --}}
                                        <td style="text-align: center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ url('/admin/subcategoria/' . $subcategoria->id) }}"
                                                    class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Ver</a>
                                                <a href="{{ url('/admin/subcategoria/' . $subcategoria->id . '/edit') }}"
                                                    class="btn btn-primary btn-sm"><i class="bi bi-pencil-fill"></i>
                                                    Editar</a>
                                                <button type="button" class="btn btn-danger btn-sm btn-eliminar"
                                                    data-id="{{ $subcategoria->id }}"
                                                    data-nombre="{{ $subcategoria->nombre }}">
                                                    <i class="bi bi-trash-fill"></i> Eliminar
                                                </button>
                                            </div>

                                            <form action="{{ url('/admin/subcategoria/' . $subcategoria->id) }}"
                                                method="POST" class="d-inline eliminar-form">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginacion --}}
                    @if ($subcategorias->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $subcategorias->firstItem() }} a {{ $subcategorias->lastItem() }} de
                                {{ $subcategorias->total() }}
                                categorías
                            </div>
                            <div>
                                {{ $subcategorias->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const botones = document.querySelectorAll('.btn-eliminar');

            botones.forEach(button => {
                button.addEventListener('click', function() {
                    const nombre = this.dataset.nombre;
                    const form = this.closest('td').querySelector('form');

                    const swalWithBootstrapButtons = Swal.mixin({
                        customClass: {
                            confirmButton: "btn btn-success",
                            cancelButton: "btn btn-danger"
                        },
                        buttonsStyling: true
                    });

                    swalWithBootstrapButtons.fire({
                        title: `¿Estás seguro de eliminar "${nombre}"?`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Si, eliminar",
                        cancelButtonText: "No, cancelar",
                        reverseButtons: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        } else {
                            swalWithBootstrapButtons.fire({
                                title: "¡Cancelado!",
                                icon: "error",
                                timer: 1000,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            });
        });
    </script>
@endsection
