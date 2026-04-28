@extends('layout')

@section('title', 'Create Budget')

@section('content')

<div class="page-header">
    <h1>Create Budget</h1>
    <p>Set spending limits for accounts and departments.</p>
</div>

<div class="card">

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('budgets.store') }}">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
            <div>
                <label style="display:block; font-size:11px; font-weight:700;
                    letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                    Budget Name
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="e.g. Annual Budget 2026"
                    style="width:100%; padding:10px; border:1px solid #dde2e8; border-radius:6px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:11px; font-weight:700;
                    letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                    Year
                </label>
                <input type="number" name="year" value="{{ old('year', date('Y')) }}"
                    style="width:100%; padding:10px; border:1px solid #dde2e8; border-radius:6px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:11px; font-weight:700;
                    letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                    Start Date
                </label>
                <input type="date" name="start_date" value="{{ old('start_date', date('Y').'-01-01') }}"
                    style="width:100%; padding:10px; border:1px solid #dde2e8; border-radius:6px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:11px; font-weight:700;
                    letter-spacing:0.8px; text-transform:uppercase; color:#444; margin-bottom:8px;">
                    End Date
                </label>
                <input type="date" name="end_date" value="{{ old('end_date', date('Y').'-12-31') }}"
                    style="width:100%; padding:10px; border:1px solid #dde2e8; border-radius:6px; font-size:14px;">
            </div>
        </div>

        <h3 style="font-size:15px; color:#1a1a2e; margin-bottom:16px;">Budget Lines</h3>

        <table id="budget-table">
            <thead>
                <tr>
                    <th>Expense Account</th>
                    <th>Department</th>
                    <th class="text-right">Budget Amount (RM)</th>
                    <th>Notes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="budget-lines">
                <tr>
                    <td>
                        <select name="lines[0][account_id]"
                            style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px;">
                            <option value="">-- Select Account --</option>
                            @foreach($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select name="lines[0][department_id]"
                            style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px;">
                            <option value="">-- None --</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="lines[0][amount]" value="0" step="0.01" min="0"
                            style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px; text-align:right;">
                    </td>
                    <td>
                        <input type="text" name="lines[0][notes]"
                            style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px;">
                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top:12px;">
            <button type="button" onclick="addLine()"
                style="padding:8px 16px; background:#f0f4f8; border:1px solid #dde2e8;
                       border-radius:5px; cursor:pointer; font-size:13px;">
                + Add Line
            </button>
        </div>

        <div style="margin-top:24px; display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Save Budget</button>
            <a href="{{ route('budgets.index') }}" class="btn btn-outline">Cancel</a>
        </div>

    </form>
</div>

<script>
let lineCount = 1;
const accounts = `{!! $accounts->map(fn($a) => "<option value='{$a->id}'>{$a->code} - {$a->name}</option>")->implode('') !!}`;
const depts = `{!! $departments->map(fn($d) => "<option value='{$d->id}'>{$d->name}</option>")->implode('') !!}`;

function addLine() {
    const tbody = document.getElementById('budget-lines');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="lines[${lineCount}][account_id]"
                style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px;">
                <option value="">-- Select Account --</option>
                ${accounts}
            </select>
        </td>
        <td>
            <select name="lines[${lineCount}][department_id]"
                style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px;">
                <option value="">-- None --</option>
                ${depts}
            </select>
        </td>
        <td>
            <input type="number" name="lines[${lineCount}][amount]" value="0" step="0.01" min="0"
                style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px; text-align:right;">
        </td>
        <td>
            <input type="text" name="lines[${lineCount}][notes]"
                style="width:100%; padding:8px; border:1px solid #dde2e8; border-radius:4px;">
        </td>
        <td>
            <button type="button" onclick="this.closest('tr').remove()"
                style="background:#c62828; color:white; border:none; border-radius:4px;
                       padding:4px 8px; cursor:pointer;">✕</button>
        </td>
    `;
    tbody.appendChild(tr);
    lineCount++;
}
</script>

@endsection