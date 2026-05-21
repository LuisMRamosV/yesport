@extends('layouts.admin')

@section('content')
    <h1> Modificar la categoria: {{ $subcategoria->nombre }} </h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>

                <div class="card-body">
                    {{-- Ruta corregida para el update --}}
                    <form action="{{ route('admin.subcategorias.update', $subcategoria->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="super_categoria_id">Supercategoría(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-list"></i></span>
                                        <select name="super_categoria_id" id="super_categoria_id" class="form-control"
                                            required>
                                            <option value="">Seleccione una supercategoría</option>
                                            @foreach ($supercategorias as $supercategoria)
                                                <option value="{{ $supercategoria->id }}"
                                                    {{ $subcategoria->super_categoria_id == $supercategoria->id ? 'selected' : '' }}>
                                                    {{ $supercategoria->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('super_categoria_id')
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
                                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                        <input type="text" name="nombre" id="nombre" class="form-control"
                                            value="{{ old('nombre', $subcategoria->nombre) }}"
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
                                    {{-- Botón cancelar corregido al listado principal --}}
                                    <a href="{{ route('admin.supercategorias.index') }}" class="btn btn-secondary"><i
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
@endsection
