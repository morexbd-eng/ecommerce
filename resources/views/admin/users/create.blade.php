@extends('layouts.app')

@section('title', 'Register New User')
@section('btnLink', route('users.index'))
@section('btnTitle', 'Return to Users')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Register New User"
        :btnLink="route('users.index')"
        btnTitle="Return to Users"
    />

    <x-user-form />
</div>
@endsection

