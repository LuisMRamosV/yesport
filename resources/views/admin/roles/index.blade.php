@extends('layouts.admin')

@section('content')
    <h1>Listado de Roles</h1>
    <hr>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Roles registrados</h4>
                        <a href="{{ route('admin.roles.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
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
                                        <td style="text-align: center">{{ $roles->firstItem() + $loop->index }}</td>
                                        <td>{{ $role->name }}</td>
                                        <td style="text-align: center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                {{-- BOTON VER --}}
                                                <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-info">
                                                    <i class="bi bi-eye"></i> Ver
                                                </a>

                                                {{-- BOTON EDITAR --}}
                                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                    class="btn btn-primary">
                                                    <i class="bi bi-pencil-fill"></i> Editar
                                                </a>

                                                {{-- BOTON ELIMINAR --}}
                                                @php
                                                    $isProtected = in_array($role->name, [
                                                        'SUPER ADMINISTRADOR',
                                                        'ADMINISTRADOR',
                                                    ]);
                                                @endphp

                                                <button type="button" class="btn btn-danger btn-eliminar"
                                                    data-id="{{ $role->id }}" data-name="{{ $role->name }}"
                                                    {{ $isProtected ? 'disabled title="Este rol no puede ser eliminado"' : '' }}>
                                                    <i class="bi bi-trash-fill"></i> Eliminar
                                                </button>
                                            </div>

                                            <form id="form-eliminar-{{ $role->id }}"
                                                action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                                style="display: none;">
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
@section('scripts')
    <script>
        document.addEventListener('click', function(e) {
            // 1. Lógica para botones de ELIMINAR (la que ya tienes)
            const btnEliminar = e.target.closest('.btn-eliminar');
            if (btnEliminar && !btnEliminar.disabled) {
                const roleId = btnEliminar.getAttribute('data-id');
                const roleName = btnEliminar.getAttribute('data-name');
                const form = document.getElementById('form-eliminar-' + roleId);

                Swal.fire({
                    title: "¿Estás seguro de eliminar el rol?",
                    text: "Vas a eliminar el rol: " + roleName,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "No, cancelar",
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#dc3545',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire({
                            title: "¡Cancelado!",
                            icon: "error",
                            timer: 1000,
                            showConfirmButton: false
                        });
                    }
                });
                return; // Salimos para no ejecutar lo de abajo
            }
        });
    </script>
@endsection
