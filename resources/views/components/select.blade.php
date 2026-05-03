@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'required' => false
])

@php
    $selectedValue = old($name, $value);
@endphp

<div class="form-group row mb-3">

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

    <div class="col-9">
        <select 
            name="{{ $name }}"
            {{ $attributes->merge([
                'class' => 'select ' . ($errors->has($name) ? 'is-invalid' : ''),
                'id' => $attributes->get('id') ?? $name
            ]) }}
            {{ $required ? 'required' : '' }}>

            <option value="">Select {{ $label }}</option>

            @foreach($options as $key => $option)
                <option value="{{ $key }}"
                    {{ (string)$selectedValue === (string)$key ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    </div>

</div>