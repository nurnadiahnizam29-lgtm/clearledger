<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClearLedger — Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .brand {
            text-align: center;
            margin-bottom: 24px;
        }

        .brand h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .brand p {
            font-size: 14px;
            color: #666;
            margin-top: 4px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 36px;
            width: 100%;
            max-width: 420px;
            border: 1px solid #dde2e8;
        }

        .card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .card .subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #444;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper .icon {
            position: absolute;
            left: 12px;
            color: #aaa;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 12px 12px 36px;
            border: 1px solid #dde2e8;
            border-radius: 6px;
            font-size: 14px;
            background: #f8f9fa;
            color: #333;
            outline: none;
            transition: border 0.2s;
        }

        .form-group input:focus {
            border-color: #0d5c9e;
            background: white;
        }

        .password-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .password-row label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #444;
        }

        .forgot-link {
            font-size: 13px;
            color: #0d5c9e;
            text-decoration: none;
        }

        .forgot-link:hover { text-decoration: underline; }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .remember-row label {
            font-size: 14px;
            color: #555;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: #0d5c9e;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-login:hover { background: #0a4a80; }

        .divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 24px 0;
        }

        .contact-admin {
            text-align: center;
            font-size: 14px;
            color: #555;
        }

        .contact-admin a {
            color: #0d5c9e;
            font-weight: 600;
            text-decoration: none;
        }

        .footer {
            margin-top: 24px;
            display: flex;
            gap: 24px;
            font-size: 13px;
            color: #888;
        }

        .footer a {
            color: #888;
            text-decoration: none;
        }

        .footer a:hover { color: #333; }

        .error-msg {
            background: #fde8e8;
            color: #c0392b;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="brand">
        <h1>ClearLedger</h1>
        <p>Corporate Finance Management</p>
    </div>

    <div class="card">
        <h2>Welcome back</h2>
        <p class="subtitle">Please enter your credentials to access your account.</p>

        @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <span class="icon">✉</span>
                    <input type="email" name="email" placeholder="name@company.com"
                        value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <div class="password-row">
                    <label>Password</label>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>
                <div class="input-wrapper">
                    <span class="icon">🔒</span>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <div class="remember-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Keep me logged in for 30 days</label>
            </div>

            <button type="submit" class="btn-login">Log In</button>
        </form>

        <hr class="divider">

        <p class="contact-admin">
            Don't have an account?
            <a href="#">Contact your administrator</a>
        </p>
    </div>

    <div class="footer">
        <a href="#">⓪ Support Center</a>
        <a href="#">🔒 Trust & Security</a>
    </div>

</body>
</html>