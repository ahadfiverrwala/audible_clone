<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

// Get book details for confirmation
$stmt = $conn->prepare("SELECT a.*, ul.progress FROM audiobooks a JOIN user_library ul ON a.id = ul.audiobook_id WHERE ul.user_id = ? AND a.id = ?");
$stmt->execute([$_SESSION['user_id'], $_GET['id']]);
$book = $stmt->fetch();

if (!$book) {
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $stmt = $conn->prepare("DELETE FROM user_library WHERE user_id = ? AND audiobook_id = ?");
    $stmt->execute([$_SESSION['user_id'], $_GET['id']]);
    
    echo "<script>alert('Book removed from your library successfully!'); window.location.href='dashboard.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remove Book - Audible Pro</title>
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
            background: rgba(255, 71, 87, 0.3);
            border-radius: 50%;
            animation: float 8s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        .delete-container {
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
        
        .delete-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff4757, #ff3742, #ff4757);
            border-radius: 25px 25px 0 0;
        }
        
        .warning-icon {
            font-size: 80px;
            color: #ff4757;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        h2 { 
            margin-bottom: 20px; 
            font-size: 32px; 
            font-weight: 600;
            background: linear-gradient(135deg, #ffffff 0%, #ff4757 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .book-details {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            margin: 25px 0;
            text-align: left;
        }
        
        .book-cover {
            width: 120px;
            height: 120px;
            border-radius: 15px;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .book-title {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .book-author {
            color: #b8b8b8;
            font-size: 16px;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 15px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .progress-label {
            font-size: 14px;
            color: #b8b8b8;
            font-weight: 500;
        }
        
        .progress-value {
            font-size: 16px;
            font-weight: 600;
            color: #ff4757;
        }
        
        .warning-message {
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 15px;
            padding: 20px;
            margin: 25px 0;
            color: #ff6b6b;
            font-weight: 500;
            line-height: 1.6;
        }
        
        .warning-message i {
            color: #ff4757;
            margin-right: 10px;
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
        
        .btn-cancel {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: #fff;
        }
        
        .btn-cancel:hover {
            box-shadow: 0 15px 35px rgba(108, 117, 125, 0.4);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #ff4757 0%, #ff3742 100%);
            color: #fff;
        }
        
        .btn-delete:hover {
            box-shadow: 0 15px 35px rgba(255, 71, 87, 0.4);
        }
        
        .back-link {
            margin-top: 25px;
            color: #b8b8b8;
            font-size: 16px;
            font-weight: 300;
        }
        
        .back-link a { 
            color: #e94560; 
            text-decoration: none; 
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .back-link a:hover { 
            color: #ff6b9d;
            text-decoration: underline; 
        }
        
        @media (max-width: 480px) {
            .delete-container {
                width: 90%;
                padding: 40px 30px;
            }
            
            .warning-icon {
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
    
    <div class="delete-container">
        <div class="warning-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        
        <h2>Remove from Library</h2>
        
        <div class="book-details">
            <img class="book-cover" src="<?php echo htmlspecialchars($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
            <div class="book-title"><?php echo htmlspecialchars($book['title']); ?></div>
            <div class="book-author">by <?php echo htmlspecialchars($book['author']); ?></div>
            
            <div class="progress-info">
                <span class="progress-label">Your Progress:</span>
                <span class="progress-value"><?php echo $book['progress']; ?>%</span>
            </div>
        </div>
        
        <div class="warning-message">
            <i class="fas fa-info-circle"></i>
            Are you sure you want to remove this audiobook from your library? This action cannot be undone, and you'll lose your listening progress.
        </div>
        
        <form method="POST">
            <div class="action-buttons">
                <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php'">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="submit" name="confirm_delete" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Remove Book
                </button>
            </div>
        </form>
        
        <div class="back-link">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>
</body>
</html>