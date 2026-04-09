<?php
require_once 'config.php';

// Redirect if already logged in as admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

// Hardcoded admin credentials (in a real application, use a database)
$admin_username = "admin";
$admin_password = "admin123"; // In production, use hashed passwords

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        log_activity("Admin logged in: $username");
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
        log_activity("Failed admin login attempt: $username");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SportsWear</title>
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
            max-width: 420px;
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
        
        .welcome-text {
            text-align: center;
            color: var(--dark);
            margin-bottom: 25px;
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.4;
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
        
        .back-link {
            text-align: center;
            margin-top: 20px;
            color: var(--dark);
            font-size: 14px;
            padding-top: 15px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .back-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding: 2px 4px;
        }
        
        .back-link a:after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        .back-link a:hover:after {
            width: 100%;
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
            <p>Admin Portal</p>
        </div>
        
        <h2>Admin Access</h2>
        <div class="welcome-text">
            Sign in with admin credentials to access the dashboard
        </div>
        
        <?php if ($error): ?>
            <div class="error">
                <span>⚠️</span>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username:</label>
                <div class="input-container">
                    <input type="text" id="username" name="username" 
                           placeholder="Enter admin username" required>
                    <span class="input-icon">👤</span>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" 
                           placeholder="Enter admin password" required>
                    <span class="input-icon">🔑</span>
                </div>
            </div>
            
            <button type="submit" class="btn">Sign In 🚀</button>
        </form>
        
        <div class="back-link">
            <a href="dashboard.php">← Back to Main Site</a>
        </div>
    </div>

    <script>
        // Simple form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            
            form.addEventListener('submit', function(e) {
                const username = document.getElementById('username').value.trim();
                const password = document.getElementById('password').value.trim();
                
                if (!username || !password) {
                    e.preventDefault();
                    alert('Please fill in all fields');
                    return false;
                }
            });
            
            // Add focus effect to inputs
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>