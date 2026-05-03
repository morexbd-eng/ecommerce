@props(['subcategory' => null, 'categories' => null])

@php
    $isEdit = isset($subcategory);
@endphp

<div class="card">
    <div class="card-body">
        <form id="submitForm"
            action="{{ $isEdit ? route('subcategories.update', $subcategory->id) : route('subcategories.store') }}"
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
                    placeholder="Enter subcategory name"
                    :required="true"
                    :value="$subcategory->name ?? ''"
                />
            </div>

            {{-- Category --}}
            <div class="form-group">
                <x-select
                    name="category_id"
                    label="Category"
                    :options="$categories->pluck('name', 'id')"
                    :required="true"
                    :value="$subcategory->category_id ?? ''"
                />
            </div>

            {{-- Description --}}
            <div class="form-group">
                <x-textarea 
                    name="description"
                    label="Description"
                    placeholder="Enter subcategory description"
                    :rows="3"
                    :value="$subcategory->description ?? ''"
                />
            </div>

            {{-- Status --}}
            <div class="form-group">
                <x-select
                    name="status"
                    label="Status"
                    :options="['1' => 'Active', '0' => 'Inactive']"
                    :required="true"
                    :value="$subcategory->status ?? '1'"
                />
            </div>

            {{-- Image --}}
            <div class="form-group">
                <x-image-upload 
                    name="image"
                    label="Image"
                    :preview="$subcategory->image ?? null"
                />
            </div>

            {{-- Meta Title --}}
            <div class="form-group">
                <x-input 
                    name="meta_title"
                    label="Meta Title"
                    placeholder="Enter subcategory meta title"
                    :value="$subcategory->meta_title ?? ''"
                />
            </div>

            {{-- Meta Keywords --}}
            <div class="form-group">
                <x-textarea 
                    name="meta_keywords"
                    label="Meta Keywords"
                    placeholder="Enter subcategory meta keywords"
                    :rows="2"
                    :value="$subcategory->meta_keywords ?? ''"
                />
            </div>

            <div class="submit-section">
                <x-primary-button type="submit" :block="true">
                    {{ $isEdit ? 'Update Sub Category' : 'Create Sub Category' }}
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
    let url = "{{ $isEdit ? route('subcategories.update', $subcategory->id) : route('subcategories.store') }}";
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
                window.location.href = "{{ route('subcategories.index') }}";
            }, 1500);
        },

        error: function(xhr){
            $('button[type="submit"]').prop('disabled', false);
            if(xhr.status === 422){
                let errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value){
                    toastr.error(value[0]);
                });
            } else {
                toastr.error(xhr.responseJSON.message || 'An error occurred');
            }
        }
    });

    return false;
});
</script>
@endsection