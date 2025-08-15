<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$stmt = $conn->query("SELECT * FROM audiobooks LIMIT 6");
$audiobooks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audible Pro - Premium Audiobooks</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            font-size: 36px; 
            font-weight: 800;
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
        
        .hero-section {
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.9) 0%, rgba(26, 26, 46, 0.9) 100%);
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            pointer-events: none;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 30px;
            position: relative;
            z-index: 2;
        }
        
        .hero-section h2 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #ffffff 0%, #e94560 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-section p {
            font-size: 20px;
            color: #b8b8b8;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 40px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #e94560;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #b8b8b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
            padding: 60px 30px; 
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-header h3 {
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #ffffff 0%, #e94560 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-header p {
            font-size: 18px;
            color: #b8b8b8;
            font-weight: 300;
        }
        
        .audiobook-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); 
            gap: 30px; 
        }
        
        .audiobook { 
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.8) 0%, rgba(26, 26, 46, 0.8) 100%);
            padding: 30px; 
            border-radius: 20px; 
            text-align: center;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .audiobook::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #e94560, #ff6b9d, #e94560);
        }
        
        .audiobook:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: rgba(233, 69, 96, 0.3);
        }
        
        .audiobook img { 
            max-width: 200px; 
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        
        .audiobook:hover img {
            transform: scale(1.05);
        }
        
        .audiobook h3 { 
            font-size: 22px; 
            margin: 15px 0; 
            font-weight: 600;
            color: #ffffff;
        }
        
        .audiobook .author {
            color: #b8b8b8;
            font-size: 16px;
            margin-bottom: 20px;
            font-weight: 400;
        }
        
        .audiobook button { 
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: #fff; 
            padding: 15px 30px; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            width: 100%;
        }
        
        .audiobook button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .audiobook button:hover::before {
            left: 100%;
        }
        
        .audiobook button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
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
            width: 4px;
            height: 4px;
            background: rgba(233, 69, 96, 0.3);
            border-radius: 50%;
            animation: float 6s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        @media (max-width: 768px) { 
            .audiobook-grid { grid-template-columns: 1fr; }
            .header-content { flex-direction: column; gap: 20px; }
            nav { flex-wrap: wrap; justify-content: center; }
            .container { padding: 40px 20px; }
            .hero-section h2 { font-size: 36px; }
            .hero-stats { flex-direction: column; gap: 20px; }
        }
        
        @media (max-width: 480px) {
            .audiobook { padding: 25px; }
            .audiobook img { max-width: 150px; }
            .hero-section h2 { font-size: 28px; }
            .section-header h3 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-headphones"></i> Audible Pro</h1>
                <nav>
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <a href="library.php"><i class="fas fa-book-open"></i> Library</a>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
        </header>
        
        <section class="hero-section">
            <div class="hero-content">
                <h2>Discover Your Next Great Story</h2>
                <p>Immerse yourself in premium audiobooks narrated by world-class voice actors. From bestsellers to hidden gems, your next adventure awaits.</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Audiobooks</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Authors</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Access</div>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="container">
            <div class="section-header">
                <h3>Featured Audiobooks</h3>
                <p>Curated selection of our most popular titles</p>
            </div>
            
            <div class="audiobook-grid">
                <?php foreach ($audiobooks as $book): ?>
                    <div class="audiobook">
                        <img src="<?php echo htmlspecialchars($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p class="author">by <?php echo htmlspecialchars($book['author']); ?></p>
                        <button onclick="window.location.href='player.php?id=<?php echo $book['id']; ?>'">
                            <i class="fas fa-play"></i> Listen Now
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="floating-elements">
            <?php for($i = 0; $i < 20; $i++): ?>
                <div class="floating-element" style="left: <?php echo rand(0, 100); ?>%; animation-delay: <?php echo rand(0, 6); ?>s;"></div>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>