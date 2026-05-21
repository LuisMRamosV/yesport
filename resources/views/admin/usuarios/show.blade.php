@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Datos del usuario {{ $usuario->name }} </h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">

                    <h4>Datos registrados</h4>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="rol">Rol</label>
                                <p><i class="bi bi-shield-fill-exclamation"></i>
                                    {{ $usuario->roles->pluck('name')->implode(', ') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nombre de la persona</label>
                                <p><i class="bi bi-person-badge-fill"></i> {{ $usuario->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Ingrese el correo(*)</label>
                                <p><i class="bi bi-envelope-at"></i> {{ $usuario->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="name">Fecha y hora de registro</label>
                            <div class="input-group">
                                <p><i class="bi bi-calendar2-check"></i> {{ $usuario->created_at }} </p>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary"><i
                                        class="bi bi-x-lg"></i>
                                    volver</a>
                                <a href="{{ route('admin.usuarios.edit', $usuario->id) }}"
                                    class="btn btn-primary">
                                    <i class="bi bi-pencil"></i> Editar este registro
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
