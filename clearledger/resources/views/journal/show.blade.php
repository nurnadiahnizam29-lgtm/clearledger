@extends('layout')

@section('content')

@php use Illuminate\Support\Str; @endphp

<div class="card">
    <h2>{{ $journalEntry->reference_number }}</h2>

    <table style="margin-bottom:20px;">
        <tr>
            <th>Date</th>
            <td>{{ $journalEntry->transaction_date->format('d M Y') }}</td>
        </tr>

        <tr>
            <th>Description</th>
            <td>{{ $journalEntry->description }}</td>
        </tr>

        <tr>
            <th>Type</th>
            <td>{{ ucfirst($journalEntry->source_type) }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>
                <span class="badge badge-{{ $journalEntry->status === 'posted' ? 'posted' : ($journalEntry->status === 'pending_approval' ? 'pending' : ($journalEntry->status === 'rejected' ? 'rejected' : 'draft')) }}">
                    {{ ucfirst(str_replace('_', ' ', $journalEntry->status)) }}
                </span>
            </td>
        </tr>

        {{-- 🔥 RECEIPT DISPLAY --}}
        @if($journalEntry->receipt)
        <tr>
            <th>Receipt</th>
            <td>

                {{-- IMAGE --}}
                @if(Str::endsWith($journalEntry->receipt, ['jpg','jpeg','png']))
                    <img src="{{ asset('storage/' . $journalEntry->receipt) }}"
                         style="max-width:350px; border-radius:12px; margin-top:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                @endif

                {{-- PDF --}}
                @if(Str::endsWith($journalEntry->receipt, ['pdf']))
                    <a href="{{ asset('storage/' . $journalEntry->receipt) }}"
                       target="_blank"
                       class="btn btn-outline"
                       style="margin-top:10px;">
                        📄 View Receipt (PDF)
                    </a>
                @endif

            </td>
        </tr>
        @endif

        @if($journalEntry->remarks)
        <tr>
            <th>Remarks</th>
            <td style="color:#dc2626; font-weight:500;">
                {{ $journalEntry->remarks }}
            </td>
        </tr>
        @endif

    </table>

    <h2>Journal Items</h2>

    <table>
        <thead>
            <tr>
                <th>Account</th>
                <th>Department</th>
                <th>Memo</th>
                <th class="text-right">Debit (RM)</th>
                <th class="text-right">Credit (RM)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($journalEntry->items as $item)
            <tr>
                <td>{{ $item->account->code }} - {{ $item->account->name }}</td>
                <td>{{ $item->department->name ?? '-' }}</td>
                <td>{{ $item->memo ?? '-' }}</td>
                <td class="text-right">
                    {{ $item->debit > 0 ? number_format($item->debit, 2) : '-' }}
                </td>
                <td class="text-right">
                    {{ $item->credit > 0 ? number_format($item->credit, 2) : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="total-row">
                <td colspan="3"><strong>Total</strong></td>
                <td class="text-right">
                    <strong>RM {{ number_format($journalEntry->items->sum('debit'), 2) }}</strong>
                </td>
                <td class="text-right">
                    <strong>RM {{ number_format($journalEntry->items->sum('credit'), 2) }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- 🔥 APPROVAL (ADMIN ONLY) --}}
    @if(auth()->user()->role === 'admin' && $journalEntry->status === 'pending_approval')
    <div style="margin-top:25px; display:flex; gap:12px; align-items:center;">

        <form method="POST" action="{{ route('journal.approve', $journalEntry) }}">
            @csrf
            <button type="submit" class="btn btn-success" style="padding:10px 18px;">
                ✔ Approve & Post
            </button>
        </form>

        <form method="POST" action="{{ route('journal.reject', $journalEntry) }}"
              style="display:flex; gap:10px; align-items:center;">
            @csrf

            <input type="text"
                   name="remarks"
                   placeholder="Reason for rejection"
                   required
                   style="padding:10px; border:1px solid #e5e7eb; border-radius:10px; width:250px;">

            <button type="submit" class="btn btn-danger" style="padding:10px 18px;">
                ✖ Reject
            </button>
        </form>

    </div>
    @endif

</div>

<a href="{{ route('journal.index') }}" class="btn btn-primary" style="margin-top:15px;">
    ← Back to Journal
</a>

@endsection