@props(['category' => null])

@php
    $isEdit = isset($category);
@endphp

<div class="card">
    <div class="card-body">
        <form id="submitForm"
              action="{{ $isEdit ? route('categories.update', $category->id) : route('categories.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- Laravel method spoof --}}
            @if($isEdit)
                @method('PUT')
            @endif

            {{-- Name --}}
            <div class="form-group">
                <x-input 
                    name="name"
                    label="Name"
                    placeholder="Enter category name"
                    :required="true"
                    :value="$category->name ?? ''"
                />
            </div>

            {{-- Description --}}
            <div class="form-group">
                <x-textarea 
                    name="description"
                    label="Description"
                    placeholder="Enter category description"
                    :rows="3"
                    :value="$category->description ?? ''"
                />
            </div>

            {{-- Status --}}
            <div class="form-group">
                <x-select
                    name="status"
                    label="Status"
                    :options="['1' => 'Active', '0' => 'Inactive']"
                    :required="true"
                    :value="$category->status ?? '1'"
                />
            </div>

            {{-- Image --}}
            <div class="form-group">
                <x-image-upload 
                    name="image"
                    label="Image"
                    :preview="$category->image ?? null"
                />
            </div>

            {{-- Meta Title --}}
            <div class="form-group">
                <x-input 
                    name="meta_title"
                    label="Meta Title"
                    placeholder="Enter category meta title"
                    :value="$category->meta_title ?? ''"
                />
            </div>

            {{-- Meta Keywords --}}
            <div class="form-group">
                <x-textarea 
                    name="meta_keywords"
                    label="Meta Keywords"
                    placeholder="Enter category meta keywords"
                    :rows="2"
                    :value="$category->meta_keywords ?? ''"
                />
            </div>

            <div class="submit-section">
                <x-primary-button type="submit" :block="true">
                    {{ $isEdit ? 'Update Category' : 'Create Category' }}
                </x-primary-button>
            </div>

        </form>
    </div>
</div>

@section('scripts')
<script>
$(document).on('submit', '#submitForm', function(e){
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    // Dynamic URL
    let url = "{{ $isEdit ? route('categories.update', $category->id) : route('categories.store') }}";

    // Method spoof for update
    @if($isEdit)
        formData.append('_method', 'PUT');
    @endif

    $.ajax({
        url: url,
        type: 'POST', // always POST (Laravel handles PUT)
        data: formData,
        processData: false,
        contentType: false,

        beforeSend: function(){
            toastr.info('Please wait...');
            $('button[type="submit"]').prop('disabled', true);
        },

        success: function(res){
            toastr.success(res.message);

            setTimeout(() => {
                window.location.href = "{{ route('categories.index') }}";
            }, 1000);
        },

        error: function(xhr){
            $('button[type="submit"]').prop('disabled', false);

            if(xhr.status === 422){
                let errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value){
                    toastr.error(value[0]);
                });
            } else {
                toastr.error('Something went wrong');
            }
        }
    });

    return false;
});
</script>
@endsection