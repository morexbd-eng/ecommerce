@props([
    'id' => 'deleteBtnModal',
    'title' => 'Delete',
    'message' => 'Are you sure you want to delete?',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header text-center">
                    <h3>{{ $title }}</h3>
                    <p>{{ $message }}</p>
                </div>

                <div class="modal-btn delete-action">
                    <div class="row">
                        <div class="col-6">
                            <button type="button" class="btn btn-danger w-100 confirmDelete">
                                Delete
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" data-bs-dismiss="modal" class="btn btn-secondary w-100">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Hidden --}}
                <input type="hidden" id="delete_id">
                <input type="hidden" id="delete_url">
            </div>
        </div>
    </div>
</div>