@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1>Categorías {{ $categoria->nombre }}</h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">

                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('admin/categorias/create') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre</label>
                                    <p><i class="bi bi-card-text"></i></i> {{ $categoria->nombre }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">subcategoría </label>
                                    <p><i class="bi bi-card-text"></i></i>
                                        {{ $categoria->subCategoria->nombre }} →
                                        {{ $categoria->subCategoria->supercategoria->nombre }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nombre">Slug</label>
                                    <p><i class="bi bi-link-45deg"></i>{{ $categoria->slug }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="descripcion">descripcion</label>
                                    <p><i class="bi bi-file-text"></i>{{ $categoria->descripcion }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <label for="name">Fecha y hora de registro</label>
                                <div class="input-group">
                                    <p><i class="bi bi-calendar2-check"></i> {{ $categoria->created_at }} </p>

                                </div>
                            </div>
                            <hr>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <a href="{{ url('admin/categorias') }}" class="btn btn-secondary"><i
                                            class="bi bi-x-lg"></i>
                                        Volver</a>
                                    <a href="{{ route('admin.categorias.edit', $categoria->id) }}"
                                        class="btn btn-primary">
                                        <i class="bi bi-pencil"></i> Editar este registro
                                    </a>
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
