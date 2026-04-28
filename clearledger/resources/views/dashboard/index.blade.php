@extends('layout')

@section('content')

<style>
.dashboard-grid {
    display: grid;
    gap: 20px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.card-box {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.card-title {
    font-size: 13px;
    color: #888;
}

.card-value {
    font-size: 22px;
    font-weight: bold;
    margin-top: 8px;
}

.green { color: #16a34a; }
.red { color: #dc2626; }

.section {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
}

.table-box {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
}

.table-box table {
    width: 100%;
}

.table-box th {
    text-align: left;
    font-size: 12px;
    color: #888;
}

.table-box td {
    padding: 8px 0;
}

.side-box {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
}

</style>

<div class="dashboard-grid">

    {{-- 🔥 KPI CARDS --}}
    <div class="cards">

        <div class="card-box">
            <div class="card-title">Total Revenue</div>
            <div class="card-value green">
                RM {{ number_format($revenue, 2) }}
            </div>
        </div>

        <div class="card-box">
            <div class="card-title">Total Expenses</div>
            <div class="card-value red">
                RM {{ number_format($expenses, 2) }}
            </div>
        </div>

        <div class="card-box">
            <div class="card-title">Net Profit</div>
            <div class="card-value {{ $profit >= 0 ? 'green' : 'red' }}">
                RM {{ number_format($profit, 2) }}
            </div>
        </div>

        <div class="card-box">
            <div class="card-title">Status</div>
            <div class="card-value">
                {{ $profit >= 0 ? 'Healthy' : 'Loss' }}
            </div>
        </div>

    </div>

    {{-- 🔥 SECTION --}}
    <div class="section">

        {{-- LEFT: RECENT ACTIVITY --}}
        <div class="table-box">
            <h3>Recent Activity</h3>

            <table>
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($recent as $r)
                    <tr>
                        <td>{{ $r->reference_number }}</td>
                        <td>{{ $r->transaction_date->format('d M') }}</td>
                        <td>--</td>
                        <td>{{ ucfirst($r->status) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="side-box">
            <h3>Quick Info</h3>

            <p style="margin-top:10px; color:#666;">
                System running normally.
            </p>

            <div style="margin-top:20px;">
                <strong>Pending Approvals:</strong>
                <br>
                {{ $recent->where('status','pending_approval')->count() }}
            </div>

        </div>

    </div>

</div>

@endsection