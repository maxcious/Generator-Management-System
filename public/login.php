<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Generator Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts for clean look -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;400&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: #0f2027;  /* fallback for old browsers */
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            font-family: 'Montserrat', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background: rgba(10,22,34,0.97);
            border-radius: 12px;
            box-shadow: 0 0 30px 4px #00ffe7, 0 2px 10px 0 #000a;
            display: flex;
            max-width: 700px;
            width: 100%;
            min-height: 400px;
            overflow: hidden;
        }
        .login-left, .login-right {
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            flex: 1;
        }
        .login-left {
            background: transparent;
            border-right: 2px solid rgba(0,255,255,0.10);
            position: relative;
        }
        .login-left::after {
            content: "";
            position: absolute;
            right: -2px;
            top: 0;
            height: 100%;
            width: 2px;
            background: linear-gradient(to bottom, #00ffe7, #0fffc1 80%, transparent);
            opacity: 0.5;
        }
        .login-title {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 28px;
            text-align: left;
        }
        .form-group {
            margin-bottom: 18px;
            position: relative;
        }
        .form-group input {
            width: 100%;
            padding: 12px 40px 12px 14px;
            border: none;
            border-bottom: 2px solid #00ffe7;
            background: transparent;
            color: #fff;
            font-size: 1rem;
            border-radius: 0;
            outline: none;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            border-bottom: 2.5px solid #0fffc1;
        }
        .form-group .input-icon {
            position: absolute;
            right: 10px;
            top: 12px;
            color: #00ffe7;
            font-size: 1.1rem;
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: linear-gradient(90deg, #00ffe7 0%, #0fffc1 80%);
            color: #0a2232;
            font-size: 1.15rem;
            font-weight: 700;
            border: none;
            border-radius: 22px;
            box-shadow: 0 2px 16px 0 #00ffe79c;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
            letter-spacing: 0.05em;
        }
        .login-btn:hover {
            background: linear-gradient(90deg, #0fffc1 0%, #00ffe7 100%);
            color: #0f1422;
        }
        .signup-link {
            margin-top: 20px;
            text-align: center;
            color: #aefaf6;
            font-size: 0.99rem;
        }
        .signup-link a {
            color: #00ffe7;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .signup-link a:hover {
            color: #0fffc1;
            text-decoration: underline;
        }
        .login-right {
            background: linear-gradient(135deg, #00ffe7 10%, #0fffc1 100%);
            color: #0a2232;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-width: 250px;
        }
        .login-right h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 10px;
            margin-top: 10px;
            letter-spacing: 0.04em;
        }
        .login-right p {
            font-size: 1.05rem;
            font-weight: 500;
            opacity: 0.9;
            padding: 0 10px;
            margin-bottom: 0;
        }
        .alert {
            background: linear-gradient(90deg, #ffd6d6 60%, #fff3e0 100%);
            color: #b10e0e;
            border: 1px solid #f88;
            padding: 9px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.98rem;
        }
        @media (max-width: 720px) {
            .login-container {
                flex-direction: column;
                min-width: 90vw;
            }
            .login-left, .login-right {
                border-right: none;
                padding: 32px 16px;
            }
            .login-right {
                border-top: 2px solid rgba(0,255,255,0.10);
                min-width: 0;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="login-title">Login</div>
            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form action="../app/controllers/login_process.php" method="post" autocomplete="off">
                <div class="form-group">
                    <input name="username" id="username" type="text" placeholder="Username" required autofocus>
                    <span class="input-icon"><i class="fas fa-user"></i></span>
                </div>
                <div class="form-group">
                    <input name="password" id="password" type="password" placeholder="Password" required>
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>
            <div class="signup-link">
                Don't have an account?
                <a href="register.php">Sign Up</a>
            </div>
        </div>
        <div class="login-right">
            <h2>WELCOME<br>BACK!</h2>
            <p>
                Access your generator inventory system.<br>
                Please log in with your credentials.<br>
                <span style="font-size:0.9em; opacity:0.75;">Contact admin if you need help.</span>
            </p>
        </div>
    </div>
</body>
</html>