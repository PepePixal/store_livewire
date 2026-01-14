<!-- valores a recibir, que se le pasen desde el componente padre -->
@props([
    'label',
    'name' 
])

<div class="flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
    <label
        for="{{ $name }}"
        class="w-fit pl-0.5 text-sm">
        {{ $label }}
    </label>
    <!-- con ({ $atributes }) el input podrá recibir cualquier atributo adicional que se le pase desde el componente padre -->
    <input
        {{ $attributes }}
        id="{{ $name }}" 
        name="{{ $name }}"
        type="text" 
        class="w-full rounded-radius border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark" 
    />

    <!-- mostrar mensaje de error si existe error de validación para este campo -->
    @error($name)
        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
    @enderror
</div>