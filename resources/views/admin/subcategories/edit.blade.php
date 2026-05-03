@extends('layouts.app')

@section('title', 'Edit Sub Category')
@section('btnLink', route('subcategories.index'))
@section('btnTitle', 'Return to Sub Categories')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Edit Sub Category"
        :btnLink="route('subcategories.index')"
        btnTitle="Return to Sub Categories"
    />

    <x-subcategory-form :subcategory="$subcategory" :categories="$categories" />

</div>
@endsection