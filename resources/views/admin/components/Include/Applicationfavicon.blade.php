@extends('layouts.app')

@section('logo')
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('/common/img/favicon.png') }}" alt="Favicon">
        </a>
    </div>
@endsection