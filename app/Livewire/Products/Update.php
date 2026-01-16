<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Component;
use App\Livewire\Forms\ProductForm;


class Update extends Component
{
    //Declara una propiedad pública $form, de tipo ProductForm.
    //Esta instancia gestiona la validación y los datos del formulario.
    public ProductForm $form;

    //método que se ejecuta automáticamente al inicializar el componente Livewire,
    //recibe como parámetro el producto a editar
    public function mount(Product $product)
    {
        //llama al método setProduct del del ProductForm,
        //enviando el producto del formulario recibido como parámetro
        $this->form->setProduct($product);
    }

    public function store() 
    {
        $this->form->update();

        session()->flash('success', 'Producto actualizado con éxito.');

        $this->redirectRoute('products.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.products.create');
    }
}
