<?php
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    
    // Basic validation
    if (empty($fullname)) {
        $error = 'Full Name is required';
    } elseif (empty($email)) {
        $error = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (empty($username)) {
        $error = 'Username is required';
    } elseif (empty($password)) {
        $error = 'Password is required';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif (empty($confirm_password)) {
        $error = 'Please confirm your password';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Successful validation
        $_SESSION['username'] = $username;
        $success = 'Registration Successful! Welcome, ' . htmlspecialchars($fullname);
        // Uncomment to redirect: header('Location: login.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCE-CSG Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(180deg, rgba(254, 236, 93, 0.8) 36.54%, rgba(254, 229, 36, 0.7) 72.6%, rgba(255, 255, 255, 0.8) 89.42%), url('csg pic.png');
            background-size: 100%;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 40px 20px;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(
                45deg,
                rgba(253, 185, 11, 0.05),
                rgba(253, 185, 11, 0.05) 10px,
                transparent 10px,
                transparent 20px
            );
            opacity: 0.1;
            z-index: 0;
        }

        .container {
            max-width: 1200px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .register-box {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.8) 5%, #FCE95B 25%, #FFEA4A 50%, #FCE95B 75.48%, rgba(255, 255, 255, 0.8) 95%);
            border: 6px solid #000000;
            border-radius: 60px;
            padding: 50px 60px;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .header-left h1 {
            font-weight: 700;
            font-size: 3rem;
            letter-spacing: -0.017em;
            color: #000000;
        }

        .header-logos {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .csg-logo, .cce-logo {
            width: 80px;
            height: 80px;
            border: 2px solid #000;
            border-radius: 50%;
            object-fit: cover;
        }

        .form-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px 60px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 500;
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: #000000;
        }

        .required {
            color: #c62828;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 18px 20px;
            background: #F5F5F5;
            border: 2px solid #000000;
            border-radius: 30px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            color: #555555;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #FDB90B;
            background: #fff;
        }

        .form-group input::placeholder {
            color: #555555;
            opacity: 0.7;
        }

        .eye-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            opacity: 0.8;
            font-size: 1.2rem;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 30px;
            margin-top: 30px;
        }

        .register-button {
            padding: 20px 60px;
            background: #E7D614;
            border: 3px solid #000000;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
            border-radius: 50px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: #FFFFFF;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .register-button:hover {
            background: #FFD700;
            transform: translateY(-2px);
            box-shadow: 0px 6px 6px rgba(0, 0, 0, 0.3);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .login-link {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            color: #000000;
        }

        .login-link a {
            color: #3457D7;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 1rem;
            text-align: center;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 2px solid #c62828;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 2px solid #2e7d32;
        }

        @media (max-width: 968px) {
            .form-container {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .header-left h1 {
                font-size: 2.2rem;
            }

            .register-box {
                padding: 40px 30px;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .register-button {
                width: 100%;
            }
        }

        @media (max-width: 640px) {
            .header-left h1 {
                font-size: 1.8rem;
            }

            .register-box {
                padding: 30px 20px;
                border-radius: 40px;
            }

            .form-group label {
                font-size: 1rem;
            }

            .form-group input {
                padding: 15px 18px;
                font-size: 0.95rem;
            }

            .register-button {
                font-size: 1.3rem;
                padding: 18px 40px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-box">
            <div class="header">
                <div class="header-left">
                    <h1>Register an Account</h1>
                </div>
                <div class="header-logos">
                    <img src="csg logo.png" alt="CSG Logo" class="csg-logo">
                    <img src="CCE program logo v2.png" alt="CCE Logo" class="cce-logo">
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-container">
                    <!-- Left Column -->
                    <div class="form-group">
                        <label for="fullname">Full Name <span class="required">*</span></label>
                        <input 
                            type="text" 
                            id="fullname" 
                            name="fullname" 
                            placeholder="Enter your full name"
                            value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Enter your password"
                                required
                            >
                            <span class="eye-icon" onclick="togglePassword('password')">👁️</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                placeholder="Confirm your password"
                                required
                            >
                            <span class="eye-icon" onclick="togglePassword('confirm_password')">👁️</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="username">Username <span class="required">*</span></label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            placeholder="Choose a username"
                            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-actions">
                    <div class="login-link">
                        Already have an account? <a href="login.php">Login</a>
                    </div>
                    <button type="submit" class="register-button">Register</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeIcon = passwordInput.parentElement.querySelector('.eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = '👁️‍🗨️';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = '👁️';
            }
        }
    </script>
</body>
</html>