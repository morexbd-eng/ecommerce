@extends('layouts.app')

@section('title', 'Sub Categories')
@section('btnLink', route('subcategories.create'))
@section('btnTitle', 'Create New')

@section('content')
    <div class="mb-3">
        <div class="container-fluid">
            <x-page-title title="Sub Categories" :btnLink="route('subcategories.create')" btnTitle="Create Sub Category" />
        </div>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <x-data-table :headers="['#', 'Name', 'Category', 'Status', 'Action']">

                        @foreach ($subcategories as $key => $subcategory)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-white p-1">
                                            <img src="{{ asset('storage/'.$subcategory->image) }}" 
                                                alt="{{ $subcategory->name }}" 
                                                width="35" height="35"
                                                style="object-fit: cover; border-radius: 5px;">
                                        </div>

                                        <span class="pl-1">{{ $subcategory->name }}</span>
                                    </div>
                                </td>

                                <td>
                                    {{ $subcategory->category->name ?? 'N/A' }}
                                </td>

                                <td>
                                    @if ($subcategory->status)
                                        <span class="badge bg-inverse-success">Active</span>
                                    @else
                                        <span class="badge bg-inverse-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('subcategories.show', $subcategory->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-link"></i>
                                    </a>
                                    <a href="{{ route('subcategories.edit', $subcategory->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('subcategories.show', $subcategory->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <form action="{{ route('subcategories.destroy', $subcategory->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </x-data-table>
                </div>
            </div>
        </div>
        <!-- /Page Content -->
    </div>
@endsection
