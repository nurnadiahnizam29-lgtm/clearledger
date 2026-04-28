@extends('layout')

@section('title', 'Dashboard')

@section('content')

<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start;">
    <div>
        <h1>Financial Overview</h1>
        <p>System-wide consolidated data for {{ date('Y') }} Operations.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('reports.pl') }}" class="btn btn-outline">↓ Export Reports</a>
        @if(in_array(auth()->user()->role, ['admin', 'hod']))
        <a href="{{ route('journal.create') }}" class="btn btn-primary">+ Quick Action</a>
        @endif
    </div>
</div>

{{-- KPI Cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Cash on Hand</div>
        <div class="stat-value">RM {{ number_format($pl['total_revenue'] - $pl['total_expenses'], 2) }}</div>
        <div class="stat-sub">Net balance</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value text-green">RM {{ number_format($pl['total_revenue'], 2) }}</div>
        <div class="stat-sub">Current year</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Expenses</div>
        <div class="stat-value text-red">RM {{ number_format($pl['total_expenses'], 2) }}</div>
        <div class="stat-sub">Current year</div>
    </div>
    <div class="stat-card highlight">
        <div class="stat-label">Net Profit</div>
        <div class="stat-value">RM {{ number_format($pl['net_profit'], 2) }}</div>
        <div class="stat-sub">{{ $pl['net_profit'] >= 0 ? '↑ Profit' : '↓ Loss' }}</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 350px; gap:20px;">

    {{-- Recent Transactions --}}
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h2 style="margin:0;">Recent Transactions</h2>
            <a href="{{ route('journal.index') }}" class="btn btn-outline" style="font-size:12px; padding:6px 12px;">
                View All Transactions
            </a>
        </div>

        @if($pendingCount > 0 && auth()->user()->role === 'admin')
        <div class="alert alert-danger" style="margin-bottom:16px;">
            ⚠ {{ $pendingCount }} transaction(s) awaiting approval.
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Reference ID</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentEntries as $entry)
                <tr style="cursor:pointer;" onclick="window.location='{{ route('journal.show', $entry) }}'">
                    <td class="text-blue">{{ $entry->reference_number }}</td>
                    <td>{{ $entry->description }}</td>
                    <td style="color:#888; font-size:13px;">{{ $entry->transaction_date->format('M d, Y') }}</td>
                    <td>{{ ucfirst($entry->source_type) }}</td>
                    <td>
                        <span class="badge badge-{{ $entry->status === 'posted' ? 'posted' : ($entry->status === 'pending_approval' ? 'pending' : ($entry->status === 'rejected' ? 'rejected' : 'draft')) }}">
                            {{ ucfirst(str_replace('_', ' ', $entry->status)) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#888; padding:30px;">
                        No transactions yet.
                        
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Right Panel --}}
    <div>
        {{-- Pending Approvals — Admin only --}}
        @if($pendingCount > 0 && auth()->user()->role === 'admin')
        <div class="card" style="border-left: 4px solid #e74c3c;">
            <h2>⚠ Pending Approvals</h2>
            <div style="font-size:28px; font-weight:700; color:#e74c3c;">{{ $pendingCount }}</div>
            <div style="font-size:13px; color:#888; margin:4px 0 16px;">Require your action</div>
            <a href="{{ route('journal.index') }}" class="btn btn-danger" style="width:100%; justify-content:center;">
                Review Now
            </a>
        </div>
        @endif

        {{-- Financial Health --}}
        <div class="card">
            <h2>Financial Health</h2>
            @php
                $margin = $pl['total_revenue'] > 0
                    ? round(($pl['net_profit'] / $pl['total_revenue']) * 100, 1)
                    : 0;
            @endphp
            <div style="text-align:center; padding:20px 0;">
                <div style="font-size:36px; font-weight:800; color:{{ $margin >= 0 ? '#2e7d32' : '#c62828' }};">
                    {{ $margin }}%
                </div>
                <div style="font-size:13px; color:#888; margin-top:4px;">Net Profit Margin</div>
                <div style="margin-top:12px; font-size:13px;
                    color:{{ $margin >= 0 ? '#2e7d32' : '#c62828' }}; font-weight:600;">
                    {{ $margin >= 0 ? '● Healthy' : '● Needs Attention' }}
                </div>
            </div>
        </div>
    </div>

</div>

@endsection