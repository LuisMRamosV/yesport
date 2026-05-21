@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1>Categoría: {{ $supercategoria->nombre }}</h1>
    <hr>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="nombre"><strong>Nombre</strong></label>
                                <p><i class="bi bi-card-text"></i> {{ $supercategoria->nombre }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="fecha"><strong>Fecha y hora de registro</strong></label>
                                <p><i class="bi bi-clock"></i> {{ $supercategoria->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-12">
                            
                            <a href="{{ route('admin.supercategorias.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Volver
                            </a>
                            
                            
                            <a href="{{ route('admin.supercategorias.edit', $supercategoria->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Editar este registro
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection