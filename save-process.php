<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$audiobook_id = $_GET['id'];
$progress = isset($_GET['progress']) ? $_GET['progress'] : 0;

try {
    $stmt = $conn->prepare("INSERT INTO user_library (user_id, audiobook_id, progress) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE progress = ?");
    $stmt->execute([$user_id, $audiobook_id, $progress, $progress]);
    
    if (!isset($_GET['progress'])) {
        // This is a manual save (not progress update)
        $success = true;
    } else {
        // This is a progress update, return JSON for AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'progress' => $progress]);
        exit;
    }
} catch (Exception $e) {
    if (!isset($_GET['progress'])) {
        $error = "Failed to save audiobook to library.";
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

// Only show HTML if this is not a progress update
if (!isset($_GET['progress'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save to Library - Audible Pro</title>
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
            background: rgba(46, 213, 115, 0.3);
            border-radius: 50%;
            animation: float 8s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        .save-container {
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
        
        .save-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2ed573, #1e90ff, #2ed573);
            border-radius: 25px 25px 0 0;
        }
        
        .status-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 1s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }
        
        .success-icon {
            color: #2ed573;
        }
        
        .error-icon {
            color: #ff4757;
        }
        
        h2 { 
            margin-bottom: 20px; 
            font-size: 32px; 
            font-weight: 600;
            background: linear-gradient(135deg, #ffffff 0%, #2ed573 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .error h2 {
            background: linear-gradient(135deg, #ffffff 0%, #ff4757 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .message {
            font-size: 18px;
            color: #b8b8b8;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-width: 150px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover { 
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2ed573 0%, #1e90ff 100%);
            color: #fff;
        }
        
        .btn-primary:hover {
            box-shadow: 0 15px 35px rgba(46, 213, 115, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: #fff;
        }
        
        .btn-secondary:hover {
            box-shadow: 0 15px 35px rgba(108, 117, 125, 0.4);
        }
        
        .auto-redirect {
            margin-top: 25px;
            color: #b8b8b8;
            font-size: 14px;
            font-weight: 300;
        }
        
        .countdown {
            color: #2ed573;
            font-weight: 600;
        }
        
        @media (max-width: 480px) {
            .save-container {
                width: 90%;
                padding: 40px 30px;
            }
            
            .status-icon {
                font-size: 60px;
            }
            
            h2 {
                font-size: 28px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <?php for($i = 0; $i < 12; $i++): ?>
            <div class="floating-element" style="left: <?php echo rand(0, 100); ?>%; animation-delay: <?php echo rand(0, 8); ?>s;"></div>
        <?php endfor; ?>
    </div>
    
    <div class="save-container <?php echo isset($error) ? 'error' : ''; ?>">
        <div class="status-icon <?php echo isset($error) ? 'error-icon' : 'success-icon'; ?>">
            <i class="fas <?php echo isset($error) ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?>"></i>
        </div>
        
        <h2><?php echo isset($error) ? 'Save Failed' : 'Successfully Saved!'; ?></h2>
        
        <div class="message">
            <?php if (isset($error)): ?>
                <?php echo $error; ?>
            <?php else: ?>
                The audiobook has been added to your personal library. You can now access it from your dashboard and continue listening from where you left off.
            <?php endif; ?>
        </div>
        
        <div class="action-buttons">
            <?php if (isset($error)): ?>
                <a href="library.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Library
                </a>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-tachometer-alt"></i> View My Library
                </a>
                <a href="library.php" class="btn btn-secondary">
                    <i class="fas fa-book-open"></i> Browse More
                </a>
            <?php endif; ?>
        </div>
        
        <div class="auto-redirect">
            <span class="countdown" id="countdown">5</span> seconds until automatic redirect to dashboard...
        </div>
    </div>
    
    <script>
        // Auto-redirect countdown
        let countdown = 5;
        const countdownElement = document.getElementById('countdown');
        
        const timer = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(timer);
                window.location.href = 'dashboard.php';
            }
        }, 1000);
    </script>
</body>
</html>
<?php
}
?>