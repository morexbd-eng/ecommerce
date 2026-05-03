@extends('layouts.app')

@section('title', 'Products')
@section('btnLink', route('products.create'))
@section('btnTitle', 'Create New')

@section('content')
    <div class="mb-3">
        <div class="container-fluid">
            <x-page-title title="Products" :btnLink="route('products.create')" btnTitle="Create Product" />
        </div>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <x-data-table :headers="['#', 'Name', 'Category', 'Status', 'Action']">

                        @foreach ($products as $key => $product)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-white p-1">
                                            @php
                                                $isUrl = Str::startsWith($product->image, ['http://', 'https://']);
                                            @endphp
                                            
                                            <img 
                                                src="{{ $isUrl ? $product->image : asset('storage/'.$product->image) }}" 
                                                alt="{{ $product->name }}" 
                                                width="35" height="35"
                                                style="object-fit: cover; border-radius: 5px;"
                                            >
                                        </div>

                                        <span class="pl-1">{{ $product->name }}</span>
                                    </div>
                                </td>

                                <td>
                                    {{ $product->category->name ?? 'N/A' }}
                                </td>

                                <td>
                                    @if ($product->status)
                                        <span class="badge bg-inverse-success">Active</span>
                                    @else
                                        <span class="badge bg-inverse-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-link"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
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
