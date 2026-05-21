@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Datos del Rol: {{ $rol->name }}</h1>
    <hr>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Información registrada</h4>
                </div>
                <div class="card-body">
                    {{-- Se elimina el form porque es una vista de solo lectura (Show) --}}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="name"><strong>Nombre del rol</strong></label>
                                <div>
                                    <i class="bi bi-person-badge-fill"></i> {{ $rol->name }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="name"><strong>Fecha y hora de registro</strong></label>
                                <div>
                                    <i class="bi bi-calendar2-check"></i> {{ $rol->created_at->format('d/m/Y H:i:s') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">                                
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Volver
                                </a>                                
                                <a href="{{ route('admin.roles.edit', $rol->id) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil"></i> Editar este rol
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
