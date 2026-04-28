@extends('layout')

@section('content')

<style>
.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
    font-size: 14px;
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
}

.card {
    background: #fff;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}

.upload-box {
    border: 2px dashed #d1d5db;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: 0.2s;
    background: #fafafa;
}

.upload-box:hover {
    border-color: #2563eb;
    background: #f0f6ff;
}

.file-name {
    margin-top:10px;
    font-size:13px;
    color:#555;
}
</style>

<div class="card">
    <h2>New Journal Entry</h2>

    @if($errors->any())
    <div style="background:#fee2e2; padding:10px; border-radius:10px; margin-bottom:15px;">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('journal.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- HEADER --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">

            <div>
                <label class="form-label">Date</label>
                <input type="date" name="transaction_date"
                    value="{{ old('transaction_date', date('Y-m-d')) }}"
                    class="form-control">
            </div>

            <div>
                <label class="form-label">Type</label>
                <select name="source_type" class="form-control">
                    <option value="expense">Expense</option>
                    <option value="income">Income</option>
                    <option value="transfer">Transfer</option>
                    <option value="manual">Manual</option>
                </select>
            </div>

            <div style="grid-column:span 2;">
                <label class="form-label">Description</label>
                <input type="text" name="description"
                    value="{{ old('description') }}"
                    placeholder="e.g. Paid for event hall rental"
                    class="form-control">
            </div>

            {{-- 🔥 NEW RECEIPT UI --}}
            <div style="grid-column:span 2;">
                <label class="form-label">Upload Receipt</label>

                <input type="file" name="receipt" id="receiptInput" hidden>

                <div class="upload-box" onclick="document.getElementById('receiptInput').click()">
                    <div style="font-size:20px;">📎</div>
                    <div style="font-weight:600;">Click to upload receipt</div>
                    <div style="font-size:12px; color:#888;">
                        JPG, PNG or PDF (max 2MB)
                    </div>

                    <div id="fileName" class="file-name">
                        No file selected
                    </div>
                </div>
            </div>

        </div>

        <h3 style="margin-bottom:15px;">
            Journal Lines
            <span style="font-size:12px; color:#888;">
                (must balance: debit = credit)
            </span>
        </h3>

        <table id="items-table">
            <thead>
                <tr>
                    <th>Account</th>
                    <th>Department</th>
                    <th>Memo</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th></th>
                </tr>
            </thead>

            <tbody id="items-body"></tbody>

            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td>RM <span id="total-debit">0.00</span></td>
                    <td>RM <span id="total-credit">0.00</span></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align:center;">
                        <span id="balance-status">Enter amounts above</span>
                    </td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top:15px;">
            <button type="button" onclick="addRow()" class="btn btn-outline">
                + Add Line
            </button>
        </div>

        <div style="margin-top:25px;">
            <button type="submit" class="btn btn-primary">
                Submit for Approval
            </button>
        </div>

    </form>
</div>

<script>
let rowCount = 0;

function addRow() {
    const tbody = document.getElementById('items-body');

    const accounts = `{!! $accounts->map(fn($a) => "<option value='{$a->id}'>{$a->code} - {$a->name}</option>")->implode('') !!}`;
    const depts = `{!! $departments->map(fn($d) => "<option value='{$d->id}'>{$d->name}</option>")->implode('') !!}`;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${rowCount}][account_id]" class="form-control">
                <option value="">-- Select --</option>
                ${accounts}
            </select>
        </td>
        <td>
            <select name="items[${rowCount}][department_id]" class="form-control">
                <option value="">-- None --</option>
                ${depts}
            </select>
        </td>
        <td>
            <input type="text" name="items[${rowCount}][memo]" class="form-control">
        </td>
        <td>
            <input type="number" name="items[${rowCount}][debit]" value="0"
                class="form-control" onchange="updateTotals()">
        </td>
        <td>
            <input type="number" name="items[${rowCount}][credit]" value="0"
                class="form-control" onchange="updateTotals()">
        </td>
        <td>
            <button type="button" onclick="this.closest('tr').remove(); updateTotals();" class="btn btn-danger">✕</button>
        </td>
    `;

    tbody.appendChild(tr);
    rowCount++;
}

function updateTotals() {
    let debit = 0, credit = 0;

    document.querySelectorAll('[name*="[debit]"]').forEach(el => {
        debit += parseFloat(el.value) || 0;
    });

    document.querySelectorAll('[name*="[credit]"]').forEach(el => {
        credit += parseFloat(el.value) || 0;
    });

    document.getElementById('total-debit').innerText = debit.toFixed(2);
    document.getElementById('total-credit').innerText = credit.toFixed(2);

    const status = document.getElementById('balance-status');

    if (debit === credit && debit !== 0) {
        status.innerText = '✅ Balanced';
        status.style.color = 'green';
    } else {
        status.innerText = '❌ Not balanced';
        status.style.color = 'red';
    }
}

// 🔥 FILE NAME DISPLAY
document.getElementById('receiptInput').addEventListener('change', function(e) {
    let file = e.target.files[0];

    if (file) {
        document.getElementById('fileName').innerText = file.name;
    } else {
        document.getElementById('fileName').innerText = 'No file selected';
    }
});

window.onload = () => {
    addRow();
    addRow();
};
</script>

@endsection