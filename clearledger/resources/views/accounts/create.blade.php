@extends('layout')

@section('content')

<div class="card">
    <h2>Create Account</h2>

    <form method="POST" action="{{ route('accounts.store') }}">
        @csrf

        <div>
            <label>Code</label>
            <input type="text" name="code" class="form-control">
        </div>

        <div>
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div>
            <label>Type</label>
            <select name="type" class="form-control">
                <option value="asset">Asset</option>
                <option value="liability">Liability</option>
                <option value="equity">Equity</option>
                <option value="revenue">Revenue</option>
                <option value="expense">Expense</option>
            </select>
        </div>

        <button class="btn btn-primary" style="margin-top:10px;">
            Save
        </button>
    </form>
</div>

@endsection