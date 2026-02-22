@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="text-center position-relative">
        <img src="{{ asset('img/grupo.png') }}" class="w-100 shadow" alt="Caballos Rancho">
        <div class="py-4" style="background-color: #d2b48c;">
            <h1 class="fw-bold text-rancho-brown">Donde la confianza nace y la pasión galopa</h1>
            <p class="italic-rancho">
    "Porque cuando un caballo te entrega su voluntad, el mundo se ve mejor desde las alturas."
</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row align-items-center my-5">
            <div class="col-md-7">
                <p class="fs-5 text-rancho-brown">Desde el primer cepillado hasta el galope en libertad. En Rancho Botas Sucias te enseñamos a entender al caballo, superar tus miedos y formar un equipo inseparable.</p>
            </div>
            <div class="col-md-5 position-relative">
                <img src="{{ asset('img/cepillo.png') }}" class="img-fluid rounded-4 shadow" alt="Cepillado">
                <img src="{{ asset('img/strella.png') }}" style="position: absolute; top: -20px; right: -20px; width: 60px;">
            </div>
        </div>

        <div class="row align-items-center my-5 flex-md-row-reverse">
            <div class="col-md-7">
                <h2 class="fw-bold text-rancho-brown">¿Miedo al caballo? Aquí lo dejamos atrás</h2>
                <p class="fs-5">Si los caballos te imponen respeto o tuviste una mala experiencia, nuestro método se basa en la paciencia. No te lanzamos a la pista; te enseñamos la psicología del caballo para que el miedo se convierta en respeto y luego en amistad.</p>
            </div>
            <div class="col-md-5">
                <img src="{{ asset('img/patrona.png') }}" class="img-fluid rounded-4 shadow" alt="Psicología equina">
            </div>
        </div>

        <div class="row align-items-center my-5">
            <div class="col-md-7">
                <p class="fs-5">Mi compromiso es acompañarte en cada etapa de tu aprendizaje. Desde los fundamentos básicos del cuidado y cepillado, hasta la técnica avanzada del galope. No importa cuánto tiempo tome; mi prioridad es que cada paso que des en el rancho sea firme, seguro y libre de miedos.</p>
            </div>
            <div class="col-md-5 text-center position-relative">
                <img src="{{ asset('img/chispa.png') }}" class="img-fluid rounded-4 shadow">
                <img src="{{ asset('img/gallina.png') }}" style="position: absolute; bottom: -30px; right: 0; width: 80px;">
            </div>
        </div>

        <div class="text-center my-5">
            <h2 class="fw-bold text-rancho-brown">Nuestros Servicios</h2>
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <img src="{{ asset('img/equipo.png') }}" class="img-fluid mb-3">
                    <h4 class="fw-bold">Si NO tienes caballo</h4>
                    <p>Aprende con los nuestros: contamos con ejemplares nobles y expertos para que inicies desde cero.</p>
                </div>
                <div class="col-md-6 mb-4">
                    <img src="{{ asset('img/chiquita.png') }}" class="img-fluid mb-3">
                    <h4 class="fw-bold">Si YA tienes caballo</h4>
                    <p><strong>Conexión Profunda:</strong> Te ayudamos a entender las señales de tu compañero para que dejen de pelear y empiecen a fluir.</p>
                </div>
            </div>
        </div>

        <div class=>
           <h2 class="fw-bold text-center mb-4" style="color: #41261B !important; font-family: 'Playfair Display', serif;">
        ¿Qué aprenderás con nosotros?
    </h2>
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <ul class="list-unstyled fs-5 text-rancho-brown">
                        <li class="mb-3"> <strong>1. El Cuidado Inicial:</strong> El cepillado no es solo estética, es el momento donde creas el vínculo.</li>
                        <li class="mb-3"> <strong>2. Preparación:</strong> Aprender a ensillar y conocer el equipo de seguridad.</li>
                        <li class="mb-3"> <strong>3. La Monta:</strong> Técnicas de ascenso y postura correcta para no lastimar al animal ni a ti mismo.</li>
                        <li class="mb-3"> <strong>4. Comunicación:</strong> Cómo pedirle que camine, pare o gire usando solo tu cuerpo y energía.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="text-center my-5">
            <h3 class="fw-bold">No buscamos que domines al caballo, buscamos que te ganes su confianza.</h3>
            <p class="fs-4 italic text-rancho-brown">Porque cuando un caballo te entrega su voluntad, el mundo se ve mejor desde las alturas.</p>
            <a href="{{ route('registro') }}" class="btn btn-lg px-5 py-3 mt-3 shadow" style="background-color: #3d2314; color: white; border-radius: 50px;">Registrate Ahora</a>
        </div>
    </div>
</div>
@endsection