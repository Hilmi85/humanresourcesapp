@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>My profile</h3>
                    <p class="text-subtitle text-muted">Manage your personal details and account security.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">My profile</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success" role="status">Your profile has been updated.</div>
    @endif

    <div class="row g-3">
        <section class="col-12 col-xl-6" aria-labelledby="profile-information-heading">
            <div class="card h-100">
                <div class="card-header"><h4 class="card-title" id="profile-information-heading">Personal information</h4></div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Update the name and email address associated with your account.</p>
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="profile-name" class="form-label">Full name</label>
                            <input id="profile-name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" autocomplete="name" required autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="profile-email" class="form-label">Email address</label>
                            <input id="profile-email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i>Save changes</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="col-12 col-xl-6" aria-labelledby="password-heading">
            <div class="card h-100">
                <div class="card-header"><h4 class="card-title" id="password-heading">Password & security</h4></div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Choose a strong password that you do not use elsewhere.</p>
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success" role="status">Your password has been updated.</div>
                    @endif
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current-password" class="form-label">Current password</label>
                            <input id="current-password" name="current_password" type="password" class="form-control @if ($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password" required>
                            @if ($errors->updatePassword->has('current_password'))<div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>@endif
                        </div>

                        <div class="mb-3">
                            <label for="new-password" class="form-label">New password</label>
                            <input id="new-password" name="password" type="password" class="form-control @if ($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password" required>
                            @if ($errors->updatePassword->has('password'))<div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>@endif
                        </div>

                        <div class="mb-4">
                            <label for="confirm-password" class="form-label">Confirm new password</label>
                            <input id="confirm-password" name="password_confirmation" type="password" class="form-control @if ($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-shield-check" aria-hidden="true"></i>Update password</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="col-12" aria-labelledby="delete-account-heading">
            <div class="card profile-danger-card">
                <div class="card-header"><h4 class="card-title" id="delete-account-heading">Delete account</h4></div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Deleting your account is permanent. Confirm with your current password to continue.</p>
                    <form method="POST" action="{{ route('profile.destroy') }}" class="profile-delete-form" onsubmit="return confirm('Delete your account permanently? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-6">
                                <label for="delete-password" class="form-label">Current password</label>
                                <input id="delete-password" name="password" type="password" class="form-control @if ($errors->userDeletion->has('password')) is-invalid @endif" autocomplete="current-password" required>
                                @if ($errors->userDeletion->has('password'))<div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>@endif
                            </div>
                            <div class="col-12 col-md-auto">
                                <button type="submit" class="btn btn-danger"><i class="bi bi-trash3" aria-hidden="true"></i>Delete account</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
