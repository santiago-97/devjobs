<?php

use Livewire\Component;
use App\Models\Vacante;
use Carbon\Carbon;

new class extends Component
{
    public function mostrarAlerta($vacante_id)
    {
        $this->dispatch('mostrarAlerta', $vacante_id);
    }

    public function eliminarVacante(Vacante $vacante)
    {
        $vacante->delete();
    }

    // Pasar valores a la vista componente livewire
    public function with(): array
    {
        return [
            'vacantes' => Vacante::where('user_id', auth()->user()->id)->paginate(10),
        ];
    }
};
?>


<div class="bg-white dark:bg-white-800 overflow-hidden shadow-sm sm:rounded-lg">
    @forelse ( $vacantes as $vacante )
        <div class="p-6 text-gray-900 dark:text-black-900 border-b border-gray-200 md:flex md:justify-between md:items-center">
            <div class="space-y-3">
                <a href="{{ route('vacantes.show', $vacante->id) }}" class="text-xl font-bold">
                    {{ $vacante->titulo }}
                </a>
                <p class="text-sm text-gray-600 font-bold">{{ $vacante->empresa }}</p>
                <p class="text-sm text-gray-500">Último día: {{ Carbon::parse($vacante->ultimo_dia)->isoFormat('LL') }}</p>
            </div>
            <div class="flex flex-col md:flex-row items-stretch gap-3 mt-5 md:mt-0">
                <a href="{{ route('candidatos.index', $vacante) }}" class="bg-slate-800 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">
                    {{ $vacante->candidatos->count() }}
                    Candidatos
                </a>
                <a href="{{ route('vacantes.edit', $vacante->id) }}" class="bg-blue-800 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">Editar</a>
                <button wire:click="mostrarAlerta({{ $vacante->id }})" class="bg-red-600 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">Eliminar</button>
            </div>
        </div>
    @empty
        <p class="p-3 text-sm text-gray-600">No hay vacantes que mostrar</p>
    @endforelse

    <div class="flex text-center justify-center my-10">
        {{ $vacantes->links() }}
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Livewire.on('mostrarAlerta', vacanteId => {
            Swal.fire({
                title: "Eliminar Vacante?",
                text: "Una vacante eliminada no se puede recuperar",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, ¡Eliminar!",
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.eliminarVacante(vacanteId);

                    Swal.fire({
                        title: "Se eliminó la Vacante",
                        text: "Eliminado Correctamente",
                        icon: "success"
                    });
                }
            });
        });
    </script>
@endpush
