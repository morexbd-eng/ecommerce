@extends('layouts.app')

@section('title', 'Edit Product')
@section('btnLink', route('products.index'))
@section('btnTitle', 'Return to Products')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Edit Product"
        :btnLink="route('products.index')"
        btnTitle="Return to Products"
    />

    <x-product-form :product="$product" :categories="$categories" :subcategories="$subcategories" :brands="$brands" />

</div>
@endsection