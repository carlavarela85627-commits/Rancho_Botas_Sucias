@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="text-center mb-5">
        <img src="{{ asset('img/grupo3.png') }}" class="img-fluid rounded shadow" alt="Actividades">
    </div>

    <h2 class="text-center mb-5">Actividades que puedes aprender</h2>

    <div class="row align-items-center mb-5">
        <div class="col-md-5">
            <h3 class="fw-bold">Carrera de Barriles</h3>
            <p>Es una disciplina del rodeo donde el jinete debe recorrer tres barriles colocados en forma de triángulo.</p>
        </div>
        <div class="col-md-7">
            <img src="{{ asset('img/barriles.png') }}" class="img-fluid rounded shadow">
        </div>
    </div>

    <div class="row align-items-center mb-5 flex-md-row-reverse">
        <div class="col-md-5">
            <h3 class="fw-bold">Amarre de Chiva</h3>
            <p>Es una prueba del rodeo, donde el jinete debe bajarse rápido del caballo y amarrar una chiva.</p>
        </div>
        <div class="col-md-7">
            <img src="{{ asset('img/amarre.png') }}" class="img-fluid rounded shadow">
        </div>
    <div class="row align-items-center mb-5">
        <div class="col-md-5">
            <h3>Carrera de Polos</h3>
            <p>Es una prueba del rodeo donde el jinete debe pasar en zigzag entre varios polos o postes alineados a toda velocidad.</p>
        </div>
        <div class="col-md-7">
            <img src="{{ asset('img/polos.png') }}" class="img-fluid rounded shadow">
        </div>
    </div>

    <div class="row text-center my-5">
        <div class="col-md-6">
            <h3>Paseos</h3>
            <img src="{{ asset('img/paseos.png') }}" class="img-fluid rounded shadow mb-3">
            <p>Disfruta de la naturaleza en recorridos guiados por los paisajes de Casas Grandes.</p>
        </div>
        <div class="col-md-6">
            <h3>Arena</h3>
            <img src="{{ asset('img/arena.png') }}" class="img-fluid rounded shadow mb-3">
            <p>Práctica y perfeccionamiento en nuestra arena profesional totalmente equipada.</p>
        </div>
    </div>
</div>
@endsection