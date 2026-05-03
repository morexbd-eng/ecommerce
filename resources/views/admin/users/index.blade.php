@extends('layouts.app')

@section('title', 'Users')
@section('btnLink', route('users.create'))
@section('btnTitle', 'Create New')

@section('content')
    <div class="mb-3">
        <div class="container-fluid">
            <x-page-title title="Users" :btnLink="route('users.create')" btnTitle="Create User" />
        </div>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <x-data-table :headers="['#', 'Name', 'Email', 'Phone', 'Status', 'Action']">

                        @foreach ($users as $key => $user)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-white p-1">
                                            <img src="{{ $user->detail->image 
                                                        ? asset($user->detail->image) 
                                                        : Avatar::create($user->name)->toBase64() }}" 
                                                alt="{{ $user->name }}" 
                                                width="35" 
                                                height="35"
                                                style="object-fit: cover; border-radius: 5px;">
                                        </div>

                                        <span class="pl-1">{{ $user->name }}</span>
                                    </div>
                                </td>

                                <td>{{ $user->email }}</td>
                                <td>{{ $user->detail->phone }}</td>

                                <td>
                                    @if ($user->status)
                                        <span class="badge bg-inverse-success">Active</span>
                                    @else
                                        <span class="badge bg-inverse-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-link"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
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
