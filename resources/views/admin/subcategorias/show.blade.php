@extends('layouts.admin')

@section('content')
    <h1>Categoría: {{ $subcategoria->nombre }}</h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('admin/subcategorias/create') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre</label>
                                    <p><i class="bi bi-card-text"></i></i> {{ $subcategoria->nombre }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Categoría principal</label>
                                    <p><i class="bi bi-card-text"></i></i> {{ $subcategoria->superCategoria->nombre }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <label for="name">Fecha y hora de registro</label>
                                <div class="input-group">
                                    <p><i class="bi bi-clock"></i> {{ $subcategoria->created_at }} </p>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ url('admin/supercategorias') }}" class="btn btn-secondary"><i
                                        class="bi bi-x-lg"></i>
                                    Volver</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
