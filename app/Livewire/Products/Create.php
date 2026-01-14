<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $price;
    public $stock = 0;
    public $description;

    public function store()
    {
        //validar los datos del formulario con el método validate de Livewire
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        //crear el producto en la base de datos, con el modelo Product y los datos validados
        Product::create($validated);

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
