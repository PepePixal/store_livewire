<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Product;
use Livewire\Attributes\Validate;

class ProductForm extends Form
{
    public $name;
    public $price;
    public $stock = 0;
    public $description;

    public function save()
    {
        //validar los datos del formulario con el método validate de Livewire
        //si hay algun error de validación se lanzará una excepción y
        //no se ejecutará el código siguiente
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        //crear el producto en la base de datos, con el modelo Product y los datos validados
        Product::create($validated);
    }
}
