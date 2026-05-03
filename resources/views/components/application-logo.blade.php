<div class="logo">
    <a href="{{ $url ?? url('/') }}">
        <img 
            src="{{ $src ?? asset('/common/img/logo.png') }}" 
            alt="AppLogo"
            style="
                width: {{ isset($width) ? $width.'px' : 'auto' }};
                height: {{ isset($height) ? $height.'px' : 'auto' }};
                max-width: {{ isset($maxWidth) ? $maxWidth.'%' : '100%' }};
                object-fit: contain;
            "
        >
    </a>
</div>