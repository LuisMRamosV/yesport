@extends('layouts.admin')

@section('content')
    <h1>Editar producto: "{{ $producto->nombre }}"</h1>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Modificar producto</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nombre</label>
                                    <input type="text" name="nombre" class="form-control"
                                        value="{{ old('nombre', $producto->nombre) }}" required>
                                    @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Categoría</label>
                                    <select name="categoria_id" class="form-control" required>
                                        <option value="">Seleccione</option>
                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->id }}"
                                                {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('categoria_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Código</label>
                                    <input type="text" name="codigo" class="form-control"
                                        value="{{ old('codigo', $producto->codigo) }}" required>
                                    @error('codigo')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Descripción corta</label>
                                    <input type="text" name="descripcion_corta" class="form-control"
                                        value="{{ old('descripcion_corta', $producto->descripcion_corta) }}">
                                    @error('descripcion_corta')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Precio</label>
                                <input type="number" name="precio_compra" class="form-control"
                                    value="{{ old('precio_compra', $producto->precio_compra) }}" step="50"
                                    min="0" required>
                                @error('precio_compra')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label>Stock Global Auto-Calculado</label>
                                <input type="text" class="form-control" id="stockGlobalDisplay"
                                    value="{{ $producto->stock }}" readonly
                                    style="background-color: #e9ecef; font-weight: bold;">
                                <small class="text-muted">Se recalcula según las variantes de abajo.</small>
                            </div>
                            <div class="col-md-6">
                                <label>Descripción larga</label>
                                <textarea name="descripcion_larga" class="form-control" rows="2">{{ old('descripcion_larga', $producto->descripcion_larga) }}</textarea>
                                @error('descripcion_larga')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Inventario por Tallas y Colores</h5>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary mr-2" data-bs-toggle="modal"
                                    data-bs-target="#modalColor">
                                    <i class="bi bi-plus-circle"></i> + Color Rápido
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalTalla">
                                    <i class="bi bi-plus-circle"></i> + Talla Rápida
                                </button>
                            </div>
                        </div>

                        @error('variaciones')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="row p-3 rounded mb-4 align-items-end">
                            <div class="col-md-3">
                                <label>Seleccionar Color</label>
                                <select id="select_color" class="form-control">
                                    <option value="">-- Seleccione --</option>
                                    @foreach ($colores as $color)
                                        <option value="{{ $color->id }}" data-hex="{{ $color->codigo_hex }}">
                                            {{ $color->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Seleccionar Talla</label>
                                <select id="select_talla" class="form-control">
                                    <option value="">-- Seleccione --</option>
                                    @foreach ($tallas as $talla)
                                        <option value="{{ $talla->id }}">{{ $talla->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Stock Activo</label>
                                <input type="number" id="input_stock" class="form-control" value="0" min="0">
                            </div>
                            <div class="col-md-2">
                                <label>Stock Mínimo</label>
                                <input type="number" id="input_stock_min" class="form-control" value="5"
                                    min="1">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-primary btn-block" onclick="agregarVariacion()">
                                    <i class="bi bi-plus-square"></i> Vincular
                                </button>
                            </div>
                        </div>

                        <table class="table table-bordered table-striped" id="tabla_variaciones">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Color</th>
                                    <th>Talla</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo Alerta</th>
                                    <th width="100px">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_variaciones">
                                @php $variacionIndex = 0; @endphp
                                @foreach ($producto->variaciones as $variacion)
                                    @php $filaId = "fila_v_" . $variacion->color_id . "_" . $variacion->talla_id; @endphp
                                    <tr id="{{ $filaId }}">
                                        <td>
                                            <input type="hidden" name="variaciones[{{ $variacionIndex }}][color_id]"
                                                value="{{ $variacion->color_id }}">
                                            <span class="badge border"
                                                style="background-color: {{ $variacion->color->codigo_hex ?? '#fff' }}; width: 15px; height: 15px; display: inline-block; vertical-align: middle; margin-right: 5px;"></span>
                                            {{ $variacion->color->nombre ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <input type="hidden" name="variaciones[{{ $variacionIndex }}][talla_id]"
                                                value="{{ $variacion->talla_id }}">
                                            {{ $variacion->talla->nombre ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <input type="number" name="variaciones[{{ $variacionIndex }}][stock]"
                                                class="form-control form-control-sm stock-input"
                                                value="{{ old('variaciones.' . $variacionIndex . '.stock', $variacion->stock) }}"
                                                min="0" onchange="recalcularStockGlobal()">
                                        </td>
                                        <td>
                                            <input type="number" name="variaciones[{{ $variacionIndex }}][stock_min]"
                                                class="form-control form-control-sm"
                                                value="{{ old('variaciones.' . $variacionIndex . '.stock_min', $variacion->stock_min) }}"
                                                min="1">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="eliminarFila('{{ $filaId }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @php $variacionIndex++; @endphp
                                @endforeach
                            </tbody>
                        </table>

                        <hr>
                        <h5>Agregar nuevas imágenes</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="file" name="imagenes[]" class="form-control" multiple accept="image/*"
                                    onchange="previewImagenes(event)">
                                @error('imagenes.*')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <div class="row" id="previewContainer"></div>
                        <br>

                        <a href="{{ url('admin/productos') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar cambios</button>
                    </form>

                    <hr>
                    <h5>Imágenes actuales</h5>
                    <button class="btn btn-danger mb-3" onclick="eliminarSeleccionadas()">
                        <i class="bi bi-trash"></i> Eliminar seleccionadas
                    </button>
                    <div class="row">
                        @foreach ($producto->imagenes as $imagen)
                            <div class="col-md-3 mb-3 text-center">
                                <div style="position:relative">
                                    <input type="checkbox" class="check-imagen" value="{{ $imagen->id }}"
                                        style="position:absolute;top:10px;left:10px;width:20px;height:20px">
                                    <img src="{{ asset('storage/' . $imagen->imagen) }}" class="img-fluid"
                                        style="border-radius:10px">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="formEliminarMultiple" action="{{ route('admin.productos.imagenes.eliminarMasivo') }}" method="POST"
        style="display:none">
        @csrf
        @method('DELETE')
        <input type="hidden" name="imagenes" id="imagenesSeleccionadas">
    </form>

    <div class="modal fade" id="modalColor" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Color Rápido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>Nombre del Color</label>
                        <input type="text" id="modal_color_nombre" class="form-control"
                            placeholder="Ej: Azul Marino">
                    </div>
                    <div class="form-group">
                        <label>Muestra Hexadecimal</label>
                        <input type="color" id="modal_color_hex" class="form-control" value="#0000ff">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarColorRapido()">Guardar e
                        Insertar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTalla" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Talla Rápida</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre de la Talla</label>
                        <input type="text" id="modal_talla_nombre" class="form-control" placeholder="Ej: XL, 38, S">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarTallaRapida()">Guardar e
                        Insertar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let variacionIndex = {{ count($producto->variaciones) }};

        function agregarVariacion() {
            const colorSelect = document.getElementById('select_color');
            const tallaSelect = document.getElementById('select_talla');
            const stockInput = document.getElementById('input_stock');
            const stockMinInput = document.getElementById('input_stock_min');

            const colorId = colorSelect.value;
            const colorNombre = colorSelect.options[colorSelect.selectedIndex].text;
            const colorHex = colorSelect.options[colorSelect.selectedIndex].getAttribute('data-hex');
            const tallaId = tallaSelect.value;
            const tallaNombre = tallaSelect.options[tallaSelect.selectedIndex].text;
            const stock = stockInput.value;
            const stockMin = stockMinInput.value;

            if (!colorId || !tallaId || stock === '' || stockMin === '') {
                Swal.fire('Por favor seleccione una Talla, un Color e indique los stocks correspondientes.');
                return;
            }

            const filaId = `fila_v_${colorId}_${tallaId}`;
            if (document.getElementById(filaId)) {
                Swal.fire('Esa combinación de Talla y Color ya está agregada en el inventario.');
                return;
            }

            const tbody = document.getElementById('tbody_variaciones');
            const tr = document.createElement('tr');
            tr.id = filaId;
            tr.innerHTML = `
                <td>
                    <input type="hidden" name="variaciones[${variacionIndex}][color_id]" value="${colorId}">
                    <span class="badge border" style="background-color: ${colorHex}; width: 15px; height: 15px; display: inline-block; vertical-align: middle; margin-right: 5px;"></span>
                    ${colorNombre}
                </td>
                <td>
                    <input type="hidden" name="variaciones[${variacionIndex}][talla_id]" value="${tallaId}">
                    ${tallaNombre}
                </td>
                <td>
                    <input type="number" name="variaciones[${variacionIndex}][stock]" class="form-control form-control-sm stock-input" value="${stock}" min="0" onchange="recalcularStockGlobal()">
                </td>
                <td>
                    <input type="number" name="variaciones[${variacionIndex}][stock_min]" class="form-control form-control-sm" value="${stockMin}" min="1">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarFila('${filaId}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            variacionIndex++;

            stockInput.value = '0';
            recalcularStockGlobal();
        }

        function eliminarFila(id) {
            document.getElementById(id).remove();
            recalcularStockGlobal();
        }

        function recalcularStockGlobal() {
            let total = 0;
            document.querySelectorAll('.stock-input').forEach(input => {
                total += parseInt(input.value) || 0;
            });
            document.getElementById('stockGlobalDisplay').value = total;
        }

        // Corregido: AJAX con cierre nativo de Bootstrap 5 sin jQuery
        function guardarColorRapido() {
            const nombre = document.getElementById('modal_color_nombre').value;
            const hex = document.getElementById('modal_color_hex').value;

            if (!nombre) {
                Swal.fire('Escribe un nombre de color válido');
                return;
            }

            fetch("{{ route('admin.colores.rapido') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        nombre: nombre,
                        codigo_hex: hex
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('select_color');
                        const option = document.createElement('option');
                        option.value = data.id;
                        option.text = data.nombre;
                        option.setAttribute('data-hex', data.codigo_hex);
                        select.appendChild(option);
                        select.value = data.id;

                        // Cierre limpio usando la API nativa de Bootstrap 5
                        const modalEl = document.getElementById('modalColor');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modalInstance.hide();

                        document.getElementById('modal_color_nombre').value = '';
                        Swal.fire('Color inyectado correctamente', '', 'success');
                    }
                }).catch(() => Swal.fire('Error al crear el color o ya existe.'));
        }

        // Corregido: AJAX con cierre nativo de Bootstrap 5 sin jQuery
        function guardarTallaRapida() {
            const nombre = document.getElementById('modal_talla_nombre').value;
            if (!nombre) {
                Swal.fire('Escribe una talla válida');
                return;
            }

            fetch("{{ route('admin.tallas.rapido') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        nombre: nombre
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('select_talla');
                        const option = document.createElement('option');
                        option.value = data.id;
                        option.text = data.nombre;
                        select.appendChild(option);
                        select.value = data.id;

                        // Cierre limpio usando la API nativa de Bootstrap 5
                        const modalEl = document.getElementById('modalTalla');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modalInstance.hide();

                        document.getElementById('modal_talla_nombre').value = '';
                        Swal.fire('Talla inyectada correctamente', '', 'success');
                    }
                }).catch(() => Swal.fire('Error al crear la talla o ya existe.'));
        }

        function previewImagenes(event) {
            const container = document.getElementById('previewContainer');
            container.innerHTML = '';
            const files = event.target.files;

            for (let i = 0; i < files.length; i++) {
                let col = document.createElement('div');
                col.className = "col-md-3";
                let img = document.createElement('img');
                img.src = URL.createObjectURL(files[i]);
                img.style.width = "100%";
                img.style.marginTop = "10px";
                img.style.borderRadius = "10px";
                col.appendChild(img);
                container.appendChild(col);
            }
        }

        function eliminarSeleccionadas() {
            let seleccionadas = [];
            document.querySelectorAll('.check-imagen:checked').forEach((checkbox) => {
                seleccionadas.push(checkbox.value);
            });

            if (seleccionadas.length === 0) {
                Swal.fire('Selecciona al menos una imagen');
                return;
            }

            Swal.fire({
                title: '¿Eliminar imágenes?',
                text: 'No podrás recuperarlas',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('imagenesSeleccionadas').value = seleccionadas;
                    document.getElementById('formEliminarMultiple').submit();
                }
            });
        }
    </script>
@endsection
