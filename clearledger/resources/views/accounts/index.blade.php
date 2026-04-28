@extends('layout')

@section('content')

<style>
.page-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.stats {
    display:grid;
    grid-template-columns: repeat(4,1fr);
    gap:16px;
    margin-bottom:20px;
}

.stat-card {
    background:#fff;
    padding:18px;
    border-radius:14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.04);
}

.stat-title {
    font-size:12px;
    color:#888;
}

.stat-value {
    font-size:22px;
    font-weight:700;
}

.table-card {
    background:#fff;
    border-radius:14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.04);
    padding:15px;
}

.badge {
    padding:4px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.asset { background:#e0f2fe; color:#0284c7; }
.liability { background:#ede9fe; color:#7c3aed; }
.revenue { background:#dcfce7; color:#16a34a; }
.expense { background:#fee2e2; color:#dc2626; }

.status-active {
    background:#dcfce7;
    color:#16a34a;
}

.status-inactive {
    background:#e5e7eb;
    color:#6b7280;
}
</style>

<div class="page-header">
    <div>
        <h1>Chart of Accounts</h1>
        <p style="color:#666;">Manage your organization's financial structure.</p>
    </div>

    <a href="#" class="btn btn-primary">+ Create New Account</a>
</div>

{{-- STATS --}}
<div class="stats">
    <div class="stat-card">
        <div class="stat-title">TOTAL ACCOUNTS</div>
        <div class="stat-value">{{ $accounts->count() }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-title">ASSET ACCOUNTS</div>
        <div class="stat-value">
            {{ $accounts->where('type','asset')->count() }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">ACTIVE STATUS</div>
        <div class="stat-value">
            {{ $accounts->where('is_active',1)->count() }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">PENDING REVIEW</div>
        <div class="stat-value" style="color:red;">0</div>
    </div>
</div>

{{-- TABLE --}}
<div class="table-card">
    <h3 style="margin-bottom:15px;">Account Registry</h3>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Account Name</th>
                <th>Type</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($accounts as $acc)
            <tr>
                <td><strong>{{ $acc->code }}</strong></td>

                <td>
                    {{ $acc->name }}
                </td>

                <td>
                    <span class="badge {{ $acc->type }}">
                        {{ ucfirst($acc->type) }}
                    </span>
                </td>

                <td>
                    <span class="badge {{ $acc->is_active ? 'status-active' : 'status-inactive' }}">
                        {{ $acc->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection