@extends('layouts.app')

@section('title', 'Create Product')
@section('btnLink', route('products.index'))
@section('btnTitle', 'Return to Products')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Create Product"
        :btnLink="route('products.index')"
        btnTitle="Return to Products"
    />

    <x-product-form :categories="$categories" :subcategories="$subcategories" :brands="$brands" />

</div>
@endsection

