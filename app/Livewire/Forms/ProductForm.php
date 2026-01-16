<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Product;

class ProductForm extends Form
{
    // la propiedad $product puede ser nula y no se necesita al crear un producto nuevo,
    // o una instancia del modelo Product cuando se EDITA un producto existente
    public ?Product $product;

    public $name;
    public $price;
    public $stock = 0;
    public $description;

    //método para validar y guardar el NUEVO producto en la base de datos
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

    //método para cargar los datos del pruducto EDITADO en el formulario
    public function setProduct(Product $product)
    {
        $this->product = $product;

        //asignar los valores del producto a las propiedades del formulario
        $this->name = $product->name;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->description = $product->description;
    }

    public function update()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        //actualizar el producto existente con los datos validados
        $this->product->update($validated);
    }

}
