@extends('layout')

@section('title', 'User Management')

@section('content')

<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start;">
    <div>
        <h1>User Management</h1>
        <p>Manage HOD and Committee members for your organization.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add New User</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:32px; height:32px; border-radius:50%;
                            background:#0d5c9e; color:white; display:flex;
                            align-items:center; justify-content:center;
                            font-size:12px; font-weight:700;">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                            <span style="font-size:11px; color:#888;">(you)</span>
                        @endif
                    </div>
                </td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge"
                        style="background:{{ $user->role === 'admin' ? '#e8f5e9' : ($user->role === 'hod' ? '#e3f2fd' : '#f3e5f5') }};
                               color:{{ $user->role === 'admin' ? '#2e7d32' : ($user->role === 'hod' ? '#1565c0' : '#6a1b9a') }};">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td style="color:#888; font-size:13px;">
                    {{ $user->created_at->format('d M Y') }}
                </td>
                <td>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                        onsubmit="return confirm('Delete {{ $user->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            style="padding:6px 12px; font-size:12px;">
                            Delete
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#888; padding:30px;">
                    No users yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection