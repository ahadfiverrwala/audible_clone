<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    if ($stmt->execute([$username, $email, $password])) {
        echo "<script>window.location.href='login.php';</script>";
    } else {
        $error = "Registration failed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Audible Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 25%, #16213e 50%, #0f3460 75%, #0f0f23 100%);
            color: #ffffff; 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="0.5" fill="%23ffffff" opacity="0.02"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
            z-index: 1;
        }
        
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        
        .floating-element {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(233, 69, 96, 0.3);
            border-radius: 50%;
            animation: float 8s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        .signup-container {
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.9) 0%, rgba(26, 26, 46, 0.9) 100%);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            width: 500px;
            text-align: center;
            position: relative;
            z-index: 2;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideIn 0.8s ease-out;
        }
        
        @keyframes slideIn {
            0% { transform: translateY(50px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        
        .signup-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e94560, #ff6b9d, #e94560);
            border-radius: 25px 25px 0 0;
        }
        
        .logo {
            margin-bottom: 30px;
        }
        
        .logo i {
            font-size: 60px;
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            display: block;
        }
        
        .logo h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff 0%, #e94560 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }
        
        .logo p {
            color: #b8b8b8;
            font-size: 16px;
            font-weight: 300;
        }
        
        h2 { 
            margin-bottom: 30px; 
            font-size: 32px; 
            font-weight: 600;
            background: linear-gradient(135deg, #ffffff 0%, #e94560 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #b8b8b8;
            font-size: 18px;
            transition: color 0.3s ease;
        }
        
        .form-group input {
            width: 100%;
            padding: 18px 20px 18px 50px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 16px;
            font-weight: 400;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 25px rgba(233, 69, 96, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .form-group input:focus + i {
            color: #e94560;
        }
        
        .form-group input::placeholder {
            color: #b8b8b8;
            font-weight: 300;
        }
        
        button { 
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: #fff; 
            padding: 18px 30px; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            width: 100%;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-bottom: 25px;
        }
        
        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        button:hover::before {
            left: 100%;
        }
        
        button:hover { 
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(233, 69, 96, 0.4);
        }
        
        .error { 
            color: #ff6b6b; 
            background: rgba(255, 107, 107, 0.1);
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 107, 107, 0.3);
            font-weight: 500;
        }
        
        .login-link {
            color: #b8b8b8;
            font-size: 16px;
            font-weight: 300;
        }
        
        .login-link a { 
            color: #e94560; 
            text-decoration: none; 
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-link a:hover { 
            color: #ff6b9d;
            text-decoration: underline; 
        }
        
        .benefits {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .benefit {
            text-align: center;
            color: #b8b8b8;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .benefit i {
            font-size: 24px;
            color: #e94560;
            margin-bottom: 8px;
            display: block;
        }
        
        .benefit span {
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .benefit p {
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.8;
        }
        
        @media (max-width: 480px) {
            .signup-container {
                width: 90%;
                padding: 40px 30px;
            }
            
            .logo i {
                font-size: 50px;
            }
            
            .logo h1 {
                font-size: 24px;
            }
            
            h2 {
                font-size: 28px;
            }
            
            .benefits {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <?php for($i = 0; $i < 15; $i++): ?>
            <div class="floating-element" style="left: <?php echo rand(0, 100); ?>%; animation-delay: <?php echo rand(0, 8); ?>s;"></div>
        <?php endfor; ?>
    </div>
    
    <div class="signup-container">
        <div class="logo">
            <i class="fas fa-headphones"></i>
            <h1>Audible Pro</h1>
            <p>Join the Premium Experience</p>
        </div>
        
        <h2>Create Account</h2>
        
        <?php if (isset($error)) echo "<div class='error'><i class='fas fa-exclamation-triangle'></i> $error</div>"; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Choose a username" required>
                <i class="fas fa-user"></i>
            </div>
            
            <div class="form-group">
                <input type="email" name="email" placeholder="Enter your email" required>
                <i class="fas fa-envelope"></i>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Create a password" required>
                <i class="fas fa-lock"></i>
            </div>
            
            <button type="submit">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <p class="login-link">Already have an account? <a href="login.php">Sign In</a></p>
        
        <div class="benefits">
            <div class="benefit">
                <i class="fas fa-infinity"></i>
                <span>Unlimited</span>
                <p>Access to all audiobooks</p>
            </div>
            <div class="benefit">
                <i class="fas fa-mobile-alt"></i>
                <span>Mobile</span>
                <p>Listen anywhere, anytime</p>
            </div>
            <div class="benefit">
                <i class="fas fa-shield-alt"></i>
                <span>Secure</span>
                <p>Your data is protected</p>
            </div>
            <div class="benefit">
                <i class="fas fa-star"></i>
                <span>Premium</span>
                <p>High-quality narration</p>
            </div>
        </div>
    </div>
</body>
</html>