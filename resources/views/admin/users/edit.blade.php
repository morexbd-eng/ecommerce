@extends('layouts.app')

@section('title', 'Edit User')
@section('btnLink', route('users.index'))
@section('btnTitle', 'Return to Users')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Edit User"
        :btnLink="route('users.index')"
        btnTitle="Return to Users"
    />

    <x-user-form :user="$user" />
</div>
@endsection