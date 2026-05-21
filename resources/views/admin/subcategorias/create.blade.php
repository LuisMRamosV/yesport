@extends('layouts.admin')

@section('content')
    <h1> Creación de subcategorías </h1>
    <hr>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    {{-- CAMBIO CRÍTICO: Usamos route() para que Laravel genere la URL de POST correcta --}}
                    <form action="{{ route('admin.subcategorias.store') }}" method="POST">
                        @csrf
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="super_categoria_id">Supercategoría (*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-list-ul"></i>
                                        </span>

                                        <select name="super_categoria_id" id="super_categoria_id" class="form-control" required>
                                            <option value="">Seleccione una supercategoría</option>
                                            @foreach ($supercategorias as $supercategoria)
                                                <option value="{{ $supercategoria->id }}"
                                                    {{ old('super_categoria_id') == $supercategoria->id ? 'selected' : '' }}>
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                        <input type="text" name="nombre" id="nombre" class="form-control"
                                            value="{{ old('nombre') }}" placeholder="Nombre de la Categoría" maxlength="25"
                                            required>
                                    </div>
                                    @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('admin/supercategorias') }}" class="btn btn-secondary"><i
                                            class="bi bi-x-lg"></i>
                                        Cancelar</a>
                                    <button type="submit" class="btn btn-success"><i class="bi bi-floppy"></i> Crear nueva
                                        categoria</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection