@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Creacion de un nuevo usuario </h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">

                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.usuarios.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="rol">Roles(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-shield-fill-exclamation"></i>
                                        </span>
                                        <select name="rol" id="rol" class="form-control" required>
                                            <option value="">-- Seleccione un rol --</option>
                                            @foreach ($roles as $role)
                                                @if (!($role->name == 'SUPER ADMINISTRADOR'))
                                                    <option value="{{ $role->name }}">
                                                        {{old('rol') == $role->name ? 'selected' : ''}}
                                                        {{ $role->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('rol')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nombre de la persona(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person-badge-fill"></i>
                                        </span>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Nombre de la persona" required>
                                    </div>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Ingrese el correo(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-envelope-at"></i>
                                        </span>
                                        <input type="text" name="email" id="email" class="form-control"
                                            placeholder="ejemplo@info.com" required>
                                    </div>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Contraseña(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-asterisk"></i>
                                        </span>
                                        <input type="password" name="password" id="password" class="form-control"
                                            placeholder="#############" required>
                                    </div>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password-confirm">Confirmar contraseña(*)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-asterisk"></i>
                                        </span>
                                        <input type="password" name="password_confirmation" id="password-confirm"
                                            class="form-control" placeholder="#############" required>
                                    </div>
                                    @error('password_confirmation')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary"><i
                                            class="bi bi-x-lg"></i>
                                        Cancelar</a>
                                    <button type="submit" class="btn btn-success"><i class="bi bi-floppy"></i> Crear Nuevo
                                        Usuario</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
