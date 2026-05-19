<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1.5rem;
            position: relative;
        }

        /* subtle animated grain/glow */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 60%);
            pointer-events: none;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 2;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(2px);
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2);
            overflow: hidden;
            transition: transform 0.25s ease;
        }

        .login-card:hover {
            transform: translateY(-3px);
        }

        /* gradient header */
        .card-top {
            background: linear-gradient(120deg, #1e3c72 0%, #2a5298 100%);
            padding: 1.8rem 2rem 1.5rem;
            text-align: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            padding: 6px 14px;
            border-radius: 60px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
            letter-spacing: 0.5px;
        }

        .badge span {
            font-size: 1rem;
        }

        .card-top h2 {
            font-size: 1.7rem;
            font-weight: 700;
            color: white;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .card-top p {
            color: rgba(255,255,255,0.8);
            font-size: 0.85rem;
        }

        /* form content */
        .card-body {
            padding: 2rem 1.8rem 1.8rem;
        }

        .input-field {
            margin-bottom: 1.3rem;
        }

        .input-field label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #2c3e66;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            display: flex;
            align-items: center;
            background: #f8faff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.2s;
            padding: 0 12px;
        }

        .input-wrapper:focus-within {
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.15);
            background: white;
        }

        .input-wrapper i {
            color: #8e9cb0;
            font-size: 1rem;
            margin-right: 8px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 0;
            border: none;
            background: transparent;
            font-size: 0.9rem;
            font-family: inherit;
            font-weight: 500;
            outline: none;
            color: #1e293b;
        }

        .input-wrapper input::placeholder {
            color: #b9c2d4;
            font-weight: 400;
        }

        /* options row */
        .options {
            display: flex;
            justify-content: flex-end;
            margin: 0.5rem 0 1.5rem;
        }

        .forgot {
            font-size: 0.75rem;
            color: #2a5298;
            text-decoration: none;
            font-weight: 600;
            transition: 0.15s;
        }

        .forgot:hover {
            color: #1e3c72;
            text-decoration: underline;
        }

        /* button modern */
        .login-btn {
            width: 100%;
            background: linear-gradient(100deg, #1e3c72, #2a5298);
            border: none;
            padding: 12px;
            border-radius: 40px;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 14px rgba(30, 60, 114, 0.3);
        }

        .login-btn:hover {
            background: linear-gradient(100deg, #163158, #1e3c72);
            transform: scale(0.98);
            box-shadow: 0 8px 20px rgba(30, 60, 114, 0.4);
        }

        .login-btn i {
            font-size: 0.9rem;
            transition: transform 0.2s;
        }

        .login-btn:hover i {
            transform: translateX(4px);
        }

        /* error message custom */
        .error-message {
            background: #fff0f0;
            border-left: 4px solid #e53e3e;
            border-radius: 14px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
            color: #c53030;
            font-weight: 500;
        }

        .error-message i {
            font-size: 1rem;
            color: #e53e3e;
        }

        /* footer text */
        .footer-note {
            text-align: center;
            font-size: 0.7rem;
            color: #7c8ba0;
            margin-top: 1.8rem;
            padding-top: 1rem;
            border-top: 1px solid #edf2f7;
        }

        /* responsive */
        @media (max-width: 480px) {
            .card-body {
                padding: 1.5rem;
            }
            .card-top {
                padding: 1.3rem 1.2rem;
            }
            .card-top h2 {
                font-size: 1.5rem;
            }
        }

        /* subtle animation */
        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            animation: fadeUp 0.45s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
    </style>
    <!-- Font Awesome Icons (free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="card-top">
            <div class="badge">
                <span>🔐</span> ADMIN ZONE
            </div>
            <h2>Selamat Datang</h2>
            <p>Masuk untuk mengelola dashboard</p>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="input-field">
                    <label>Email address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="admin@panel.com" required autofocus>
                    </div>
                </div>

                <div class="input-field">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="options">
                    <a href="#" class="forgot">Lupa password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <span>Masuk ke Panel</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            <div class="footer-note">
                <i class="fas fa-shield-alt"></i> Hanya akses terbatas untuk administrator
            </div>
        </div>
    </div>
</div>
</body>
</html>