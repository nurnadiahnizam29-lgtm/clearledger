@extends('layout')

@section('title', 'Approvals')

@section('content')

<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start;">
    <div>
        <h1>Pending Approvals</h1>
        <p>You have {{ $totalPending }} transaction(s) awaiting review.</p>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:20px;">
    <div class="stat-card {{ $totalPending > 0 ? 'danger' : '' }}">
        <div class="stat-label">Total Pending</div>
        <div class="stat-value" style="color:{{ $totalPending > 0 ? '#e74c3c' : '#2e7d32' }}">
            {{ $totalPending }}
        </div>
        <div class="stat-sub">Awaiting your action</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Amount</div>
        <div class="stat-value">
            RM {{ number_format($pending->sum(function($e) {
                return $e->items->sum('debit');
            }), 2) }}
        </div>
        <div class="stat-sub">Combined value</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Status</div>
        <div class="stat-value" style="font-size:16px; margin-top:4px;">
            {{ $totalPending > 0 ? '⚠ Requires Attention' : '✅ All Clear' }}
        </div>
        <div class="stat-sub">{{ now()->format('d M Y') }}</div>
    </div>
</div>

{{-- Pending Table --}}
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Description</th>
                <th>Submitted By</th>
                <th>Type</th>
                <th class="text-right">Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pending as $entry)
            <tr>
                <td style="color:#888; font-size:13px;">
                    {{ $entry->transaction_date->format('d M Y') }}
                </td>
                <td class="text-blue">{{ $entry->reference_number }}</td>
                <td>{{ $entry->description }}</td>
                <td>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <div style="width:28px; height:28px; border-radius:50%;
                            background:#0d5c9e; color:white; display:flex;
                            align-items:center; justify-content:center;
                            font-size:11px; font-weight:700; flex-shrink:0;">
                            {{ strtoupper(substr($entry->creator->name ?? 'U', 0, 2)) }}
                        </div>
                        {{ $entry->creator->name ?? 'Unknown' }}
                    </div>
                </td>
                <td>{{ ucfirst($entry->source_type) }}</td>
                <td class="text-right">
                    RM {{ number_format($entry->items->sum('debit'), 2) }}
                </td>
                <td>
                    <div style="display:flex; gap:8px; align-items:center;">

                        <a href="{{ route('journal.show', $entry) }}"
                            class="btn btn-outline" style="padding:6px 12px; font-size:12px;">
                            View
                        </a>

                        <form method="POST" action="{{ route('approvals.approve', $entry) }}">
                            @csrf
                            <button type="submit" class="btn btn-success"
                                style="padding:6px 12px; font-size:12px;">
                                ✓ Approve
                            </button>
                        </form>

                        <form method="POST" action="{{ route('approvals.reject', $entry) }}"
                            style="display:flex; gap:6px;"
                            onsubmit="return checkRemarks(this)">
                            @csrf
                            <input type="text" name="remarks"
                                placeholder="Reason..."
                                style="padding:6px 10px; border:1px solid #dde2e8;
                                       border-radius:6px; font-size:12px; width:130px;">
                            <button type="submit" class="btn btn-danger"
                                style="padding:6px 12px; font-size:12px;">
                                ✕ Reject
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:#888; padding:40px;">
                    ✅ No pending approvals. All transactions are up to date.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
function checkRemarks(form) {
    const remarks = form.querySelector('[name="remarks"]').value.trim();
    if (!remarks) {
        alert('Please enter a reason for rejection.');
        return false;
    }
    return true;
}
</script>

@endsection