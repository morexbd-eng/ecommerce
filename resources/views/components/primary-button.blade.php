<button 
    type="{{ $type ?? 'button' }}"
    class="btn btn-dark btn-sm {{ $block ? 'btn-block' : '' }} {{ $class ?? '' }}"
    {{ $attributes }}
>
    {{ $slot }}
</button>