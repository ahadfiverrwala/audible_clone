<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM audiobooks WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        echo "<script>window.location.href='library.php';</script>";
        exit;
    }

    $stmt = $conn->prepare("SELECT progress FROM user_library WHERE user_id = ? AND audiobook_id = ?");
    $stmt->execute([$_SESSION['user_id'], $_GET['id']]);
    $progress = $stmt->fetchColumn() ?: 0;
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo "<script>alert('An error occurred. Please try again later.'); window.location.href='library.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listen - <?php echo htmlspecialchars($book['title']); ?> | Audible Pro</title>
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
            font-size: 28px; 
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
            max-width: 1000px; 
            margin: 0 auto; 
            padding: 40px 30px; 
        }
        
        .player-container { 
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.8) 0%, rgba(26, 26, 46, 0.8) 100%);
            padding: 40px; 
            border-radius: 25px; 
            text-align: center;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .player-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e94560, #ff6b9d, #e94560);
            border-radius: 25px 25px 0 0;
        }
        
        .book-info {
            margin-bottom: 40px;
        }
        
        .book-cover {
            max-width: 250px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            margin: 0 auto 25px;
            transition: transform 0.3s ease;
        }
        
        .book-cover:hover {
            transform: scale(1.05);
        }
        
        .book-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #ffffff 0%, #e94560 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .book-author {
            font-size: 18px;
            color: #b8b8b8;
            margin-bottom: 20px;
            font-weight: 400;
        }
        
        .book-category {
            display: inline-block;
            background: rgba(233, 69, 96, 0.2);
            color: #e94560;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(233, 69, 96, 0.3);
            margin-bottom: 30px;
        }
        
        .audio-player {
            margin: 30px 0;
            position: relative;
        }
        
        .audio-player audio {
            width: 100%;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .audio-player audio::-webkit-media-controls-panel {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .controls-section {
            margin: 40px 0;
        }
        
        .controls-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ffffff;
        }
        
        .controls-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .control-btn { 
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: #fff; 
            padding: 15px 20px; 
            border: none; 
            border-radius: 20px; 
            cursor: pointer; 
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .control-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .control-btn:hover::before {
            left: 100%;
        }
        
        .control-btn:hover { 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
        }
        
        .control-btn i {
            margin-right: 8px;
        }
        
        .speed-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .speed-btn {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 12px 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .speed-btn:hover,
        .speed-btn.active {
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
        }
        
        .progress-section {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 30px;
        }
        
        .progress-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #ffffff;
        }
        
        .progress-bar {
            width: 100%;
            height: 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            overflow: hidden;
            position: relative;
            margin-bottom: 15px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #e94560, #ff6b9d);
            border-radius: 6px;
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
            font-size: 18px;
            font-weight: 600;
            color: #e94560;
            text-align: center;
        }
        
        .time-info {
            display: flex;
            justify-content: space-between;
            color: #b8b8b8;
            font-size: 14px;
            margin-top: 10px;
        }
        
        @media (max-width: 768px) { 
            .header-content { flex-direction: column; gap: 20px; }
            nav { flex-wrap: wrap; justify-content: center; }
            .container { padding: 20px 15px; }
            .player-container { padding: 30px 20px; }
            .book-title { font-size: 24px; }
            .controls-grid { grid-template-columns: repeat(2, 1fr); }
            .speed-controls { flex-wrap: wrap; }
        }
        
        @media (max-width: 480px) {
            .book-cover { max-width: 200px; }
            .book-title { font-size: 20px; }
            .controls-grid { grid-template-columns: 1fr; }
            .speed-controls { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-play-circle"></i> <?php echo htmlspecialchars($book['title']); ?></h1>
                <nav>
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <a href="library.php"><i class="fas fa-book-open"></i> Library</a>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
        </header>
        
        <div class="container">
            <div class="player-container">
                <div class="book-info">
                    <img class="book-cover" src="<?php echo htmlspecialchars($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                    <h2 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h2>
                    <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                    <span class="book-category"><?php echo htmlspecialchars($book['category']); ?></span>
                </div>
                
                <div class="audio-player">
                    <audio id="audio" src="<?php echo htmlspecialchars($book['audio_file']); ?>" controls></audio>
                </div>
                
                <div class="controls-section">
                    <h3 class="controls-title">Playback Controls</h3>
                    
                    <div class="speed-controls">
                        <button class="speed-btn" onclick="changeSpeed(0.75)">0.75x</button>
                        <button class="speed-btn active" onclick="changeSpeed(1)">1x</button>
                        <button class="speed-btn" onclick="changeSpeed(1.25)">1.25x</button>
                        <button class="speed-btn" onclick="changeSpeed(1.5)">1.5x</button>
                        <button class="speed-btn" onclick="changeSpeed(2)">2x</button>
                    </div>
                    
                    <div class="controls-grid">
                        <button class="control-btn" onclick="rewind()">
                            <i class="fas fa-backward"></i> Rewind 10s
                        </button>
                        <button class="control-btn" onclick="forward()">
                            <i class="fas fa-forward"></i> Forward 10s
                        </button>
                        <button class="control-btn" onclick="skipToStart()">
                            <i class="fas fa-step-backward"></i> Start
                        </button>
                        <button class="control-btn" onclick="skipToEnd()">
                            <i class="fas fa-step-forward"></i> End
                        </button>
                    </div>
                </div>
                
                <div class="progress-section">
                    <h3 class="progress-title">Listening Progress</h3>
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressBar" style="width: <?php echo $progress; ?>%"></div>
                    </div>
                    <div class="progress-text" id="progressText"><?php echo $progress; ?>% Complete</div>
                    <div class="time-info">
                        <span id="currentTime">0:00</span>
                        <span id="totalTime">0:00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const audio = document.getElementById('audio');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const currentTimeSpan = document.getElementById('currentTime');
        const totalTimeSpan = document.getElementById('totalTime');
        
        // Set initial progress
        audio.currentTime = (<?php echo $progress; ?> / 100) * audio.duration || 0;
        
        // Update progress and time
        audio.ontimeupdate = () => {
            if (!audio.duration) return;
            
            const progress = (audio.currentTime / audio.duration) * 100;
            progressBar.style.width = progress + '%';
            progressText.textContent = Math.floor(progress) + '% Complete';
            
            // Update time display
            currentTimeSpan.textContent = formatTime(audio.currentTime);
            totalTimeSpan.textContent = formatTime(audio.duration);
            
            // Save progress every 5 seconds
            if (Math.floor(progress) % 5 === 0) {
                saveProgress(Math.floor(progress));
            }
        };
        
        // Format time in MM:SS
        function formatTime(seconds) {
            if (isNaN(seconds)) return '0:00';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }
        
        // Save progress to database
        function saveProgress(progress) {
            fetch(`save-process.php?id=<?php echo $_GET['id']; ?>&progress=${progress}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            }).catch(error => console.error('Error saving progress:', error));
        }
        
        // Control functions
        function changeSpeed(speed) {
            audio.playbackRate = speed;
            
            // Update active button
            document.querySelectorAll('.speed-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }
        
        function rewind() {
            audio.currentTime = Math.max(0, audio.currentTime - 10);
        }
        
        function forward() {
            audio.currentTime = Math.min(audio.duration, audio.currentTime + 10);
        }
        
        function skipToStart() {
            audio.currentTime = 0;
        }
        
        function skipToEnd() {
            audio.currentTime = audio.duration;
        }
        
        // Initialize time display
        audio.onloadedmetadata = () => {
            totalTimeSpan.textContent = formatTime(audio.duration);
        };
    </script>
</body>
</html>