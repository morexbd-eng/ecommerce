@extends('layouts.app')

@section('title', 'Login')

@section('content')
<p class="account-subtitle">Access to your dashboard</p>
<form id="submitData">
    @csrf

    <div class="form-group">
        <input class="form-control" type="email" name="email" placeholder="Email">
    </div>

    <div class="form-group">
        <input class="form-control" type="password" name="password" placeholder="Password">
    </div>

    <div class="form-group text-center">
        <x-primary-button type="submit" :block="true">
            Login
        </x-primary-button>
    </div>

    <div class="account-footer">
        <p>Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>
    </div>
</form>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    $('#submitData').submit(function(e){
        e.preventDefault();
        let formData = $(this).serialize();
        $.ajax({
            url: '/admin/login',
            type: 'POST',
            data: formData,
            beforeSend: function(){
                toastr.info('Please wait...');
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    window.location.href = '/admin/dashboard';
                } else {
                    toastr.error('Invalid Credentials');
                }
            },

            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value){
                        toastr.error(value[0]);
                    });
                } else if(xhr.status === 401){
                    toastr.error('Invalid Email or Password');
                } else {
                    toastr.error('Something went wrong');
                }
            }
        });
    });

});
</script>
@endsection