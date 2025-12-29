@props(['disabled' => false])

<input @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'p-2
                        rounded-md border border-gray-300 shadow-sm
                        focus-visible:border-indigo-500
                        focus-visible:ring-2 focus-visible:ring-indigo-500
                        focus-visible:outline-none
                    ',
    ]) }}>
