@extends('layouts.app')

@section('title', 'Create New Brand')
@section('btnLink', route('brands.index'))
@section('btnTitle', 'Return to Brands')

@section('content')
<div class="container-fluid">
    <x-page-title 
        title="Create Brand"
        :create="route('brands.index')"
        btnTitle="Return to Brands"
    />


    <x-brand-form />
</div>
@endsection