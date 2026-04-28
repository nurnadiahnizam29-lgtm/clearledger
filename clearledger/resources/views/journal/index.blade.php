@extends('layout')

@section('title', 'Transactions')

@section('content')

<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start;">
    <div>
        <h1>Transactions</h1>
        <p>All financial transactions for your organization.</p>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'hod']))
    <a href="{{ route('journal.create') }}" class="btn btn-primary">+ New Transaction</a>
    @endif
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Date</th>
                <th>Description</th>
                <th>Type</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($entries as $entry)
            <tr>
                <td class="text-blue">{{ $entry->reference_number }}</td>
                <td style="color:#888; font-size:13px;">{{ $entry->transaction_date->format('d M Y') }}</td>
                <td>{{ $entry->description }}</td>
                <td>{{ ucfirst($entry->source_type) }}</td>
                <td>
                    <span class="badge badge-{{ $entry->status === 'posted' ? 'posted' : ($entry->status === 'pending_approval' ? 'pending' : ($entry->status === 'rejected' ? 'rejected' : 'draft')) }}">
                        {{ ucfirst(str_replace('_', ' ', $entry->status)) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('journal.show', $entry) }}" class="btn btn-outline"
                        style="padding:6px 12px; font-size:12px;">
                        View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#888; padding:30px;">
                    No transactions yet.
                    @if(in_array(auth()->user()->role, ['admin', 'hod']))
                    <a href="{{ route('journal.create') }}" class="text-blue">Create one</a>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:16px;">
        {{ $entries->links() }}
    </div>
</div>

@endsection