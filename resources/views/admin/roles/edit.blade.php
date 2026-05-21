@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Modificar Rol: {{ $rol->name }} </h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">                    
                    <form action="{{ route('admin.roles.update', $rol->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Nombre del rol(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person-badge-fill"></i>
                                        </span>
                                        {{-- old('name', $rol->name) asegura que se mantenga el error o el dato original --}}
                                        <input type="text" name="name" id="name"
                                            value="{{ old('name', $rol->name) }}" class="form-control"
                                            placeholder="Nombre del rol" required>
                                    </div>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    
                                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-lg"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-floppy"></i> Actualizar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
