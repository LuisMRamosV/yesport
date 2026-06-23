@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Detalle de la Orden #{{ $orden->codigo_pedido }}</h1>
            <a href="{{ route('admin.ordenes.index') }}" class="btn btn-secondary">← Volver al listado</a>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Productos adquiridos</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Imagen</th>
                                    <th>Producto</th>
                                    <th>Color / Talla</th>
                                    <th>Cantidad</th>
                                    <th class="text-end pe-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orden->detalles as $detalle)
                                    @php
                                        $color = json_decode($detalle->color);
                                        $talla = json_decode($detalle->talla);
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            @if ($detalle->producto->imagenes->isNotEmpty())
                                                <img src="{{ asset('storage/' . $detalle->producto->imagenes->first()->imagen) }}"
                                                    style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                            @else
                                                <div
                                                    style="width: 50px; height: 50px; background: #eee; border-radius: 6px;">
                                                </div>
                                            @endif
                                        </td>
                                        <td class="fw-bold">{{ $detalle->producto->nombre ?? 'Producto no encontrado' }}
                                        </td>
                                        <td>
                                            <span class="badge border"
                                                style="background-color: {{ $color->codigo_hex ?? '#ccc' }};"> </span>
                                            {{ $color->nombre ?? 'N/A' }} / {{ $talla->nombre ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $detalle->cantidad }}
                                        </td>
                                        <td class="text-end pe-3">
                                            ${{ number_format($detalle->precio_unitario * $detalle->cantidad, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total Pedido:</td>
                                    <td class="text-end pe-3 fw-bold text-primary">${{ number_format($orden->total, 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">Estado del Pedido</div>
                    <div class="card-body">
                        <form id="formEstado" action="{{ route('admin.ordenes.updateStatus', $orden->id) }}"
                            method="POST">
                            @csrf
                            @method('PUT')
                            <label class="form-label">Cambiar estado actual:</label>
                            <select name="estado" id="selectEstado" class="form-select">
                                @foreach (['PENDIENTE', 'PROCESANDO', 'ENVIADO', 'ENTREGADO', 'CANCELADO'] as $estado)
                                    <option value="{{ $estado }}"
                                        {{ strtoupper($orden->estado) == $estado ? 'selected' : '' }}>
                                        {{ $estado }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header">Datos del Cliente</div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Nombre:</strong> {{ $orden->usuario->name ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Teléfono:</strong> {{ $orden->telefono }}</p>
                        <p class="mb-1"><strong>Dirección:</strong> {{ $orden->direccion }}</p>
                        <p class="text-muted small mt-3">Fecha: {{ $orden->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            const selectEstado = document.getElementById('selectEstado');
            const formEstado = document.getElementById('formEstado');

            selectEstado.addEventListener('change', () => {
                const formData = new FormData(formEstado);

                fetch(formEstado.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Aquí activamos SweetAlert
                            Swal.fire({
                                icon: 'success',
                                title: '¡Actualizado!',
                                text: data.message,                                                              
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error', 'No se pudo actualizar el estado', 'error');
                    });
            });
        </script>
    @endpush
@endsection
