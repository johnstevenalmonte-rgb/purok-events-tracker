<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT user_id, username, full_name, password_hash, role FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            header("Location: index.php");
            exit();
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | Purok Events &amp; Budget Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body.login-page {
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top left, #065f46 0%, #022c22 55%, #0f172a 100%);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #0f172a;
        }

        .login-wrapper {
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
        }

        .login-brand-panel {
            background: linear-gradient(155deg, #022c22 0%, #065f46 65%, #047857 100%);
            color: #ffffff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .brand-emblem {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fcd34d;
            margin-bottom: 1.75rem;
        }

        .brand-tag {
            display: inline-block;
            background: rgba(252, 211, 77, 0.16);
            color: #fde68a;
            border: 1px solid rgba(252, 211, 77, 0.35);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.35rem 0.8rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }

        .login-brand-panel h2 {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.25;
            margin: 0 0 0.9rem;
            letter-spacing: -0.02em;
        }

        .login-brand-panel p {
            font-size: 0.92rem;
            line-height: 1.6;
            color: #d1fae5;
            margin: 0;
        }

        .brand-features {
            list-style: none;
            padding: 0;
            margin: 2rem 0 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 1.4rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            font-size: 0.85rem;
            color: #ecfdf5;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .brand-features svg {
            color: #fcd34d;
            flex-shrink: 0;
        }

        .login-form-panel {
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .login-form-panel h1 {
            font-size: 1.55rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 0.4rem;
        }

        .login-subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0 0 1.75rem;
        }

        .login-alert {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            font-size: 0.86rem;
            font-weight: 500;
            margin-bottom: 1.35rem;
        }

        .form-field {
            margin-bottom: 1.25rem;
        }

        .form-field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.45rem;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            color: #94a3b8;
            pointer-events: none;
            display: flex;
        }

        .input-wrap input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.78rem 2.75rem 0.78rem 2.65rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .input-wrap input:focus {
            outline: none;
            background: #ffffff;
            border-color: #065f46;
            box-shadow: 0 0 0 4px rgba(6, 95, 70, 0.12);
        }

        .toggle-pw {
            position: absolute;
            right: 0.75rem;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
        }

        .toggle-pw:hover {
            color: #065f46;
        }

        .btn-signin {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.85rem 1.25rem;
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.98rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 6px 16px rgba(6, 95, 70, 0.25);
            transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn-signin:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(6, 95, 70, 0.3);
        }

        .login-footer-note {
            margin-top: 1.75rem;
            padding-top: 1.15rem;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 440px;
            }
            .login-brand-panel {
                padding: 2rem 1.75rem;
            }
            .brand-features {
                display: none;
            }
            .login-form-panel {
                padding: 2rem 1.75rem;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-wrapper">
        <!-- Left Brand Panel -->
        <div class="login-brand-panel">
            <div>
                <div class="brand-emblem">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <span class="brand-tag">Barangay Management Portal</span>
                <h2>Purok Events &amp; Budget Tracker</h2>
                <p>Centralized scheduling, fund allocation monitoring, and expense auditing for barangay purok programs.</p>
            </div>

            <ul class="brand-features">
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Real-time budget utilization &amp; variance tracking</span>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Complete audit trail for community events</span>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Authorized barangay staff access only</span>
                </li>
            </ul>
        </div>

        <!-- Right Login Form Panel -->
        <div class="login-form-panel">
            <h1>Welcome Back</h1>
            <p class="login-subtitle">Sign in with your administrator credentials to continue.</p>

            <?php if ($error): ?>
                <div class="login-alert" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" autocomplete="off">
                <div class="form-field">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" placeholder="Enter your username" required autofocus>
                    </div>
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-pw" id="togglePassword" aria-label="Show or hide password" title="Show/Hide Password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-signin">
                    <span>Sign In to Dashboard</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <div class="login-footer-note">
                Protected System &bull; Authorized Barangay Personnel Only
            </div>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            });
        }
    </script>
</body>
</html>
