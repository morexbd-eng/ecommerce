@extends('layouts.app')

@section('title', 'Brands')
@section('btnLink', route('brands.create'))
@section('btnTitle', 'Create New')

@section('content')
    <div class="mb-3">
        <div class="container-fluid">
            <x-page-title title="Edit Brand" :btnLink="route('brands.index')" btnTitle="Return to Brands" />
        </div>

        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <x-data-table :headers="['#', 'Brand Name', 'Status', 'Action']">
                        @foreach ($brands as $key => $brand)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}" class="rounded-circle me-2" width="40" height="40">
                                        <span>{{ $brand->name }}</span>
                                    </div>
                                </td>

                                <td>
                                    @if ($brand->status)
                                        <span class="badge bg-inverse-success">Active</span>
                                    @else
                                        <span class="badge bg-inverse-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('brands.show', $brand->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-link"></i>
                                    </a>
                                    <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('brands.show', $brand->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" 
                                        class="btn btn-sm btn-danger deleteBtn"
                                        data-id="{{ $brand->id }}"
                                        data-url="{{ route('brands.destroy', $brand->id) }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBtnModal"
                                        >
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </x-data-table>
                </div>
            </div>
        </div>
    </div>
    <x-delete-modal />
@endsection
@push('scripts')
<script>
$(document).ready(function(){
    // open modal + set data
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');
        let url = $(this).data('url');
        $('#delete_id').val(id);
        $('#delete_url').val(url);
    });
    // confirm delete
    $(document).on('click', '.confirmDelete', function () {
        let url = $('#delete_url').val();
        let id = $('#delete_id').val();
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            },
            success: function (response) {
                if(response.status === 'success'){
                    // Bootstrap 5 modal close
                    let modalEl = document.getElementById('deleteBtnModal');
                    let modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    // remove row
                    $('a[data-id="'+id+'"]').closest('tr').remove();
                    alert(response.message);
                }
            },
            error: function () {
                alert('Delete failed!');
            }
        });
    });
});
</script>
@endpush