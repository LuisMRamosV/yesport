@extends('layouts.admin')

@section('content')
    <h1>
        Listado de usuarios
    </h1>
    <hr>

    {{-- Tabla de usuarios --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                {{-- Titulo y boton agregar --}}
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Usuarios registrados</h4>
                        <a href="{{ route('admin.usuarios.create') }}"><button type="button" class="btn btn-success">
                                <i class="bi bi-plus-lg"></i> crear nuevo
                            </button>
                        </a>
                    </div>
                </div>
                {{-- Tabla de usuarios --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ route('admin.usuarios.index') }}" method="GET" class="mt-3">
                                <div class="input-group">
                                    <input type="text" name="buscar" class="form-control"
                                        placeholder="Buscar usuario..." value="{{ $_REQUEST['buscar'] ?? '' }}">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i>
                                        Buscar</button>
                                    @if (isset($_REQUEST['buscar']))
                                        <a href="{{ url('admin/usuarios') }}" class="btn btn-success"><i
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
                                    <th style="text-align: center">Rol</th>
                                    <th style="text-align: center">Nombre del usuario</th>
                                    <th style="text-align: center">Correo</th>
                                    <th style="text-align: center">Estado</th>
                                    <th style="text-align: center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuarios->firstItem() + $loop->index }}</td>
                                        <td>{{ $usuario->roles->pluck('name')->implode(', ') }}</td>
                                        <td>{{ $usuario->name }}</td>
                                        <td>{{ $usuario->email }}</td>
                                        <td style="text-align: center">
                                            @if ($usuario->estado == 0)
                                                <span class="badge bg-danger"> Inactivo </span>
                                            @else
                                                <span class="badge bg-success"> Activo </span>
                                            @endif
                                        </td>
                                        <td style="text-align: center">
                                            @if ($usuario->estado == 1)
                                                <a href="{{ route('admin.usuarios.show', $usuario->id) }}"
                                                    class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Ver</a>
                                                <a href="{{ route('admin.usuarios.edit', $usuario->id) }}"
                                                    class="btn btn-primary btn-sm"><i class="bi bi-pencil-fill"></i>
                                                    Editar</a>
                                                <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST"
                                                    id="miFormulario{{ $usuario->id }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="buttom" class="btn btn-danger btn-sm"
                                                        onclick="preguntar{{ $usuario->id }}(event)">
                                                        <i class="bi bi-trash-fill"></i> Eliminar
                                                    </button>
                                                </form>
                                                <script>
                                                    function preguntar{{ $usuario->id }}(event) {
                                                        event.preventDefault();
                                                        swalWithBootstrapButtons = Swal.mixin({
                                                            customClass: {
                                                                confirmButton: "btn btn-success",
                                                                cancelButton: "btn btn-danger"
                                                            },
                                                            buttonsStyling: false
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
                                                                    .getElementById('miFormulario{{ $usuario->id }}')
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
                                            @else
                                                <form action="{{ route('admin.usuarios.restore', $usuario->id) }}" method="POST"
                                                    id="miFormulario{{ $usuario->id }}" class="d-inline">
                                                    @csrf                                                    
                                                    <button type="buttom" class="btn btn-info btn-sm"
                                                        onclick="preguntar{{ $usuario->id }}(event)">
                                                        <i class="bi bi-arrow-clockwise"></i> restaurar
                                                    </button>
                                                </form>
                                                <script>
                                                    function preguntar{{ $usuario->id }}(event) {
                                                        event.preventDefault();
                                                        swalWithBootstrapButtons = Swal.mixin({
                                                            customClass: {
                                                                confirmButton: "btn btn-success",
                                                                cancelButton: "btn btn-danger"
                                                            },
                                                            buttonsStyling: false
                                                        });
                                                        swalWithBootstrapButtons.fire({
                                                            title: "¿Desea restaurar este registro?",
                                                            text: "",
                                                            icon: "warning",
                                                            showCancelButton: true,
                                                            confirmButtonText: "Restaurar",
                                                            cancelButtonText: "No, cancelar",
                                                            reverseButtons: false
                                                        }).then((result) => {
                                                            if (result.isConfirmed) {
                                                                document
                                                                    .getElementById('miFormulario{{ $usuario->id }}')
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
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginacion --}}
                    @if ($usuarios->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }} de
                                {{ $usuarios->total() }}
                                usuarios
                            </div>
                            <div>
                                {{ $usuarios->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
