@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 p-5 rounded shadow" style="background-color: rgba(139, 115, 85, 0.7); color: white;">
            <h2 class="text-center mb-4">Formulario de Inscripción</h2>
            
            <form>
                <div class="mb-3">
                    <label class="form-label">Nombre completo del Alumno</label>
                    <input type="text" class="form-control rounded-pill">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de Nacimiento</label>
                        <input type="date" class="form-control rounded-pill">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono de contacto</label>
                        <input type="tel" class="form-control rounded-pill">
                    </div>
                </div>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-lg px-5" style="background-color: #3d2314; color: white; border-radius: 50px;">Registrate Ahora</button>
                </div>
            </form>
        </div>
    </div>
</div>

<img src="{{ asset('img/cabeza_abajo.png') }}" style="position: absolute; right: -50px; top: 50px; width: 300px; z-index: 1;">
<img src="{{ asset('img/cabeza_arriba.png') }}" style="position: fixed; bottom: 0; left: 0; width: 250px; z-index: -1;">
@endsection