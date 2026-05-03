@extends('layouts.app')

@section('title', 'Categories')
@section('btnLink', route('categories.create'))
@section('btnTitle', 'Create New')

@section('content')
    <div class="mb-3">
        <div class="container-fluid">
            <x-page-title title="Categories" :btnLink="route('categories.create')" btnTitle="Create Category" />
        </div>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <x-data-table :headers="['#', 'Category Name', 'Parent Category', 'Status', 'Action']">

                        @foreach ($categories as $key => $category)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-white p-1">
                                            <img src="{{ asset('storage/'.$category->image) }}" 
                                                alt="{{ $category->name }}" 
                                                width="35" height="35"
                                                style="object-fit: cover; border-radius: 5px;">
                                        </div>

                                        <span class="pl-1">
                                            <span>{{ $category->name }} </span>
                                            <span class="badge badge-success">
                                                {{ $category->products->where('status', 1)->count() }}
                                            </span>
                                            <span class="badge badge-danger">
                                                {{ $category->products->where('status', 0)->count() }}
                                            </span>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    @foreach ($category->parents as $parent)
                                    <div class="badge badge-success">{{ $parent->name ?? 'N/A' }}</div>
                                    @endforeach
                                </td>

                                <td>
                                    @if ($category->status)
                                        <span class="badge bg-inverse-success">Active</span>
                                    @else
                                        <span class="badge bg-inverse-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-link"></i>
                                    </a>
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline-block;">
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
