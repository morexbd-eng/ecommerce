@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <p class="account-subtitle">Create your account</p>
    <form id="registerForm">
        @csrf
        <div class="form-group">
            <input class="form-control form-control-sm" placeholder="Name" type="text" name="name">
        </div>

        <div class="form-group">
            <input class="form-control form-control-sm" placeholder="Email" type="email" name="email">
        </div>

        <div class="form-group">
            <input class="form-control form-control-sm" placeholder="Phone" type="text" name="phone">
        </div>

        <div class="form-group">
            <input class="form-control form-control-sm" placeholder="Password" type="password" name="password">
        </div>

        <div class="form-group">
            <input class="form-control form-control-sm" placeholder="Confirm Password" type="password" name="password_confirmation">
        </div>

        <div class="form-group text-center">
            <x-primary-button type="submit" :block="true">
                Register
            </x-primary-button>
        </div>

        <div class="account-footer">
            <p>Already have an account?
                <a href="{{ url('/admin/login') }}">Login</a>
            </p>
        </div>
    </form>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Register AJAX
            $('#registerForm').submit(function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    url: '/admin/register',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        toastr.info('Processing...', {
                            timeOut: 1000
                        });
                    },
                    success: function(res) {
                        toastr.success(res.message);
                        window.location.href = '/admin/login';
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error(xhr.responseJSON.message || 'An error occurred');
                        }
                    }
                });
            });
        });
    </script>
@endsection
