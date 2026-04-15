@extends('layouts.admin')

@section('content')
    {{-- Titulo --}}
    <h1> Datos del Rol: {{ $rol->name }}</h1>
    <hr>
    {{-- Formulario --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">                    
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{url('admin/roles/create')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Nombre del rol</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-person-badge-fill"></i> {{$rol->name}} </p>
                                        
                                    </div>                                    
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Fecha y hora de registro</label>
                                    <div class="input-group">
                                        <p><i class="bi bi-calendar2-check"></i> {{$rol->created_at}} </p>
                                        
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('admin/roles')}}" class="btn btn-secondary"><i class="bi bi-x-lg"></i> Cancelar</a>
                                    <button type="submit" class="btn btn-success"><i class="bi bi-floppy"></i> Crear rol</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection