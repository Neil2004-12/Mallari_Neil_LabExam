<?php
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($username)) {
        $error = 'Username is required';
    } elseif (empty($password)) {
        $error = 'Password is required';
    } else {
        // Successful validation
        $_SESSION['username'] = $username;
        $success = 'Login Successful! Welcome, ' . htmlspecialchars($username);
        // Uncomment to redirect: header('Location: dashboard.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCE-CSG Login</title>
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
            background-size: 130%;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            position: relative;
            overflow-x: hidden;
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
            display: flex;
            width: 100%;
            max-width: 1800px;
            margin: auto;
            padding: 40px 40px;
            position: relative;
            z-index: 1;
            gap: 60px;
            align-items: center;
        }

        .left-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
        }

        .logos-bottom {
            display: flex;
            gap: 40px;
            align-items: center;
            margin-top: 60px;
        }

        .logo-placeholder {
            width: 150px;
            height: 150px;
            background: transparent;
            border: none;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }

        .welcome-title {
            font-weight: 800;
            font-size: 4.5rem;
            line-height: 1.1;
            letter-spacing: -0.017em;
            color: #503D0A;
            margin-bottom: 40px;
        }

        .welcome-description {
            font-weight: 600;
            font-size: 1.3rem;
            line-height: 1.6;
            text-align: justify;
            letter-spacing: 0.01em;
            color: #4D4B23;
        }

        .right-section {
            flex: 0 0 550px;
            display: flex;
            align-items: center;
        }

        .login-box {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.8) 21.63%, #FCE95B 42.31%, #F9EE9C 77.88%, #F5F5F5 92.31%);
            border: 6px solid #000000;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25),
                        0px 4px 4px rgba(0, 0, 0, 0.25),
                        0px 4px 4px rgba(0, 0, 0, 0.25),
                        0px 4px 4px rgba(0, 0, 0, 0.25);
            border-radius: 60px;
            padding: 60px 50px;
            width: 100%;
        }

        .header-logos {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .csg-logo {
            width: 80px;
            height: 80px;
            background: transparent;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        .header-title {
            font-weight: 800;
            font-size: 1.8rem;
            line-height: 1.2;
            letter-spacing: -0.017em;
            color: #FDB90B;
            text-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            font-size: 1rem;
            margin-bottom: 8px;
            color: #000;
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

        .forgot-password {
            text-align: right;
            margin-top: 10px;
            margin-bottom: 25px;
        }

        .forgot-password a {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: underline;
            color: #3457D7;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #2040B0;
        }

        .login-button {
            width: 100%;
            padding: 20px;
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
            margin-bottom: 20px;
        }

        .login-button:hover {
            background: #FFD700;
            transform: translateY(-2px);
            box-shadow: 0px 6px 6px rgba(0, 0, 0, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .register-link {
            text-align: center;
            font-weight: 500;
            font-size: 0.95rem;
            color: #000000;
        }

        .register-link a {
            color: #3457D7;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            font-size: 0.95rem;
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

        @media (max-width: 1024px) {
            .container {
                flex-direction: column;
                gap: 40px;
            }

            .right-section {
                flex: 1;
            }

            .welcome-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .login-box {
                padding: 30px 25px;
            }

            .welcome-title {
                font-size: 2rem;
            }

            .header-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <h1 class="welcome-title">Welcome to College of Computing Education - College Student Government!</h1>
            <p class="welcome-description">
                The College of Computing Education maintains its reputation as one of the best computer schools in the region through its PACUCOA Level III accredited programs as well as being a certified Center of Development. The college is composed of highly qualified faculty members who are skilled and equipped with the updated skills in different fields of computer studies. The Computer Science and Information Technology program of the college is granted Center of Development (COD) status by CHED. It has forged collaborations with Apple, Google, Microsoft and IBM.
                <br><br>
                <strong>Programs:</strong><br>
                • Bachelor of Science in Information Technology<br>
                • Bachelor of Science in Computer Science<br>
                • Bachelor of Science in Information Systems<br>
                • Bachelor of Library and Information Science<br>
                • Bachelor of Science in Entertainment and Multimedia Computing – Digital Animation<br>
                • Bachelor of Science in Entertainment and Multimedia Computing – Game Development<br>
                • Bachelor of Multimedia Arts
            </p>
            <div class="logos-bottom">
                <div class="logo-placeholder">
                    <img src="UM name & logo (1).png" alt="UM Logo" style="width: 120%; height: 100%; object-fit: cover; border-radius: 8px;">
                </div>
                <div class="logo-placeholder">
                    <img src="OSA logo v1.png" alt="OSA Logo" style="width: 130%; height: 100%; object-fit: cover; border-radius: 8px;">
                </div>
                <div class="logo-placeholder">
                    <img src="CCE program logo v2.png" alt="CCE Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="login-box">
                <div class="header-logos">
                    <div class="csg-logo">
                        <img src="csg logo.png" alt="CSG Logo" style="width: 180%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                    <h2 class="header-title">University of Mindanao - College of Computing Education CSG</h2>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Username"
                            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                required
                            >
                            <span class="eye-icon" onclick="togglePassword()">👁️</span>
                        </div>
                    </div>

                    <div class="forgot-password">
                        <a href="#">Forgot your password?</a>
                    </div>

                    <button type="submit" class="login-button">Login</button>

                    <div class="register-link">
                        Don't have an account? <a href="registration.php">Register now</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.querySelector('.eye-icon');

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
