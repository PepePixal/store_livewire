<?php

namespace App\Livewire\Products;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;

class Index extends Component
{
    //trait (rasgo o módulo) de livewire para paginación
    use WithPagination;

    // definición de propiedad pública
    // public $products;

    // función que se ejecuta solo una vez. Como un constructor
    // public function mount()
    // {
    //     obtine get(), 10 registros de productos, con la clase del modelo Products
    //     y los asigna a la propiedad pública $products
    //     $this->products = Product::paginate(10);
    // }

    //función que se ejecuta en cada renderizado del componente, 
    //cada vez que hay un cambio en el componente
    public function render()
    {
        return view('livewire.products.index', [
            //obtiene productos oredenados por el último,
            // y con paginación de a 10, con menú completo
            'products' => Product::latest()->paginate(10)

            //paginación de a 10, con menú simple
            // 'products' => Product::simplePaginate(10)
        ]);
    }
}
