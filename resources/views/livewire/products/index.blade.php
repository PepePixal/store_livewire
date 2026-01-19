<div class="flex flex-1 flex-col gap-5 rounded-xl h-full w-full">
    <!-- mostrar alerta de exitiso al crear producto, si existe la variable de sesión 'success' -->
    @if(session('success'))
        <!-- success Alert de penguinui.com -->
        <div x-data="{ alertIsVisible: true }" x-show="alertIsVisible" class="relative w-full overflow-hidden rounded-radius border border-success bg-surface text-on-surface dark:bg-surface-dark dark:text-on-surface-dark" role="alert" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90">
            <div class="flex w-full items-center gap-2 bg-success/10 p-4">
                <div class="bg-success/15 text-success rounded-full p-1" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-2">
                    <h3 class="text-sm font-semibold text-success">Mensaje de pruduct</h3>
                    <p class="text-xs font-medium sm:text-sm">{{session('success')}}</p>
                </div>
                <button type="button" @click="alertIsVisible = false" class="ml-auto" aria-label="dismiss alert">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" fill="none" stroke-width="2.5" class="w-4 h-4 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Botón para crear nuevo producto -->
    <div class="text-right">
        <a href="{{route('products.create')}}"
        class=" whitespace-nowrap rounded bg-blue-500 border border-blue-500 px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark" role="button">
            Creatre New Product
        </a>
    </div>

    <!-- {{-- tabla de la biblioteca https://www.penguinui.com/components/table con taildwindCSS--}} -->
    <div class="overflow-hidden w-full overflow-x-auto rounded-radius border border-outline dark:border-outline-dark">
        <table class="w-full text-left text-sm text-on-surface dark:text-on-surface-dark">
            <thead class="border-b border-outline bg-surface-alt text-sm text-on-surface-strong dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
                <tr>
                    <th scope="col" class="p-4">Product ID</th>
                    <th scope="col" class="p-4">Name</th>
                    <th scope="col" class="p-4">Stock</th>
                    <th scope="col" class="p-4">Price</th>
                    <th scope="col" class="p-4">Created At</th>
                    <th scope="col" class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline dark:divide-outline-dark">
                {{-- si hay productos --}}
                @forelse ($products as $product)
                    <tr>
                        <td class="p-4">{{$product->id}}</td>
                        <td class="p-4">{{$product->name}}</td>
                        <td class="p-4">{{$product->stock}}</td>
                        <td class="p-4">{{$product->price}}</td>
                        <td class="p-4">{{$product->created_at}}</td>
                        <td class="p-4" flex items-center gap-2>
                            <!-- wire:navigate para que livewire maneje la navegación sin recargar la página -->
                            <a href="{{route('products.edit', $product)}}" wire:navigate>
                                <!-- https://www.penguinui.com/components/buttons -->
                                <button type="button" class="whitespace-nowrap rounded-radius bg-success border border-success px-4 py-2 text-xs font-medium tracking-wide text-onSuccess transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-success active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-success dark:border-success dark:text-onSuccess dark:focus-visible:outline-success">
                                    Edit
                                </button>
                            </a>
                            
                            <!-- https://www.penguinui.com/components/buttons -->
                            <!-- al pulsar el botón se ejecuta el método delete del componente Index, enviando el producto -->
                             <!-- para confirmacion de borrado más segura:
                             wire:confirm.prompt="Are you sure?\n\nType DELETE to confirm|DELETE" -->
                             
                            <button
                            wire:click="delete({{ $product }})"
                            wire:confirm="Estás seguro de borrar este producto?"
                            type="button" class="whitespace-nowrap rounded-radius bg-danger border border-danger px-4 py-2 text-xs font-medium tracking-wide text-onDanger transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-danger dark:border-danger dark:text-onDanger dark:focus-visible:outline-danger">
                                Borrar
                            </button>
                        </td>
                    </tr>
                {{-- si no hay productos --}}
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center">Productos no encontrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $products->links() }}
        </div>
    </div>
</div>

