<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$stmt = $conn->prepare("SELECT a.*, ul.progress FROM audiobooks a JOIN user_library ul ON a.id = ul.audiobook_id WHERE ul.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$library = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Dashboard - Audible Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 25%, #16213e 50%, #0f3460 75%, #0f0f23 100%);
            color: #ffffff; 
            min-height: 100vh;
            position: relative;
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
        
        .content-wrapper {
            position: relative;
            z-index: 2;
        }
        
        header { 
            background: linear-gradient(135deg, #0f3460 0%, #1a1a2e 100%);
            padding: 25px 0;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        header h1 { 
            margin: 0; 
            font-size: 32px; 
            font-weight: 700;
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(233, 69, 96, 0.3);
        }
        
        nav { display: flex; gap: 30px; }
        
        nav a { 
            color: #ffffff; 
            text-decoration: none; 
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(233, 69, 96, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        nav a:hover::before {
            left: 100%;
        }
        
        nav a:hover { 
            background: rgba(233, 69, 96, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.3);
        }
        
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
            padding: 40px 30px; 
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-header h2 {
            font-size: 42px;
            font-weight: 600;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #ffffff 0%, #e94560 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-header p {
            font-size: 18px;
            color: #b8b8b8;
            font-weight: 300;
        }
        
        .library-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
            gap: 30px; 
        }
        
        .book { 
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.8) 0%, rgba(26, 26, 46, 0.8) 100%);
            padding: 25px; 
            border-radius: 20px; 
            text-align: center;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .book::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #e94560, #ff6b9d, #e94560);
        }
        
        .book:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: rgba(233, 69, 96, 0.3);
        }
        
        .book img { 
            max-width: 200px; 
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        
        .book:hover img {
            transform: scale(1.05);
        }
        
        .book h3 { 
            font-size: 20px; 
            margin: 15px 0; 
            font-weight: 600;
            color: #ffffff;
        }
        
        .progress-container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
        }
        
        .progress-label {
            font-size: 14px;
            color: #b8b8b8;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #e94560, #ff6b9d);
            border-radius: 4px;
            transition: width 0.3s ease;
            position: relative;
        }
        
        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: progressShine 2s infinite;
        }
        
        @keyframes progressShine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .progress-text {
            font-size: 16px;
            font-weight: 600;
            color: #e94560;
            margin-top: 8px;
        }
        
        .book button { 
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: #fff; 
            padding: 12px 25px; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            margin: 8px; 
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .book button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .book button:hover::before {
            left: 100%;
        }
        
        .book button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
        }
        
        .book .remove-btn {
            background: linear-gradient(135deg, #ff4757 0%, #ff3742 100%);
        }
        
        .book .remove-btn:hover {
            box-shadow: 0 8px 25px rgba(255, 71, 87, 0.4);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 80px;
            color: #e94560;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 24px;
            color: #b8b8b8;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #888;
            margin-bottom: 30px;
        }
        
        .empty-state a {
            display: inline-block;
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .empty-state a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
        }
        
        @media (max-width: 768px) { 
            .library-grid { grid-template-columns: 1fr; }
            .header-content { flex-direction: column; gap: 20px; }
            nav { flex-wrap: wrap; justify-content: center; }
            .container { padding: 20px 15px; }
            .page-header h2 { font-size: 32px; }
        }
        
        @media (max-width: 480px) {
            .book { padding: 20px; }
            .book img { max-width: 150px; }
            .page-header h2 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-headphones"></i> Premium Dashboard</h1>
                <nav>
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <a href="library.php"><i class="fas fa-book-open"></i> Library</a>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
        </header>
        
        <div class="container">
            <div class="page-header">
                <h2>Your Personal Library</h2>
                <p>Track your progress and manage your audiobook collection</p>
            </div>
            
            <?php if (empty($library)): ?>
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <h3>Your library is empty</h3>
                    <p>Start building your audiobook collection by exploring our library</p>
                    <a href="library.php"><i class="fas fa-plus"></i> Browse Audiobooks</a>
                </div>
            <?php else: ?>
                <div class="library-grid">
                    <?php foreach ($library as $book): ?>
                        <div class="book">
                            <img src="<?php echo htmlspecialchars($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                            <div class="progress-container">
                                <div class="progress-label">Listening Progress</div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $book['progress']; ?>%"></div>
                                </div>
                                <div class="progress-text"><?php echo $book['progress']; ?>% Complete</div>
                            </div>
                            <button onclick="window.location.href='player.php?id=<?php echo $book['id']; ?>'">
                                <i class="fas fa-play"></i> Continue Listening
                            </button>
                            <button class="remove-btn" onclick="if(confirm('Remove this book from your library?')) window.location.href='delete-book.php?id=<?php echo $book['id']; ?>'">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>