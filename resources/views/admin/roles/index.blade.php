@extends('layouts.admin')

@section('content')
    <h1>
        Listado de Roles
    </h1>
    <hr>

    {{-- Tabla de roles --}}
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                {{-- Titulo y boton agregar --}}
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Roles registrados</h4>
                        <a href="{{ url('admin/roles/create') }}"><button type="button" class="btn btn-success">
                                <i class="bi bi-plus-lg"></i> Agregar
                            </button>
                        </a>
                    </div>
                </div>
                {{-- Tabla de roles --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover ">
                            <thead>
                                <tr>
                                    <th style="text-align: center">Nro</th>
                                    <th style="text-align: center">Nombre del rol</th>
                                    <th style="text-align: center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>



                                

                                @foreach ($roles as $role)
                                    <tr>
                                        <td>{{ $roles->firstItem() + $loop->index }}</td>
                                        <td>{{ $role->name }}</td>
                                        <td style="text-align: center">

                                            {{-- BOTON VER --}}
                                            <a href="{{ url('/admin/rol/' . $role->id) }}" class="btn btn-info btn-sm"><i
                                                    class="bi bi-eye"></i> Ver
                                            </a>

                                            {{-- BOTON EDITAR --}}                                            

                                            <a href="{{ url('/admin/rol/' . $role->id . '/edit') }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="bi bi-pencil-fill"></i> Editar
                                            </a>

                                            {{-- BOTON ELIMINAR --}}
                                            <form id="miFormulario{{ $role->id }}"
                                                action="{{ url('/admin/rol/' . $role->id) }}" method="POST"
                                                style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="preguntar{{ $role->id }}(event)"
                                                    {{ in_array($role->name, ['SUPER ADMINISTRADOR', 'ADMINISTRADOR']) ? 'disabled title=Este rol no puede ser eliminado' : '' }}>
                                                    <i class="bi bi-trash-fill"></i> Eliminar </button>
                                            </form>
                                            <script>
                                                function preguntar{{ $role->id }}(event) {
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
                                                                .getElementById('miFormulario{{ $role->id }}')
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
                    @if ($roles->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                            <div class="text-muted">
                                Mostrando {{ $roles->firstItem() }} a {{ $roles->lastItem() }} de {{ $roles->total() }}
                                roles
                            </div>
                            <div>
                                {{ $roles->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
