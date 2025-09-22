<div class="relative">
    @if($icon)
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-400">
            {!! $icon !!}
        </span>
    @endif
    
    <input type="{{ $type }}"
           id="{{ $name }}"
           name="{{ $name }}"
           value="{{ $value }}"
           {{ $required ? 'required' : '' }}
           {{ $attributes->merge([
               'class' => 'block w-full ' . ($icon ? 'pl-10' : 'pl-4') . ' pr-4 py-2.5
                          text-gray-900 dark:text-white bg-transparent
                          border-0 border-b-2 border-gray-300 dark:border-gray-600
                          focus:outline-none focus:ring-0
                          focus:border-indigo-600 dark:focus:border-indigo-500
                          peer placeholder-transparent'
           ]) }}
           placeholder="{{ $placeholder ?? $label }}"
    />
    
    <label for="{{ $name }}"
           class="absolute text-sm duration-300 transform
                  -translate-y-6 scale-75 top-3 origin-[0]
                  {{ $icon ? 'left-10' : 'left-4' }}
                  peer-placeholder-shown:scale-100
                  peer-placeholder-shown:translate-y-0
                  peer-focus:scale-75 peer-focus:-translate-y-6
                  text-gray-500 dark:text-gray-400
                  peer-focus:text-blue-600 dark:peer-focus:text-blue-500">
        {{ $label }}
    </label>
</div>