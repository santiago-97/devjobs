<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Vacante;
use App\Notifications\NuevoCandidato;

new class extends Component
{
    use WithFileUploads;

    public $cv;
    public $vacante;

    protected $rules = [
        'cv' => 'required|mimes:pdf',
    ];

    public function mount(Vacante $vacante)
    {
        $this->vacante = $vacante;
    }

    public function postularme()
    {
        // Validar datos del formulario con los $rules
        $datos = $this->validate();

        // Almacenar CV en el disco duro
        $cv = $this->cv->store('cv', 'public');
        $datos['cv'] = str_replace('public/cv/', '', $cv);

        // Crear la Postulacion - Crear candidato a la vacante
        $this->vacante->candidatos()->create([
            'user_id' => auth()->user()->id,
            'cv' => $datos['cv'],
        ]);

        // Crear notificación y enviar el email
        // Pasamos los datos hacia la clase de NuevoCandidato
        $this->vacante->reclutador->notify(new NuevoCandidato($this->vacante->id, $this->vacante->titulo, auth()->user()->id));

        // Mostrar el usuario un mensaje de confirmación
        session()->flash('mensaje', 'Se envió correctamente tu información, mucha suerte.');

        return redirect()->back();
    }
};
?>

<div class="bg-gray-100 p-5 mt-10 flex flex-col justify-center items-center">
    <h3 class="text-center text-2xl font-bold my-4">Postularme a esta vacante</h3>

    @if (session()->has('mensaje'))
        <p class="text-sm uppercase rounded-lg border border-green-600 bg-green-100 text-green-600 font-bold p-2 my-5">
            {{ session('mensaje') }}
        </p>
    @else
        <form class="w-96 mt-5" action="" wire:submit.prevent='postularme'>
            <div class="mb-4">
                <x-input-label for="cv" class="uppercase text-gray-400 mb-4" :value="__('Curriculum u Hoja de Vida (PDF)')" />
                <x-text-input id="cv" class="block mt-1 w-full" type="file" wire:model.live="cv" accept=".pdf"/>
                <x-input-error :messages="$errors->get('cv')" class="mt-2" />
            </div>

            <x-primary-button class="my-5">
                Postularme
            </x-primary-button>
        </form>
    @endif
</div>
