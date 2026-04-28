@extends('layout')

@section('content')

<div class="card">
    <h2>Profit & Loss Report</h2>

    <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
        <input type="date" name="start_date" value="{{ $startDate }}"
            style="padding:8px; border:1px solid #ddd; border-radius:5px;">
        <input type="date" name="end_date" value="{{ $endDate }}"
            style="padding:8px; border:1px solid #ddd; border-radius:5px;">
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <p style="color:#888; margin-bottom:20px;">Period: {{ $report['period'] }}</p>

    <table>
        <thead>
            <tr>
                <th>Account</th>
                <th class="text-right">Amount (RM)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="2" style="font-weight:bold; background:#f0f4f8;">REVENUE</td>
            </tr>
            @forelse($report['revenue'] as $item)
            <tr>
                <td style="padding-left:30px;">{{ $item['code'] }} - {{ $item['name'] }}</td>
                <td class="text-right text-green">{{ number_format($item['amount'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2" style="padding-left:30px; color:#888;">No revenue recorded.</td>
            </tr>
            @endforelse
            <tr class="total-row">
                <td>Total Revenue</td>
                <td class="text-right text-green">{{ number_format($report['total_revenue'], 2) }}</td>
            </tr>

            <tr><td colspan="2" style="padding:5px;"></td></tr>

            <tr>
                <td colspan="2" style="font-weight:bold; background:#f0f4f8;">EXPENSES</td>
            </tr>
            @forelse($report['expenses'] as $item)
            <tr>
                <td style="padding-left:30px;">{{ $item['code'] }} - {{ $item['name'] }}</td>
                <td class="text-right text-red">{{ number_format($item['amount'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2" style="padding-left:30px; color:#888;">No expenses recorded.</td>
            </tr>
            @endforelse
            <tr class="total-row">
                <td>Total Expenses</td>
                <td class="text-right text-red">{{ number_format($report['total_expenses'], 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td>NET PROFIT</td>
                <td class="text-right {{ $report['net_profit'] >= 0 ? 'text-green' : 'text-red' }}">
                    RM {{ number_format($report['net_profit'], 2) }}
                </td>
            </tr>
        </tfoot>
    </table>
</div>

@endsection