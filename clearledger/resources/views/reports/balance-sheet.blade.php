@extends('layout')

@section('content')

<div class="card">
    <h2>Balance Sheet</h2>

    <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
        <input type="date" name="as_of_date" value="{{ $asOfDate }}"
            style="padding:8px; border:1px solid #ddd; border-radius:5px;">
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <p style="color:#888; margin-bottom:20px;">As of: {{ $report['as_of_date'] }}</p>

    <table>
        <thead>
            <tr>
                <th>Account</th>
                <th class="text-right">Amount (RM)</th>
            </tr>
        </thead>
        <tbody>

            {{-- ASSETS --}}
            <tr>
                <td colspan="2" style="font-weight:bold; background:#f0f4f8;">ASSETS</td>
            </tr>
            @forelse($report['assets'] as $item)
            <tr>
                <td style="padding-left:30px;">{{ $item['code'] }} - {{ $item['name'] }}</td>
                <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="2" style="padding-left:30px; color:#888;">None.</td></tr>
            @endforelse
            <tr class="total-row">
                <td>Total Assets</td>
                <td class="text-right">{{ number_format($report['total_assets'], 2) }}</td>
            </tr>

            <tr><td colspan="2" style="padding:5px;"></td></tr>

            {{-- LIABILITIES --}}
            <tr>
                <td colspan="2" style="font-weight:bold; background:#f0f4f8;">LIABILITIES</td>
            </tr>
            @forelse($report['liabilities'] as $item)
            <tr>
                <td style="padding-left:30px;">{{ $item['code'] }} - {{ $item['name'] }}</td>
                <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="2" style="padding-left:30px; color:#888;">None.</td></tr>
            @endforelse
            <tr class="total-row">
                <td>Total Liabilities</td>
                <td class="text-right">{{ number_format($report['total_liabilities'], 2) }}</td>
            </tr>

            <tr><td colspan="2" style="padding:5px;"></td></tr>

            {{-- EQUITY --}}
            <tr>
                <td colspan="2" style="font-weight:bold; background:#f0f4f8;">EQUITY</td>
            </tr>
            @forelse($report['equity'] as $item)
            <tr>
                <td style="padding-left:30px;">{{ $item['code'] }} - {{ $item['name'] }}</td>
                <td class="text-right">{{ number_format($item['balance'], 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="2" style="padding-left:30px; color:#888;">None.</td></tr>
            @endforelse
            <tr>
                <td style="padding-left:30px;">Retained Earnings</td>
                <td class="text-right">{{ number_format($report['retained_earnings'], 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Equity</td>
                <td class="text-right">{{ number_format($report['total_equity'], 2) }}</td>
            </tr>

        </tbody>
        <tfoot>
            <tr class="total-row">
                <td>TOTAL LIABILITIES + EQUITY</td>
                <td class="text-right">RM {{ number_format($report['total_liab_equity'], 2) }}</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:center; padding:10px;">
                    @if($report['is_balanced'])
                        <span style="color:#28a745; font-weight:bold;">✅ Balance Sheet is Balanced</span>
                    @else
                        <span style="color:#dc3545; font-weight:bold;">❌ Balance Sheet is NOT Balanced</span>
                    @endif
                </td>
            </tr>
        </tfoot>
    </table>
</div>

@endsection