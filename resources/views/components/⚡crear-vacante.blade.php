<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Salario;
use App\Models\Categoria;
use App\Models\Vacante;

new class extends Component
{
    public $titulo = '';
    public $salario = '';
    public $categoria = '';
    public $empresa = '';
    public $ultimo_dia = '';
    public $descripcion = '';
    public $imagen = '';

    use WithFileUploads;

    // public function save()
    // {
    //     $vacante = Vacante::create([
    //         'titulo' => $this->titulo,
    //         'salario' => $this->salario,
    //     ]);
    // }

    protected $rules = [
        'titulo' => 'required|string',
        'salario' => 'required',
        'categoria' => 'required',
        'empresa' => 'required',
        'ultimo_dia' => 'required',
        'descripcion' => 'required',
        'imagen' => 'required|image|max:1024',
    ];

    public function crearVacante()
    {
        $datos = $this->validate();

        // Almacenar la Imagen
        $imagen = $this->imagen->store('vacantes', 'public');
        $datos['imagen'] = str_replace('public/vacantes/', '', $imagen);

        // Crear la Vacante
        Vacante::create([
            'titulo' => $datos['titulo'],
            'salario_id' => $datos['salario'],
            'categoria_id' => $datos['categoria'],
            'empresa' => $datos['empresa'],
            'ultimo_dia' => $datos['ultimo_dia'],
            'descripcion' => $datos['descripcion'],
            'imagen' => $datos['imagen'],
            'user_id' => auth()->user()->id,
        ]);

        // Crear un Mensaje
        session()->flash('mensaje', 'La Vacante se publicó correctamente');

        // Redireccionar al Usuario
        return redirect()->route('vacantes.index');
    }

    // Pasar valores a la vista componente livewire
    // Consultar BD
    public function with(): array
    {
        return [
            'salarios' => Salario::all(),
            'categorias' => Categoria::all(),
        ];
    }
};
?>

<form class="md:w-1/2 space-y-5" wire:submit.prevent='crearVacante'>
    <!-- Vacante Titulo -->
    <div>
        <x-input-label for="titulo" :value="__('Titulo Vacante')" />
        <x-text-input id="titulo" class="block mt-1 w-full" type="text" wire:model.live="titulo" :value="old('titulo')" placeholder="Titulo Vacante"/>
        <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
    </div>

    <!-- Vacante Salario -->
    <div>
        <x-input-label for="salario" :value="__('Salario Mensual')" />
        <select id="salario" wire:model.live="salario" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-white-900 dark:text-black-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            <option>-- Seleccione --</option>
            @foreach ( $salarios as $salario )
                <option value="{{ $salario->id }}">{{ $salario->salario }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('salario')" class="mt-2" />
    </div>

    <!-- Vacante Categoria -->
    <div>
        <x-input-label for="categoria" :value="__('Categoria')" />
        <select id="categoria" wire:model.live="categoria" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-white-900 dark:text-black-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            <option>-- Seleccione --</option>
            @foreach ( $categorias as $categoria )
                <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('categoria')" class="mt-2" />
    </div>

    <!-- Vacante Empresa -->
    <div>
        <x-input-label for="empresa" :value="__('Empresa')" />
        <x-text-input id="empresa" class="block mt-1 w-full" type="text" wire:model.live="empresa" :value="old('empresa')" placeholder="Empresa: Ej. Netflix, Uber, Shopify"/>
        <x-input-error :messages="$errors->get('empresa')" class="mt-2" />
    </div>

    <!-- Vacante Último dia de Postulación -->
    <div>
        <x-input-label for="ultimo_dia" :value="__('Último día para postularse')" />
        <x-text-input id="ultimo_dia" class="block mt-1 w-full" type="date" wire:model.live="ultimo_dia" :value="old('ultimo_dia')"/>
        <x-input-error :messages="$errors->get('ultimo_dia')" class="mt-2" />
    </div>

    <!-- Vacante Descripción Puesto -->
    <div>
        <x-input-label for="descripcion" :value="__('Descripción Puesto')" />
        <textarea wire:model.live="descripcion" placeholder="Descripción general del puesto, experiencia" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-white-900 dark:text-black-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm h-72"></textarea>
        <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
    </div>

    <!-- Vacante Imagen -->
    <div>
        <x-input-label for="imagen" :value="__('Imagen')" />
        <x-text-input id="imagen" class="block mt-1 w-full" type="file" wire:model.live="imagen" accept="image/*"/>
        <div class="my-5 w-80">
            @if ($imagen)
                Imagen Seleccionada: <img src="{{ $imagen->temporaryUrl() }}" alt="Imagen Seleccionada">
            @endif
        </div>
        <x-input-error :messages="$errors->get('imagen')" class="mt-2" />
    </div>

    <!-- Vacante Boton -->
    <x-primary-button>
        Crear Vacante
    </x-primary-button>

</form>
