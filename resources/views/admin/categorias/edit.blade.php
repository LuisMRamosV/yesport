@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Modificar la categoria: {{ $categoria->nombre }} </h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">

                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categorias.update', $categoria->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sub_categoria_id">Subcategoría(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-list"></i></span>
                                        <select name="sub_categoria_id" id="sub_categoria_id" class="form-control" required>
                                            <option value="">Seleccione una subcategoría</option>
                                            @foreach ($subcategorias as $sub)
                                                <option value="{{ $sub->id }}"
                                                    {{ $categoria->sub_categoria_id == $sub->id ? 'selected' : '' }}>
                                                    {{ $sub->supercategoria->nombre }} → {{ $sub->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('sub_categoria_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nombre">Nombre(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-card-text"></i></i></span>
                                        <input type="text" name="nombre" id="nombre" class="form-control"
                                            value="{{ old('nombre', $categoria->nombre) }}"
                                            placeholder="Nombre de la Categoría" required>
                                    </div>
                                    @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nombre">Slug(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-link-45deg"></i></i></span>
                                        <input type="text" name="slug" id="slug" class="form-control"
                                            value="{{ old('slug', $categoria->slug) }}" placeholder="slug-de-la-categoría"
                                            readonly required>
                                    </div>
                                    @error('slug')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                    <small class="text-muted">URL amigable (ej: electronica, ropa-deportiva)</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="descripcion">descripcion</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-file-text"></i></i></span>
                                        <textarea name="descripcion" id="descripcion" class="form-control" rows="4" placeholder="Descripción(opcional)">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                                    </div>
                                    @error('descripcion')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary"><i
                                            class="bi bi-x-lg"></i>
                                        Cancelar</a>
                                    <button type="submit" class="btn btn-success"><i class="bi bi-floppy"></i>
                                        Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- auto slug --}}
    <script>
        document.getElementById('nombre').addEventListener('input', function() {
            let nombre = this.value;

            let slug = nombre
                .toLowerCase()
                .trim()
                // elimina (á à â ä ü etc.)
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                // ñ
                .replace(/ñ/g, 'n')
                // signos 
                .replace(/[¿¡]/g, '')
                // caracteres no válidos
                .replace(/[^a-z0-9\s-]/g, '')
                // espacios → guiones
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                // limpiar extremos
                .replace(/^-|-$/g, '');

            document.getElementById('slug').value = slug;
        });
    </script>
@endsection
