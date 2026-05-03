@props([
    'view' => null,
    'edit' => null,
    'deleteId' => null,
    'link' => null,
])

<td>
    {{-- Link Button --}}
    @if($link)
        <a href="{{ $link }}" class="btn btn-sm btn-primary">
            <i class="fa fa-link"></i>
        </a>
    @endif

    {{-- View Button --}}
    @if($view)
        <a href="{{ $view }}" class="btn btn-sm btn-info">
            <i class="fa fa-eye"></i>
        </a>
    @endif

    {{-- Edit Button --}}
    @if($edit)
        <a href="{{ $edit }}" class="btn btn-sm btn-success">
            <i class="fa fa-edit"></i>
        </a>
    @endif

    {{-- Delete Button --}}
    @if($deleteId)
        <button type="button" 
                class="btn btn-sm btn-danger deleteBtn"
                data-id="{{ $deleteId }}">
            <i class="fa fa-trash-o"></i>
        </button>
    @endif
</td>