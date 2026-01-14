<?php

namespace App\Livewire\Products;

use App\Livewire\Forms\ProductForm;
use App\Models\Product;
use Livewire\Component;

class Create extends Component
{
    //llamada a la clase ProductForm, que contiene la validación de los datos del formulario
    public ProductForm $form;

    public function store()
    {
        // Llamada al método save de la clase ProductForm,
        // para validar y guardar el producto en la base de datos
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
