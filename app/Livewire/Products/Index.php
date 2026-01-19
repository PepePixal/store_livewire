<?php

namespace App\Livewire\Products;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;

class Index extends Component
{
    //trait (rasgo o módulo) de livewire para paginación
    use WithPagination;

    //método para ELIMINAR un producto, con el botón eliminar de la vista
    public function delete(Product $product)
    {
        //elimina el producto recibido como parámetro
        $product->delete();

        //mensaje flash de sesión para notificar que se borró el producto
        session()->flash('success', 'Producto ELIMINADO correctamente.');

        //redirigir a la misma página de productos
        $this->redirectRoute('products.index', navigate: true);
    }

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
