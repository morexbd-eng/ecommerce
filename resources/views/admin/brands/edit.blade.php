@extends('layouts.app')

@section('title', 'Edit Brand')
@section('btnLink', route('brands.index'))
@section('btnTitle', 'Return to Brands')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Edit Brand"
        :btnLink="route('brands.index')"
        btnTitle="Return to Brands"
    />

    <x-brand-form :brand="$brand" />

</div>
@endsection