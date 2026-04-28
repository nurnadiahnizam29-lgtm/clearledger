@extends('layout')

@section('title', 'Budget Performance')

@section('content')

<style>
.stat-card {
    background:#fff;
    padding:18px;
    border-radius:14px;
    box-shadow:0 3px 12px rgba(0,0,0,0.04);
}

.stat-card.danger {
    background:#fff5f5;
    border:1px solid #f8d7da;
}

.stat-label {
    font-size:12px;
    color:#888;
    margin-bottom:5px;
}

.stat-value {
    font-size:20px;
    font-weight:700;
}

.stat-sub {
    font-size:12px;
    color:#777;
}

.progress-bar {
    background:#f1f5f9;
    border-radius:6px;
    height:8px;
    overflow:hidden;
}

.progress-fill {
    height:8px;
    border-radius:6px;
}
</style>

<div class="page-header" style="margin-bottom:20px;">
    <h1 style="margin:0;">{{ $budget->name }}</h1>
    <p style="color:#777;">
        {{ $budget->start_date->format('d M Y') }} — {{ $budget->end_date->format('d M Y') }}
    </p>
</div>

{{-- SUMMARY --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:20px;">

    <div class="stat-card">
        <div class="stat-label">Total Allocated</div>
        <div class="stat-value">RM {{ number_format($totalBudget, 2) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Actual Spending</div>
        <div class="stat-value">RM {{ number_format($totalActual, 2) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Remaining</div>
        <div class="stat-value {{ $totalVariance >= 0 ? 'text-green' : 'text-red' }}">
            RM {{ number_format(abs($totalVariance), 2) }}
        </div>
        <div class="stat-sub">
            {{ $totalVariance >= 0 ? 'Under budget' : 'Over budget' }}
        </div>
    </div>

    <div class="stat-card {{ $overBudget > 0 ? 'danger' : '' }}">
        <div class="stat-label">Over Budget Items</div>
        <div class="stat-value" style="color:{{ $overBudget > 0 ? '#e74c3c' : '#2e7d32' }}">
            {{ $overBudget }}
        </div>
        <div class="stat-sub">
            {{ $overBudget > 0 ? 'Requires attention' : 'All within limits' }}
        </div>
    </div>

</div>

{{-- TABLE --}}
<div class="card">
    <h2 style="margin-bottom:15px;">Budget Performance</h2>

    <table>
        <thead>
            <tr>
                <th>Account</th>
                <th>Department</th>
                <th class="text-right">Budget (RM)</th>
                <th class="text-right">Actual (RM)</th>
                <th class="text-right">Variance (RM)</th>
                <th>Usage</th>
            </tr>
        </thead>

        <tbody>
            @foreach($budget->lines as $line)
            @php
                $actual   = $actuals[$line->id] ?? 0;
                $variance = $line->amount - $actual;
                $usage    = $line->amount > 0 ? round(($actual / $line->amount) * 100, 1) : 0;
                $isOver   = $actual > $line->amount;
            @endphp

            <tr style="{{ $isOver ? 'background:#fff5f5;' : '' }}">

                <td>
                    {{ $line->account->code }} - {{ $line->account->name }}
                </td>

                <td>
                    {{ $line->department->name ?? '—' }}
                </td>

                <td class="text-right">
                    {{ number_format($line->amount, 2) }}
                </td>

                <td class="text-right {{ $isOver ? 'text-red' : '' }}">
                    {{ number_format($actual, 2) }}
                </td>

                <td class="text-right {{ $variance >= 0 ? 'text-green' : 'text-red' }}">
                    {{ $variance >= 0 ? '+' : '' }}{{ number_format($variance, 2) }}
                </td>

                <td>
                    <div style="display:flex; align-items:center; gap:8px;">

                        <div class="progress-bar" style="flex:1;">
                            <div class="progress-fill"
                                style="
                                width:{{ min($usage, 100) }}%;
                                background:{{ $usage > 100 ? '#e74c3c' : ($usage > 80 ? '#f59e0b' : '#2563eb') }};
                            ">
                            </div>
                        </div>

                        <span style="
                            font-size:12px;
                            font-weight:600;
                            color:{{ $usage > 100 ? '#e74c3c' : ($usage > 80 ? '#f59e0b' : '#333') }};
                        ">
                            {{ $usage }}%
                        </span>

                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="total-row">
                <td colspan="2"><strong>Total</strong></td>
                <td class="text-right">
                    RM {{ number_format($totalBudget, 2) }}
                </td>
                <td class="text-right">
                    RM {{ number_format($totalActual, 2) }}
                </td>
                <td class="text-right {{ $totalVariance >= 0 ? 'text-green' : 'text-red' }}">
                    {{ $totalVariance >= 0 ? '+' : '' }}RM {{ number_format($totalVariance, 2) }}
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>

<a href="{{ route('budgets.index') }}" class="btn btn-outline" style="margin-top:15px;">
    ← Back to Budgets
</a>

@endsection