<?php

namespace App\Livewire\Products;

use App\Livewire\Forms\ProductForm;
use App\Models\Product;
use Livewire\Component;

class Create extends Component
{
    //Declara una propiedad pública $form de tipo ProductForm.
    //Esta instancia gestiona la validación y los datos del formulario.
    public ProductForm $form;

    public function store()
    {
        // Llamada al método save() de la clase ProductForm,
        // que valida y guarda el producto en la base de datos
        $this->form->save();

        //variable de sesión flash 'success' y su valor, para mostrar mensaje en la vista index
        session()->flash('success', 'creado con éxito.');

        //redirección con Laravel, recargando toda la página
        // redirect()->route('products.index');

        //redirección con Livewire, sin recargar toda la página
        $this->redirectRoute('products.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.products.create');
    }
}
