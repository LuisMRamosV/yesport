<table class="table table-bordered table-hover">
    <thead>
        <tr class="text-center">
            <th>Nro</th>
            <th>Código</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody id="cuerpo-tabla">
        @foreach ($ordenes as $orden)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $orden->codigo_pedido }}</td>
                <td>{{ $orden->nombre_receptor }}</td>
                <td>{{ $ajuste->divisa ?? '$' }} {{ number_format($orden->total, 2) }}</td>
                <td class="text-center">
                    <span class="badge bg-{{ $orden->estado == 'CANCELADO' ? 'danger' : ($orden->estado == 'ENTREGADO' ? 'success' : 'info') }}">
                        {{ $orden->estado }}
                    </span>
                </td>
                <td class="text-center">
                    <a href="{{ route('admin.ordenes.show', $orden->id) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-eye"></i> Gestionar
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>