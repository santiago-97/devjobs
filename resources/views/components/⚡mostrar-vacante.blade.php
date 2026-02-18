<?php

use Livewire\Component;
use Carbon\Carbon;
use App\Models\Vacante;

new class extends Component
{
    // Variable definida para que el componente reciba el valor pasado y muestre la vista del componente
    // Solo se declara para poder recibir el valor que nos pasan
    // Pero si queremos traer valores de la BASE DE DATOS tenemos que llamar al modelo y pasar el valor a la vista con la funcion with()
    public $vacante;

};
?>

<div class="p-10">
    <div class="mb-5">
        <h3 class="font-bold text-3xl text-gray-800 my-3">
            {{ $vacante->titulo }}
        </h3>

        <div class="md:grid md:grid-cols-2 bg-gray-100 p-4 my-10">
            <p class="font-bold text-sm uppercase text-gray-800 my-3">Empresa:
                <span class="normal-case font-normal"> {{ $vacante->empresa }}</span>
            </p>

            <p class="font-bold text-sm uppercase text-gray-800 my-3">Último día para postularse:
                <span class="normal-case font-normal"> {{ Carbon::parse($vacante->ultimo_dia)->isoFormat('LL') }}</span>
            </p>

            <p class="font-bold text-sm uppercase text-gray-800 my-3">Categoría:
                <span class="normal-case font-normal"> {{ $vacante->categoria->categoria }}</span>
            </p>

            <p class="font-bold text-sm uppercase text-gray-800 my-3">Salario:
                <span class="normal-case font-normal"> {{ $vacante->salario->salario }}</span>
            </p>
        </div>
    </div>

    <div class="md:grid md:grid-cols-6 gap-4">
        <div class="md:col-span-2">
            <img src="{{ asset('storage/vacantes/' . $vacante->imagen) }}" alt="{{ 'Imagen Vacante ' . $vacante->titulo }}">
        </div>
        <div class="md:col-span-4">
            <h2 class="text-2xl font-bold mb-5">Descripción del Puesto</h2>
            <p>{{ $vacante->descripcion }}</p>
        </div>
    </div>

    @guest
        <div class="mt-5 bg-gray-100 border border-dashed p-5 text-center">
            <p>
                ¿Deseas aplicar a esta vacante? <a class="font-bold text-indigo-600" href="{{ route('register') }}"> Obten una cuenta y aplica a esta y otras vacantes </a>
            </p>
        </div>
    @endguest

    <!-- El "can" o "no can", usa los permisos del policy el cual esta asociado el componente, como si fuera el controlador quien esta haciendo uso del permiso -->
    <!-- El "can" tal usuario "puede" crear(create) -->
    <!-- El "cannot" tal usuario "no puede" crear(create) -->
    @cannot('create', Vacante::class)
        <livewire:postular-vacante :vacante="$vacante"/>
    @endcannot
</div>
