<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } elseif (strlen($username) < 2) {
        $error = "Name must be at least 2 characters long";
    } elseif (!validate_email($email)) {
        $error = "Please enter a valid email address";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long";
    } else {
        // Read existing users
        $users_data = file_get_contents(USERS_FILE);
        $users = json_decode($users_data, true);
        
        if ($users === null) {
            $users = [];
        }
        
        // Check if email already exists (username can be duplicate)
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $error = "Email already registered";
                break;
            }
        }
        
        if (!$error) {
            // Add new user
            $users[] = [
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Save users
            if (file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = "Registration successful! You can now login.";
                log_activity("New user registered: $username ($email)");
                
                // Clear form
                $_POST = array();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sports Wear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff6b6b;
            --secondary: #4ecdc4;
            --accent: #ffd166;
            --dark: #1a1a2e;
            --light: #f7f7f7;
            --success: #06d6a0;
            --error: #ef476f;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="200" viewBox="0 0 400 200"><rect width="400" height="200" fill="%23184d1e"/><rect x="0" y="0" width="400" height="200" fill="none" stroke="%23ffffff" stroke-width="4"/><circle cx="200" cy="100" r="40" fill="none" stroke="%23ffffff" stroke-width="4"/><line x1="200" y1="0" x2="200" y2="200" stroke="%23ffffff" stroke-width="4"/><rect x="0" y="60" width="40" height="80" fill="none" stroke="%23ffffff" stroke-width="4"/><rect x="360" y="60" width="40" height="80" fill="none" stroke="%23ffffff" stroke-width="4"/></svg>');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: var(--dark);
            overflow: auto;
            position: relative;
        }
        
        .container {
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 10;
            animation: fadeIn 0.8s ease;
            margin: 20px 0;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .logo h1 {
            font-size: 36px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }
        
        .logo p {
            color: var(--dark);
            font-size: 14px;
            opacity: 0.8;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--dark);
            font-size: 24px;
            position: relative;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 2px;
        }
        
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--dark);
            font-size: 13px;
        }
        
        .input-container {
            position: relative;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }
        
        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.2);
            transform: translateY(-2px);
        }
        
        .input-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark);
            opacity: 0.5;
            font-size: 14px;
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .error {
            background: rgba(239, 71, 111, 0.1);
            color: var(--error);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid var(--error);
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.5s ease;
            font-size: 14px;
        }
        
        .success {
            background: rgba(6, 214, 160, 0.1);
            color: var(--success);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid var(--success);
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.5s ease;
            font-size: 14px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: var(--dark);
            font-size: 14px;
            padding-top: 15px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding: 2px 4px;
        }
        
        .login-link a:after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        .login-link a:hover:after {
            width: 100%;
        }
        
        .password-strength {
            margin-top: 6px;
            height: 5px;
            border-radius: 3px;
            background: #e1e5e9;
            overflow: hidden;
        }
        
        .strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 3px;
        }
        
        
        /* Bouncing Balls */
        .basketball {
            position: fixed;
            right: 30px;
            font-size: 50px;
            animation: bounceBasketball 2s infinite ease-in-out;
            z-index: 5;
        }
        
        .volleyball {
            position: fixed;
            left: 30px;
            font-size: 50px;
            animation: bounceVolleyball 2.2s infinite ease-in-out;
            z-index: 5;
        }
        
        @keyframes bounceBasketball {
            0%, 100% { 
                transform: translateY(0) rotate(0deg);
                bottom: 80px;
            }
            50% { 
                transform: translateY(-120px) rotate(180deg);
                bottom: 200px;
            }
        }
        
        @keyframes bounceVolleyball {
            0%, 100% { 
                transform: translateY(0) rotate(0deg);
                bottom: 100px;
            }
            50% { 
                transform: translateY(-100px) rotate(-180deg);
                bottom: 200px;
            }
        }
        
        @keyframes slideIn {
            from { transform: translateY(-15px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }
            
            .container {
                padding: 30px 20px;
                margin: 10px 0;
            }
            
            .feature-list {
                flex-direction: column;
                gap: 12px;
                margin: 15px 0;
            }
            
            .basketball, .volleyball {
                font-size: 35px;
            }
            
            .basketball {
                right: 15px;
            }
            
            .volleyball {
                left: 15px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }
            
            .logo h1 {
                font-size: 32px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .basketball, .volleyball {
                font-size: 30px;
            }
        }

        /* Ensure the page is scrollable if content overflows */
        html, body {
            height: 100%;
        }
    </style>
</head>
<body>
    <!-- Bouncing Balls -->
    <div class="basketball">🏀</div>
    <div class="volleyball">🏐</div>
    
    <div class="container">
        <div class="logo">
            <h1>⚡ SportsWear</h1>
            <p>Elevate Your Performance</p>
        </div>
        
        <h2>Create Your Account</h2>
        
        <?php if ($error): ?>
            <div class="error">
                <span>⚠️</span>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success">
                <span>✅</span>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Full Name:</label>
                <div class="input-container">
                    <input type="text" id="username" name="username" 
                           placeholder="Enter your full name" 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                           required>
                    <span class="input-icon">👤</span>
                </div>
            
            <div class="form-group">
                <label for="email">Email Address:</label>
                <div class="input-container">
                    <input type="email" id="email" name="email" 
                           placeholder="Enter your email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                           required>
                    <span class="input-icon">📧</span>
                </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" 
                           placeholder="Enter your password (min 6 characters)" 
                           required
                           oninput="updatePasswordStrength(this.value)">
                    <span class="input-icon">🔒</span>
                </div>
                <div class="password-strength">
                    <div class="strength-bar" id="passwordStrength"></div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <div class="input-container">
                    <input type="password" id="confirm_password" name="confirm_password" 
                           placeholder="Confirm your password" required>
                    <span class="input-icon">✅</span>
                </div>
            </div>
            
            <button type="submit" class="btn">Create Account 🚀</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Sign In Here</a>
        </div>
    </div>

    <script>
        // Password strength indicator
        function updatePasswordStrength(password) {
            const strengthBar = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 6) strength += 25;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
            if (password.match(/\d/)) strength += 25;
            if (password.match(/[^a-zA-Z\d]/)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.style.background = '#ef476f';
            } else if (strength < 75) {
                strengthBar.style.background = '#ffd166';
            } else {
                strengthBar.style.background = '#06d6a0';
            }
        }
    </script>
</body>
</html>