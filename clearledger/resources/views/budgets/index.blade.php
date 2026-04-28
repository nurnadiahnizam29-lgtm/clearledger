@extends('layout')

@section('title', 'Budgets')

@section('content')

<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start;">
    <div>
        <h1>Budget Management</h1>
        <p>Review and manage spending across departments.</p>
    </div>

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('budgets.create') }}" class="btn btn-primary">
        + Create Budget
    </a>
    @endif
</div>

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div style="background:#e8f5e9; color:#2e7d32; padding:12px 16px; border-radius:6px; margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Budget Name</th>
                <th>Year</th>
                <th>Period</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($budgets as $budget)
            <tr>
                <td style="font-weight:600;">
                    {{ $budget->name }}
                </td>

                <td>
                    {{ $budget->year }}
                </td>

                <td style="color:#888; font-size:13px;">
                    {{ $budget->start_date->format('d M Y') }} —
                    {{ $budget->end_date->format('d M Y') }}
                </td>

                <td>
                    <span class="badge"
                        style="background:{{ $budget->status === 'active' ? '#e8f5e9' : '#f0f0f0' }};
                               color:{{ $budget->status === 'active' ? '#2e7d32' : '#666' }};
                               padding:4px 10px; border-radius:12px; font-size:12px;">
                        {{ ucfirst($budget->status) }}
                    </span>
                </td>

                <td>
                    <div style="display:flex; gap:8px; align-items:center;">

                        {{-- VIEW --}}
                        <a href="{{ route('budgets.show', $budget) }}"
                            class="btn btn-outline"
                            style="padding:6px 12px; font-size:12px;">
                            View
                        </a>

                        {{-- EDIT --}}
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('budgets.edit', $budget->id) }}"
                            class="btn"
                            style="background:#ff9800; color:white; padding:6px 12px; font-size:12px;">
                            Edit
                        </a>
                        @endif

                        {{-- DELETE --}}
                        @if(auth()->user()->role === 'admin')
                        <form method="POST"
                              action="{{ route('budgets.destroy', $budget->id) }}"
                              onsubmit="return confirm('Delete this budget?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger"
                                style="padding:6px 12px; font-size:12px;">
                                Delete
                            </button>
                        </form>
                        @endif

                    </div>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#888; padding:30px;">
                    No budgets yet.

                    @if(auth()->user()->role === 'admin')
                    <br><br>
                    <a href="{{ route('budgets.create') }}" class="btn btn-primary">
                        Create Budget
                    </a>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection