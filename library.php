<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$stmt = $conn->query("SELECT * FROM audiobooks");
$audiobooks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audiobook Library - Audible Pro</title>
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
        
        .search-filters {
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.8) 0%, rgba(26, 26, 46, 0.8) 100%);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 40px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .search-box {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .search-input {
            flex: 1;
            min-width: 300px;
            padding: 15px 20px;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 16px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 20px rgba(233, 69, 96, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .search-input::placeholder {
            color: #b8b8b8;
        }
        
        .category-filters {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .category-btn {
            padding: 10px 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }
        
        .category-btn:hover,
        .category-btn.active {
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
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
            margin-bottom: 15px;
            font-weight: 400;
        }
        
        .audiobook .category {
            display: inline-block;
            background: rgba(233, 69, 96, 0.2);
            color: #e94560;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 20px;
            border: 1px solid rgba(233, 69, 96, 0.3);
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }
        
        .audiobook button { 
            padding: 12px 20px; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            font-weight: 600;
            font-size: 14px;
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
        
        .listen-btn {
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: #fff;
        }
        
        .save-btn {
            background: linear-gradient(135deg, #2ed573 0%, #1e90ff 100%);
            color: #fff;
        }
        
        .save-btn:hover {
            box-shadow: 0 8px 25px rgba(46, 213, 115, 0.4);
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #b8b8b8;
        }
        
        .no-results i {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) { 
            .audiobook-grid { grid-template-columns: 1fr; }
            .header-content { flex-direction: column; gap: 20px; }
            nav { flex-wrap: wrap; justify-content: center; }
            .container { padding: 20px 15px; }
            .page-header h2 { font-size: 32px; }
            .search-box { flex-direction: column; }
            .search-input { min-width: auto; }
        }
        
        @media (max-width: 480px) {
            .audiobook { padding: 25px; }
            .audiobook img { max-width: 150px; }
            .page-header h2 { font-size: 28px; }
            .search-filters { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-book-open"></i> Audiobook Library</h1>
                <nav>
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <a href="library.php"><i class="fas fa-book-open"></i> Library</a>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="upload.php"><i class="fas fa-upload"></i> Upload</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
        </header>
        
        <div class="container">
            <div class="page-header">
                <h2>Browse Audiobooks</h2>
                <p>Discover thousands of audiobooks across all genres</p>
            </div>
            
            <div class="search-filters">
                <div class="search-box">
                    <input type="text" class="search-input" id="searchInput" placeholder="Search by title, author, or category...">
                </div>
                <div class="category-filters">
                    <button class="category-btn active" data-category="all">All</button>
                    <button class="category-btn" data-category="Fiction">Fiction</button>
                    <button class="category-btn" data-category="Non-Fiction">Non-Fiction</button>
                    <button class="category-btn" data-category="Self-Development">Self-Development</button>
                </div>
            </div>
            
            <div class="audiobook-grid" id="audiobookGrid">
                <?php foreach ($audiobooks as $book): ?>
                    <div class="audiobook" data-title="<?php echo strtolower(htmlspecialchars($book['title'])); ?>" data-author="<?php echo strtolower(htmlspecialchars($book['author'])); ?>" data-category="<?php echo htmlspecialchars($book['category']); ?>">
                        <img src="<?php echo htmlspecialchars($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p class="author">by <?php echo htmlspecialchars($book['author']); ?></p>
                        <span class="category"><?php echo htmlspecialchars($book['category']); ?></span>
                        <div class="button-group">
                            <button class="listen-btn" onclick="window.location.href='player.php?id=<?php echo $book['id']; ?>'">
                                <i class="fas fa-play"></i> Listen Now
                            </button>
                            <button class="save-btn" onclick="window.location.href='save-process.php?id=<?php echo $book['id']; ?>'">
                                <i class="fas fa-plus"></i> Save to Library
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="no-results" id="noResults" style="display: none;">
                <i class="fas fa-search"></i>
                <h3>No audiobooks found</h3>
                <p>Try adjusting your search criteria or browse all categories</p>
            </div>
        </div>
    </div>
    
    <script>
        // Search and filter functionality
        const searchInput = document.getElementById('searchInput');
        const categoryBtns = document.querySelectorAll('.category-btn');
        const audiobooks = document.querySelectorAll('.audiobook');
        const noResults = document.getElementById('noResults');
        
        function filterAudiobooks() {
            const searchTerm = searchInput.value.toLowerCase();
            const activeCategory = document.querySelector('.category-btn.active').dataset.category;
            let visibleCount = 0;
            
            audiobooks.forEach(book => {
                const title = book.dataset.title;
                const author = book.dataset.author;
                const category = book.dataset.category;
                
                const matchesSearch = title.includes(searchTerm) || author.includes(searchTerm);
                const matchesCategory = activeCategory === 'all' || category === activeCategory;
                
                if (matchesSearch && matchesCategory) {
                    book.style.display = 'block';
                    visibleCount++;
                } else {
                    book.style.display = 'none';
                }
            });
            
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }
        
        searchInput.addEventListener('input', filterAudiobooks);
        
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                filterAudiobooks();
            });
        });
    </script>
</body>
</html>