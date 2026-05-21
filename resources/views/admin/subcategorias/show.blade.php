@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <h1>Subcategoría: {{ $subcategoria->nombre }}</h1>
        <hr>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header text-white">
                        <h4 class="mb-0">Detalles del Registro</h4>
                    </div>
                    <hr>
                    <div class="card-body">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Nombre de la Subcategoría</strong></label>
                                <p class="form-control-plaintext">
                                    <i class="bi bi-tag text-primary"></i> {{ $subcategoria->nombre }}
                                </p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Supercategoría (Padre)</strong></label>
                                <p class="form-control-plaintext">
                                    <i class="bi bi-layers text-primary"></i> {{ $subcategoria->superCategoria->nombre }}
                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label"><strong>Fecha y hora de registro</strong></label>
                                <p class="form-control-plaintext">
                                    <i class="bi bi-calendar-check text-primary"></i>
                                    {{ $subcategoria->created_at->format('d/m/Y H:i:s') }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ route('admin.supercategorias.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left-circle"></i> Volver al listado
                                </a>
                                
                                <a href="{{ route('admin.subcategorias.edit', $subcategoria->id) }}"
                                    class="btn btn-primary">
                                    <i class="bi bi-pencil"></i> Editar Datos
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
