@extends('layouts.admin')

@section('content')
    <h1>Listado de Órdenes</h1>
    <hr>

    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Pedidos recibidos</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.ordenes.index') }}" method="GET" id="filtroForm" class="row mb-3">
                <div class="col-md-4">
                    <input type="text" name="buscar" id="inputBuscar" class="form-control"
                        placeholder="Buscar por código..." value="{{ request('buscar') }}">
                </div>
                <div class="col-md-3">
                    <select name="estado_filtro" id="selectEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        @foreach (['PENDIENTE', 'PROCESANDO', 'ENVIADO', 'ENTREGADO', 'CANCELADO'] as $e)
                            <option value="{{ $e }}">{{ ucfirst(strtolower($e)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" id="btnLimpiar" class="btn btn-secondary w-100">Limpiar</button>
                </div>
            </form>

            <div class="table-responsive" id="tabla-ordenes">
                @include('admin.ordenes.partials.tabla')
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const filtroForm = document.getElementById('filtroForm');
            const btnLimpiar = document.getElementById('btnLimpiar');
            let timer;

            // Función para recargar la tabla
            function recargarTabla() {
                const formData = new FormData(filtroForm);
                const params = new URLSearchParams(formData).toString();

                fetch(`{{ route('admin.ordenes.index') }}?${params}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        document.getElementById('cuerpo-tabla').innerHTML = doc.getElementById('cuerpo-tabla').innerHTML;
                    });
            }

            // Evento al escribir/seleccionar
            filtroForm.querySelectorAll('input, select').forEach(element => {
                element.addEventListener('input', () => {
                    clearTimeout(timer);
                    timer = setTimeout(recargarTabla, 300);
                });
            });

            // Evento del botón Limpiar
            btnLimpiar.addEventListener('click', () => {
                filtroForm.reset(); // Limpia los inputs visualmente
                recargarTabla(); // Ejecuta la búsqueda vacía
            });
        </script>
    @endpush
@endsection
