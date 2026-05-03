@props(['brand' => null])

@php
    $isEdit = isset($brand);
@endphp

<div class="card">
    <div class="card-body">
        <form id="brandForm"
              action="{{ $isEdit ? route('brands.update', $brand->id) : route('brands.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            {{-- Name --}}
            <div class="form-group">
                <x-input 
                    name="name"
                    label="Name"
                    placeholder="Enter brand name"
                    :required="true"
                    :value="$brand->name ?? ''"
                />
            </div>

            {{-- Status --}}
            <div class="form-group">
                <x-select 
                    name="status"
                    label="Status"
                    :required="true"
                    :options="['1' => 'Active', '0' => 'Inactive']"
                    :value="$brand->status ?? ''"
                />
            </div>

            {{-- Image --}}
            <div class="form-group">
                <x-image-upload
                    name="image"
                    label="Brand Image"
                    :preview="$brand->image ?? null"
                />
            </div>

            <div class="submit-section">
                <x-primary-button type="submit">
                    {{ $isEdit ? 'Update Brand' : 'Create Brand' }}
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.getElementById('brandForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    $.ajax({
        url: form.action,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function(){
            $(form).find('button[type="submit"]').prop('disabled', true);
        },
        success: function(response) {
            $(form).find('button[type="submit"]').prop('disabled', false);
            if(response.status === 'success') {
                toastr.success(response.message ?? 'Success');
                setTimeout(function() {
                    window.location.href = "{{ route('brands.index') }}";
                }, 800);

            } else {
                toastr.error(response.message ?? 'Something went wrong');
            }
        },
        error: function(xhr) {
            $(form).find('button[type="submit"]').prop('disabled', false);
            if(xhr.status === 422){
                let errors = xhr.responseJSON.errors;
                $(form).find('.is-invalid').removeClass('is-invalid');
                $.each(errors, function(key, value){
                    let input = $(form).find(`[name="${key}"]`);
                    input.addClass('is-invalid');
                });
            } else {
                toastr.error('Something went wrong');
            }
        }
    });
});
</script>
@endpush