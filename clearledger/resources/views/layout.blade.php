

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClearLedger — @yield('title', 'Dashboard')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: white;
            border-right: 1px solid #e8ecf0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .sidebar-brand { padding: 20px 20px 8px; }
        .sidebar-brand h1 { font-size: 18px; font-weight: 800; color: #1a1a2e; }
        .sidebar-brand p {
            font-size: 10px; font-weight: 600; letter-spacing: 1px;
            text-transform: uppercase; color: #888; margin-top: 2px;
        }

        .sidebar-section {
            padding: 16px 12px 4px; font-size: 10px; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase; color: #aaa;
        }

        .sidebar nav { flex: 1; padding: 8px 0; }

        .sidebar nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px; font-size: 14px; color: #555;
            text-decoration: none; transition: all 0.15s;
        }

        .sidebar nav a:hover { background: #f0f4f8; color: #1a1a2e; }

        .sidebar nav a.active {
            background: #eef3fb; color: #0d5c9e;
            font-weight: 600; border-right: 3px solid #0d5c9e;
        }

        .sidebar nav a .nav-icon { width: 18px; text-align: center; font-size: 15px; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid #e8ecf0;
        }

        .sidebar-footer a {
            display: flex; align-items: center; gap: 10px;
            font-size: 13px; color: #888; text-decoration: none; padding: 8px 0;
        }

        .sidebar-footer a:hover { color: #333; }

        .user-info { display: flex; align-items: center; gap: 10px; padding: 12px 0 4px; }

        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: #0d5c9e; color: white; display: flex;
            align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; flex-shrink: 0;
        }

        .user-name { font-size: 13px; font-weight: 600; color: #1a1a2e; }
        .user-role { font-size: 11px; color: #888; }

        .main-wrapper {
            margin-left: 220px; flex: 1; display: flex;
            flex-direction: column; min-height: 100vh;
        }

        .topbar {
            background: white; border-bottom: 1px solid #e8ecf0;
            padding: 0 30px; height: 60px; display: flex;
            align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }

        .topbar-search {
            display: flex; align-items: center; gap: 8px;
            background: #f0f2f5; border: 1px solid #e8ecf0;
            border-radius: 6px; padding: 8px 14px; width: 300px;
        }

        .topbar-search input {
            background: none; border: none; outline: none;
            font-size: 13px; color: #333; width: 100%;
        }

        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .topbar-right a {
            font-size: 13px; color: #0d5c9e;
            text-decoration: none; font-weight: 600;
        }

        .page-content { padding: 30px; flex: 1; }

        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 26px; font-weight: 700; color: #1a1a2e; }
        .page-header p { font-size: 14px; color: #888; margin-top: 4px; }

        .card {
            background: white; border-radius: 8px; padding: 24px;
            border: 1px solid #e8ecf0; margin-bottom: 20px;
        }

        .card h2 { font-size: 16px; font-weight: 700; color: #1a1a2e; margin-bottom: 16px; }

        .stat-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 16px; margin-bottom: 20px;
        }

        .stat-card {
            background: white; border-radius: 8px;
            padding: 20px; border: 1px solid #e8ecf0;
        }

        .stat-card .stat-label {
            font-size: 11px; font-weight: 700; letter-spacing: 0.8px;
            text-transform: uppercase; color: #888; margin-bottom: 8px;
        }

        .stat-card .stat-value { font-size: 26px; font-weight: 700; color: #1a1a2e; }
        .stat-card .stat-sub { font-size: 12px; color: #888; margin-top: 4px; }

        .stat-card.highlight { background: #0d5c9e; border-color: #0d5c9e; }
        .stat-card.highlight .stat-label,
        .stat-card.highlight .stat-value,
        .stat-card.highlight .stat-sub { color: white; }
        .stat-card.danger { border-left: 4px solid #e74c3c; }

        table { width: 100%; border-collapse: collapse; }
        th {
            font-size: 11px; font-weight: 700; letter-spacing: 0.8px;
            text-transform: uppercase; color: #888; padding: 12px 16px;
            text-align: left; border-bottom: 1px solid #e8ecf0;
        }
        td {
            padding: 14px 16px; font-size: 14px;
            border-bottom: 1px solid #f0f2f5; color: #333;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbfc; }

        .badge {
            padding: 4px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 600; display: inline-block;
        }
        .badge-posted    { background: #e8f5e9; color: #2e7d32; }
        .badge-pending   { background: #fff8e1; color: #f57f17; }
        .badge-rejected  { background: #fce4ec; color: #c62828; }
        .badge-draft     { background: #f0f0f0; color: #666; }

        .btn {
            padding: 9px 18px; border-radius: 6px; border: none;
            cursor: pointer; font-size: 13px; font-weight: 600;
            text-decoration: none; display: inline-flex;
            align-items: center; gap: 6px; transition: opacity 0.15s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-primary  { background: #0d5c9e; color: white; }
        .btn-success  { background: #2e7d32; color: white; }
        .btn-danger   { background: #c62828; color: white; }
        .btn-outline  { background: white; color: #1a1a2e; border: 1px solid #dde2e8; }

        .alert { padding: 12px 16px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-danger  { background: #fce4ec; color: #c62828; }

        .text-right  { text-align: right; }
        .text-green  { color: #2e7d32; font-weight: 600; }
        .text-red    { color: #c62828; font-weight: 600; }
        .text-blue   { color: #0d5c9e; font-weight: 600; }
        .total-row td { font-weight: 700; border-top: 2px solid #e8ecf0; }
        .page-actions { display: flex; gap: 10px; align-items: center; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>ClearLedger</h1>
        <p>Corporate Finance</p>
    </div>

    <div class="sidebar-section">System Access</div>

    <nav>
        <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span> Dashboard
        </a>

        @if(in_array(auth()->user()->role, ['admin', 'hod']))
        <a href="{{ route('journal.index') }}"
            class="{{ request()->routeIs('journal.*') ? 'active' : '' }}">
            <span class="nav-icon">⇄</span> Transactions
        </a>
        @endif

       @if(auth()->user()->role === 'admin')
<a href="{{ route('approvals.index') }}"
    class="{{ request()->routeIs('approvals.*') ? 'active' : '' }}">
    <span class="nav-icon">✓</span> Approvals
</a>
@endif

       @if(in_array(auth()->user()->role, ['admin', 'hod']))
<a href="{{ route('budgets.index') }}"
    class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}">
    <span class="nav-icon">◫</span> Budgets
</a>
@endif

        <a href="{{ route('reports.pl') }}"
            class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <span class="nav-icon">▦</span> Reports
        </a>

@if(auth()->user()->role === 'admin')
<a href="{{ route('accounts.index') }}"
    class="{{ request()->routeIs('accounts.*') ? 'active' : '' }}">
    <span class="nav-icon">≡</span> Accounts
</a>
@endif

    <div class="sidebar-footer">

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}">
            <span>⚙</span> User Management
        </a>
        @endif

        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;">
            @csrf
            <button type="submit" style="background:none; border:none; cursor:pointer;
                font-size:13px; color:#e74c3c; padding:0; font-weight:600;">
                → Log Out
            </button>
        </form>
    </div>
</aside>

<div class="main-wrapper">

    <div class="topbar">
        <div class="topbar-search">
            <span>🔍</span>
            <input type="text" placeholder="Search transactions, ledgers...">
        </div>
        <div class="topbar-right">
            <span style="font-size:13px; color:#888;">
                {{ auth()->user()->name }} —
                <strong>{{ ucfirst(auth()->user()->role) }}</strong>
            </span>
        </div>
    </div>

    <div class="page-content">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')

    </div>
</div>

</body>
</html>