@extends('layout')

@section('title', 'Edit Budget')

@section('content')

<style>
.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
    font-size: 14px;
    transition: all 0.2s ease;
}

.form-control:focus {
    background: #fff;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    outline: none;
}

.form-label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #374151;
}

.card {
    background: #fff;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}

.line-box {
    border: 1px solid #f1f5f9;
    border-radius: 14px;
    padding: 18px;
    background: #f9fafb;
    transition: 0.2s;
}

.line-box:hover {
    border-color: #dbeafe;
    background: #f8fbff;
}

.btn {
    border-radius: 10px;
    padding: 8px 16px;
    border: none;
    cursor: pointer;
    font-size: 13px;
}

.btn-primary {
    background: #2563eb;
    color: white;
}

.btn-outline {
    border: 1px solid #e5e7eb;
    background: white;
}

.btn-danger {
    background: #dc2626;
    color: white;
}
</style>

<div class="page-header" style="margin-bottom:20px;">
    <h1 style="margin:0;">Edit Budget</h1>
    <p style="color:#6b7280;">Update budget details and allocations</p>
</div>

<div class="card">

<form action="{{ route('budgets.update', $budget->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- BASIC --}}
    <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:20px; margin-bottom:25px;">

        <div>
            <label class="form-label">Budget Name</label>
            <input type="text" name="name" value="{{ $budget->name }}" class="form-control">
        </div>

        <div>
            <label class="form-label">Year</label>
            <input type="number" name="year" value="{{ $budget->year }}" class="form-control">
        </div>

        <div>
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" value="{{ $budget->start_date }}" class="form-control">
        </div>

        <div>
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" value="{{ $budget->end_date }}" class="form-control">
        </div>

    </div>

    <hr style="margin:25px 0; border:none; border-top:1px solid #f0f0f0;">

    {{-- LINES --}}
    <h3 style="margin-bottom:15px;">Budget Lines</h3>

    <div id="lines-container">

        @foreach($budget->lines as $i => $line)
        <div class="line-box" style="margin-bottom:15px;">

            <div style="display:grid; grid-template-columns:2fr 2fr 1fr 2fr auto; gap:12px; align-items:end;">

                <div>
                    <label class="form-label">Account</label>
                    <select name="lines[{{ $i }}][account_id]" class="form-control">
                        @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}"
                            {{ $acc->id == $line->account_id ? 'selected' : '' }}>
                            {{ $acc->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Department</label>
                    <select name="lines[{{ $i }}][department_id]" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}"
                            {{ $dept->id == $line->department_id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Amount</label>
                    <input type="number" step="0.01"
                        name="lines[{{ $i }}][amount]"
                        value="{{ $line->amount }}"
                        class="form-control amount">
                </div>

                <div>
                    <label class="form-label">Notes</label>
                    <input type="text"
                        name="lines[{{ $i }}][notes]"
                        value="{{ $line->notes }}"
                        class="form-control">
                </div>

                <div>
                    <button type="button" onclick="removeLine(this)" class="btn btn-danger">
                        ✕
                    </button>
                </div>

            </div>

        </div>
        @endforeach

    </div>

    {{-- ADD --}}
    <button type="button" onclick="addLine()" class="btn btn-outline" style="margin-bottom:20px;">
        + Add Line
    </button>

    {{-- TOTAL --}}
    <div style="text-align:right; margin-bottom:20px; font-size:16px;">
        <strong>Total: RM <span id="totalAmount">0.00</span></strong>
    </div>

    {{-- SAVE --}}
    <div style="text-align:right;">
        <button type="submit" class="btn btn-primary" style="padding:10px 24px;">
            Save Changes
        </button>
    </div>

</form>

</div>

<script>
let index = {{ count($budget->lines) }};

function addLine() {
    let container = document.getElementById('lines-container');

    let html = `
    <div class="line-box" style="margin-bottom:15px;">
        <div style="display:grid; grid-template-columns:2fr 2fr 1fr 2fr auto; gap:12px; align-items:end;">

            <div>
                <label class="form-label">Account</label>
                <select name="lines[${index}][account_id]" class="form-control">
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Department</label>
                <select name="lines[${index}][department_id]" class="form-control">
                    <option value="">-- None --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="lines[${index}][amount]" class="form-control amount">
            </div>

            <div>
                <label class="form-label">Notes</label>
                <input type="text" name="lines[${index}][notes]" class="form-control">
            </div>

            <div>
                <button type="button" onclick="removeLine(this)" class="btn btn-danger">✕</button>
            </div>

        </div>
    </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
    index++;
}

function removeLine(btn) {
    btn.closest('.line-box').remove();
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.amount').forEach(el => {
        total += parseFloat(el.value) || 0;
    });
    document.getElementById('totalAmount').innerText = total.toFixed(2);
}

document.addEventListener('input', calculateTotal);
window.onload = calculateTotal;
</script>

@endsection