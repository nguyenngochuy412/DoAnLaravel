@extends('login.layout.master')

@section('content')
<form method="POST" action="{{ route('register')}}">
    @csrf
    <div class="authincation">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <img src="{{ asset('admin/images/logo-full-dark.png') }}" alt="/">
                                    </div>
                                    <h4 class="text-center mb-4">Sign up your account</h4>
                                    {{ $errors ?? dd($errors->all()) }}
                                    <form action="https://sego.w3itexpert.com/">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Username</label>
                                            <input type="text" class="form-control" placeholder="username" name="name">
                                            @error('name')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" placeholder="hello@example.com" name="email">
                                            @error('email')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Password</label>
                                            <div class="position-relative">
                                                <input type="password" id="dz-password" class="form-control" name="password">
                                                <span class="show-pass eye">
                                                    <i class="fa fa-eye-slash"></i>
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                            @error('password')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Date of birth</label>
                                            <input type="date" class="form-control" name="dob">
                                            @error('dob')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p class="">Already have an account? <a class="text-primary" href="{{ route('sign_in')}}">Sign in</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection