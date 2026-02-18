<?php

use App\Models\Vacante;
use Livewire\Component;
use Livewire\Attributes\On;
use Carbon\Carbon;

new class extends Component
{

    public $termino;
    public $categoria;
    public $salario;

    // Importar el "Livewire\Attributes\On" para poder hacer uso de el "#[On('')]"
    // El "[On('')]" despues de #, capta el evento disparado del hijo u cualquier otro componente, sale tipo comentario pero funciona, dado que aun no es soportado por el editor

    #[On('datosBusqueda')]
    public function buscar($termino, $categoria, $salario)
    {
        $this->termino = $termino;
        $this->categoria = $categoria;
        $this->salario = $salario;
    }

    public function with()
    {
        return [
            'vacantes' => Vacante::when($this->termino, function($query) {
                $query->where('titulo', 'LIKE', "%{$this->termino}%");
            })
            ->when($this->termino, function($query) {
                $query->orWhere('empresa', 'LIKE', "%{$this->termino}%");
            })
            ->when($this->categoria, function($query) {
                $query->where('categoria_id', $this->categoria);
            })
            ->when($this->salario, function($query) {
                $query->where('salario_id', $this->salario);
            })
            ->paginate(20),
        ];
    }
};
?>

<div>
    <livewire:filtrar-vacantes />

    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <h3 class="font-extrabold text-4xl text-gray-700 mb-12">Nuestras Vacantes Disponibles</h3>

            <div class="bg-white shadow-sm rounded-lg p-6 divide-y divide-gray-300">
                @forelse ( $vacantes as $vacante )
                    <div class="md:flex md:justify-between md:items-center py-5">
                        <div class="md:flex-1">
                            <a class="text-3xl font-extrabold text-gray-600 mb-2" href="{{ route('vacantes.show', $vacante->id) }}">
                                {{ $vacante->titulo }}
                            </a>
                            <p class="text-base text-gray-600 my-1">{{ $vacante->empresa }}</p>
                            <p class="text-xs font-bold text-gray-600 my-1">{{ $vacante->categoria->categoria }}</p>
                            <p class="text-base text-gray-600 my-1">{{ $vacante->salario->salario }}</p>
                            <p class="font-bold text-xs text-gray-600">
                                Último día para postularse:
                                <span class="font-normal">{{ Carbon::parse($vacante->ultimo_dia)->isoFormat('LL') }}</span>
                            </p>
                        </div>
                        <div class="mt-5 md:mt-0">
                            <a class="bg-indigo-500 p-3 text-sm uppercase font-bold text-white rounded-lg block text-center" href="{{ route('vacantes.show', $vacante->id) }}">Ver Vacante</a>
                        </div>
                    </div>
                @empty
                    <p class="p-3 text-center text-sm text-gray-600">No Hay Vacantes Aún</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
