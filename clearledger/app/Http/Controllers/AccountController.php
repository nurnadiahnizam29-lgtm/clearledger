<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $accounts = Account::where('tenant_id', $tenantId)->get();

        return view('accounts.index', compact('accounts'));
    }
}