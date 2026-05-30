@extends('admin.layout.master')

@section('content')
     <!--**********************************
	Content body start
***********************************-->
<div class="content-body">
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="profile card card-body px-3 pt-3 pb-0">
                    <div class="profile-head">
                        <div class="profile-info">
                            <div class="profile-photo">
                                <img src="{{ $user->image == '' ? asset('images').'/'.'download.png' : $user->image}}" class="img-fluid rounded-circle" alt="/">
                            </div>
                            <div class="profile-details">
                                <div class="profile-name px-3 pt-2">
                                    <h4 class="text-primary mb-0">{{ $user->name }}</h4>
                                    <p>
                                        @if( $user->role === 1 ) 
                                            Admin
                                        @endif
                                    </p>
                                </div>
                                <div class="profile-email px-2 pt-2">
                                    <h4 class="text-muted mb-0">{{ $user->email }}</h4>
                                    <p>Email</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <h4>Profile Information</h4>
                    <p>Update your account's profile information and email address.</p>
                    <div class="max-w-xl">
                        <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')
                            <div class="fs-12 d-block mb-3">
                                <h6>Name:</h6>
                                <x-text-input style="width:600px" id="name" name="name" type="text" class="form-control" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>
                    
                            <div class="fs-12 d-block mb-3"> 
                                <h6>Email:</h6>
                                <x-text-input style="width:600px" id="email" name="email" type="email" class="form-control" :value="old('email', $user->email)" required autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>
                    
                            <div class="flex items-center gap-4">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <h4>Update Password</h4>
                    <p>Ensure your account is using a long, random password to stay secure.</p>
                    <div class="max-w-xl">
                        <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('put')
                            @if(session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            <div class="fs-12 d-block mb-3">
                                <h6>Current Password:</h6>
                                <x-text-input style="width:600px" class="form-control" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                            </div>
                    
                            <div class="fs-12 d-block mb-3">
                                <h6>New Password:</h6>
                                <x-text-input style="width:600px" class="form-control" id="update_password_password" name="password" type="password" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                            </div>
                    
                            <div class="fs-12 d-block mb-3" >
                                <h6>Confirm Password:</h6>
                                <x-text-input style="width:600px" class="form-control" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                            </div>
                    
                            <div class="flex items-center gap-4">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <p class="mb-3">Delete Account</p>
                        <span class="fs-12 d-block mb-3">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</span>
                        <a href="javascript:void(0)" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addOrderModalside">Delete Account</a>
                    </div>
                </div>
                <div class="modal fade" id="addOrderModalside">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Delete Account</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                </button>
                            </div>
                            <div class="modal-body">
                               <form method="post" action="{{ route('profile.destroy') }}">
                                    @csrf
                                    @method('delete')
                                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Are you sure you want to delete your account?
                                    </h2>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                                    </p>
                                    <div class="mt-6">
                                        <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                                        
                                        <div class='fs-12 d-block mb-3'>
                                            <x-text-input
                                                id="password"
                                                name="password"
                                                type="password"
                                                class="form-control"
                                                placeholder="{{ __('Password') }}"
                                            />
                                        </div>
                        
                                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                                    </div>
                                    <div class="mt-6 flex justify-end">
                                        <x-secondary-button x-on:click="$dispatch('close')">
                                            {{ __('Cancel') }}
                                        </x-secondary-button>
                        
                                        <x-danger-button class="ms-3">
                                            Delete Account
                                        </x-danger-button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!--**********************************
	Content body end
***********************************-->
@endsection