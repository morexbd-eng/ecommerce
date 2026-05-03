@extends('layouts.app')

@section('title', 'Create Sub Category')
@section('btnLink', route('subcategories.index'))
@section('btnTitle', 'Return to Sub Categories')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Create Sub Category"
        :btnLink="route('subcategories.index')"
        btnTitle="Return to Sub Categories"
    />

    <x-subcategory-form :categories="$categories" />

</div>
@endsection

