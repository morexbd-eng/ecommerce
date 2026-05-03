@props([
    'name',
    'label' => null,
    'required' => false,
    'preview' => null, // existing image path
])

@php
    // যদি preview থাকে → storage path বানাও
    $previewUrl = $preview 
        ? asset('storage/' . $preview) 
        : 'https://placehold.co/400x400?text=Image';
@endphp

<div class="form-group row mb-3">

    {{-- Label --}}
    @if($label)
        <div class="col-3">
            <label class="form-label">
                {{ $label }}
                @if($required)
                    <span class="text-danger">*</span>
                @endif
            </label>
        </div>
    @endif

    <div class="col-8">

        {{-- Hidden old image --}}
        @if($preview)
            <input type="hidden" name="old_{{ $name }}" value="{{ $preview }}">
        @endif

        {{-- File Input --}}
        <input 
            type="file"
            name="{{ $name }}"
            accept="image/*"
            class="form-control @error($name) is-invalid @enderror"
            {{ $required ? 'required' : '' }}
            onchange="previewImage(event, '{{ $name }}')"
        >

        {{-- Error --}}
        @error($name)
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-1">
        {{-- Image Preview --}}
        <img 
            id="preview_{{ $name }}" 
            src="{{ $previewUrl }}" 
            alt="Preview"
            style="max-height:45px; max-width:45px; border:.5px solid #ddd; padding:2px;"
        >
    </div>

</div>

{{-- Script (global safe) --}}
@once
<script>
    function previewImage(event, name) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e){
                document.getElementById('preview_' + name).src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endonce