@extends('layouts.app')

@section('title', 'Create Category')
@section('btnLink', route('categories.index'))
@section('btnTitle', 'Return to Categories')

@section('content')
<div class="container-fluid">

    <x-page-title 
        title="Create Category"
        :btnLink="route('categories.index')"
        btnTitle="Return to Categories"
    />

    <x-category-form />

</div>
@endsection

