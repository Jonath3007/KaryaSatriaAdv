<?php
require_once '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            header('Location: dashboard.php');
            exit();
        }
    }

    $error = 'Invalid username or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Karya Satria</title>
    <link rel="stylesheet" href="admin-style.css">
    <style>
        body {
            /* Dynamic Live Gradient: Ocean/Water Flow Effect with requested Grays */
            background: linear-gradient(-45deg, #666666, #999999, #bbbbbb, #e6e6e6, #bbbbbb, #999999);
            background-size: 400% 400%;
            animation: gradientBG 8s ease-in-out infinite;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        .login-card {
            background: #ff0000; /* Solid Red Primary Color */
            width: 100%;
            max-width: 420px;
            padding: 50px 40px;
            border-radius: 24px;
            border: none;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .password-toggle-wrapper {
            position: relative;
            width: 100%;
        }

        .password-toggle-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 5px;
            cursor: pointer;
            color: #ccc;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }

        .password-toggle-btn:hover {
            color: #999;
        }

        .form-input-with-toggle {
            padding-right: 50px !important;
            padding-left: 50px !important; /* To keep text centered properly */
        }

        /* Subtle glare effect on the red card */
        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
            transform: rotate(45deg);
            pointer-events: none;
        }
        
        .login-brand {
            margin-bottom: 40px;
            position: relative;
            z-index: 2;
        }
        
        .login-brand .logo-text {
            color: #FEFCFF; /* Milk White */
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 2px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .login-brand p {
            color: #FEFCFF; /* Milk White */
            margin-top: 8px;
            font-size: 1rem;
            letter-spacing: 1px;
            font-weight: 500;
            opacity: 0.9;
        }
        
        .form-group {
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .form-label {
            display: block;
            color: #FEFCFF; /* Milk White */
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .form-input {
            width: 100%;
            background: #FEFCFF; /* Milk White Background */
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 14px 20px;
            color: #333;
            font-size: 1rem;
            text-align: center;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .form-input::placeholder {
            color: #aaa;
        }
        
        .form-input:focus {
            outline: none;
            transform: scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .btn-login {
            width: 100%;
            background: #FEFCFF; /* Milk White Background */
            color: #ff0000; /* Red text on milk white button */
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            z-index: 2;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .btn-login:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: #FEFCFF; /* Milk White */
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
            font-weight: 500;
            position: relative;
            z-index: 2;
            opacity: 0.8;
        }
        
        .back-link:hover {
            color: #ffffff;
            opacity: 1;
        }
        
        /* Modern Error Message for Red Background */
        .error-alert {
            background: rgba(255, 255, 255, 0.95);
            color: #cf0000;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            position: relative;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 40px 25px;
                max-width: 90%;
            }
            .login-brand .logo-text {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <!-- Logo with white background for visibility on red card -->
            <div style="background: white; padding: 15px 25px; border-radius: 12px; display: inline-block; margin-bottom: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <img src="../assets/logoks.png" alt="Karya Satria Logo" style="max-height: 50px; width: auto; display: block;">
            </div>
            <p>ADMIN PANEL</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" required class="form-input" placeholder="Enter username" autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="password-toggle-wrapper">
                    <input type="password" name="password" id="password_input" required class="form-input form-input-with-toggle" placeholder="Enter password">
                    <button type="button" class="password-toggle-btn" onclick="toggleVisibility()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <a href="../index.php" class="back-link">← Back to Website</a>
    </div>

    <script>
        function toggleVisibility() {
            const input = document.getElementById('password_input');
            const btn = document.querySelector('.password-toggle-btn');
            const eyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
            const eyeSlashed = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = eyeSlashed;
            } else {
                input.type = 'password';
                btn.innerHTML = eyeOpen;
            }
        }
    </script>
</body>
</html>
