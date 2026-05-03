@props([
    'categories' => [],
    'brands' => [],
    'product' => null,
    'isEdit' => false,
])

<div class="card">
    <div class="card-body">
        <form id="submitForm"
            action="{{ $isEdit ? route('products.update', $product->id) : route('products.store') }}"
            method="POST" enctype="multipart/form-data">

            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <x-input name="name" label="Name" :required="true" :value="$product->name ?? ''" />

            <x-select name="category_id" label="Category" :options="$categories"
                :value="$product->category_id ?? ''" id="category_id" />

            <x-select name="subcategory_id" label="Sub Category" :options="[]"
                :value="$product->subcategory_id ?? ''" id="subcategory_id" />

            <x-select name="brand_id" label="Brand" :options="$brands"
                :value="$product->brand_id ?? ''" />

            <x-input name="price" type="number" label="Price" :required="true"
                :value="$product->price ?? ''" />

            <x-input name="cost_price" type="number" label="Cost Price" :required="true"
                :value="$product->cost_price ?? ''" />

            <x-input name="stock" type="number" label="Stock" :required="true"
                :value="$product->stock ?? ''" />

            <x-image-upload name="image" label="Image" :preview="$product->image ?? null" />

            <x-textarea name="short_description" label="Short Description" :rows="2"
                :value="$product->short_description ?? ''" />

            <x-textarea name="description" label="Description" :summernote="true"
                :value="$product->description ?? ''" />

            <x-select name="status" label="Status"
                :options="['1' => 'Active', '0' => 'Inactive']"
                :value="$product->status ?? ''" />

            <x-select name="is_featured" label="Featured"
                :options="['1' => 'Yes', '0' => 'No']"
                :value="$product->is_featured ?? ''" />

            <x-input name="meta_title" label="Meta Title" :value="$product->meta_title ?? ''" />

            <x-textarea name="meta_description" label="Meta Description" :rows="3"
                :value="$product->meta_description ?? ''" />

            <x-textarea name="meta_keywords" label="Meta Keywords" :rows="2"
                :value="$product->meta_keywords ?? ''" />

            <button type="submit" class="btn btn-primary w-100 mt-3">
                {{ $isEdit ? 'Update Product' : 'Create Product' }}
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {

    // Load Subcategories
    function loadSubcategories(categoryId, selectedSubcategory = null) {
        if (!categoryId) {
            $('#subcategory_id').html('<option value="">Select Subcategory</option>');
            return;
        }
        $('#subcategory_id').html('<option>Loading...</option>');
        $.ajax({
            url: '/api/get-subcategories/' + categoryId,
            type: 'GET',
            success: function(data) {
                let options = '<option value="">Select Subcategory</option>';
                // SUPPORT BOTH FORMAT
                if (Array.isArray(data)) {
                    $.each(data, function(index, item) {
                        let selected = selectedSubcategory == item.id ? 'selected' : '';
                        options +=
                            `<option value="${item.id}" ${selected}>${item.name}</option>`;
                    });
                } else {
                    $.each(data, function(id, name) {
                        let selected = selectedSubcategory == id ? 'selected' : '';
                        options += `<option value="${id}" ${selected}>${name}</option>`;
                    });
                }
                $('#subcategory_id').html(options).trigger('change');
            }
        });
    }

    $('#category_id').change(function () {
        loadSubcategories($(this).val());
    });

    let initialCategory = $('#category_id').val();
    let selectedSubcategory = "{{ $product->subcategory_id ?? '' }}";

    if (initialCategory) {
        loadSubcategories(initialCategory, selectedSubcategory);
    }

    // FORM SUBMIT
    $('#submitForm').submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: this.action,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            beforeSend: function () {
                $('button').prop('disabled', true);
                $('.text-danger').remove();
                $('.is-invalid').removeClass('is-invalid');
            },

            success: function (res) {
                $('button').prop('disabled', false);
                window.location.href = "{{ route('products.index') }}";
                toastr.success(res.message);
            },

            error: function (xhr) {
                $('button').prop('disabled', false);
                console.log(xhr.responseText); // DEBUG
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.after('<span class="text-danger">' + value[0] + '</span>');
                    });
                } else {
                    toastr.error('Server Error');
                }
            }
        });
    });
});
</script>
@endpush