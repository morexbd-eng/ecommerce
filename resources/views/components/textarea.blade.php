@props([
    'name',
    'label' => null,
    'placeholder' => '',
    'value' => '',
    'rows' => 4,
    'required' => false,
    'summernote' => false,
])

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

    {{-- Textarea --}}
    <div class="col-9">
        <textarea 
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            class="form-control {{ $summernote ? 'summernote' : '' }} @error($name) is-invalid @enderror"
            {{ $required ? 'required' : '' }}
            {{ $attributes }}
        >{!! old($name, $value) !!}</textarea>

        {{-- Error --}}
        @error($name)
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

</div>