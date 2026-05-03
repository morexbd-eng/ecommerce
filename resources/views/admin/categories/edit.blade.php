@extends('layouts.app')

@section('title', 'Edit Category')
@section('btnLink', route('categories.index'))
@section('btnTitle', 'Return to Categories')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Edit Category"
        :btnLink="route('categories.index')"
        btnTitle="Return to Categories"
    />

    <x-category-form :category="$category" />

</div>
@endsection