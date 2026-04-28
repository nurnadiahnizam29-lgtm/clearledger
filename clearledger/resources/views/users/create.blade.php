@extends('layout')

@section('title', 'Add New User')

@section('content')

<div class="page-header">
    <h1>Add New User</h1>
    <p>Create a new HOD or Committee account.</p>
</div>

<div class="card" style="max-width:560px;">

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:11px; font-weight:700;
                letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                Full Name
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="e.g. Ahmad bin Ali"
                style="width:100%; padding:10px 12px; border:1px solid #dde2e8;
                       border-radius:6px; font-size:14px; outline:none;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:11px; font-weight:700;
                letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                Email Address
            </label>
            <input type="email" name="email" value="{{ old('email') }}"
                placeholder="name@organization.com"
                style="width:100%; padding:10px 12px; border:1px solid #dde2e8;
                       border-radius:6px; font-size:14px; outline:none;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:11px; font-weight:700;
                letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                Role
            </label>
            <select name="role"
                style="width:100%; padding:10px 12px; border:1px solid #dde2e8;
                       border-radius:6px; font-size:14px; outline:none; background:white;">
                <option value="">-- Select Role --</option>
                <option value="hod" {{ old('role') === 'hod' ? 'selected' : '' }}>
                    HOD — Can create and submit transactions
                </option>
                <option value="committee" {{ old('role') === 'committee' ? 'selected' : '' }}>
                    Committee — Read only access
                </option>
            </select>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:11px; font-weight:700;
                letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                Password
            </label>
            <input type="password" name="password"
                placeholder="Minimum 8 characters"
                style="width:100%; padding:10px 12px; border:1px solid #dde2e8;
                       border-radius:6px; font-size:14px; outline:none;">
        </div>

        <div style="margin-bottom:28px;">
            <label style="display:block; font-size:11px; font-weight:700;
                letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                Confirm Password
            </label>
            <input type="password" name="password_confirmation"
                placeholder="Repeat password"
                style="width:100%; padding:10px 12px; border:1px solid #dde2e8;
                       border-radius:6px; font-size:14px; outline:none;">
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Create User</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline">Cancel</a>
        </div>

    </form>
</div>

@endsection