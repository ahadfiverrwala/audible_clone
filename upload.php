<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $cover_image = 'uploads/' . basename($_FILES['cover_image']['name']);
    $audio_file = 'uploads/' . basename($_FILES['audio_file']['name']);

    move_uploaded_file($_FILES['cover_image']['tmp_name'], $cover_image);
    move_uploaded_file($_FILES['audio_file']['tmp_name'], $audio_file);

    $stmt = $conn->prepare("INSERT INTO audiobooks (title, author, category, description, cover_image, audio_file) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $author, $category, $description, $cover_image, $audio_file])) {
        echo "<script>window.location.href='library.php';</script>";
    } else {
        $error = "Upload failed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Audiobook - Audible Pro</title>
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
            max-width: 800px; 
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
        
        .upload-form { 
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.8) 0%, rgba(26, 26, 46, 0.8) 100%);
            padding: 40px; 
            border-radius: 25px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .upload-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e94560, #ff6b9d, #e94560);
            border-radius: 25px 25px 0 0;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h3 i {
            color: #e94560;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #b8b8b8;
            font-size: 14px;
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea { 
            width: 100%; 
            padding: 15px 20px; 
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 16px;
            font-weight: 400;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 25px rgba(233, 69, 96, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #b8b8b8;
            font-weight: 300;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .file-upload {
            position: relative;
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
            cursor: pointer;
        }
        
        .file-upload:hover {
            border-color: #e94560;
            background: rgba(233, 69, 96, 0.1);
        }
        
        .file-upload.dragover {
            border-color: #e94560;
            background: rgba(233, 69, 96, 0.2);
            transform: scale(1.02);
        }
        
        .file-upload i {
            font-size: 48px;
            color: #e94560;
            margin-bottom: 15px;
            display: block;
        }
        
        .file-upload h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #ffffff;
        }
        
        .file-upload p {
            color: #b8b8b8;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .file-upload input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .file-info {
            background: rgba(233, 69, 96, 0.1);
            border: 1px solid rgba(233, 69, 96, 0.3);
            border-radius: 15px;
            padding: 15px;
            margin-top: 15px;
            display: none;
        }
        
        .file-info.show {
            display: block;
        }
        
        .file-info i {
            color: #e94560;
            margin-right: 8px;
        }
        
        .submit-section {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        button { 
            background: linear-gradient(135deg, #e94560 0%, #ff6b9d 100%);
            color: #fff; 
            padding: 18px 40px; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-width: 200px;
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
            text-align: center;
        }
        
        .upload-tips {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            margin-top: 30px;
        }
        
        .upload-tips h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #e94560;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .upload-tips ul {
            list-style: none;
            padding: 0;
        }
        
        .upload-tips li {
            padding: 8px 0;
            color: #b8b8b8;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .upload-tips li i {
            color: #e94560;
            font-size: 12px;
        }
        
        @media (max-width: 768px) { 
            .header-content { flex-direction: column; gap: 20px; }
            nav { flex-wrap: wrap; justify-content: center; }
            .container { padding: 20px 15px; }
            .page-header h2 { font-size: 32px; }
            .form-row { grid-template-columns: 1fr; }
            .upload-form { padding: 30px 20px; }
        }
        
        @media (max-width: 480px) {
            .page-header h2 { font-size: 28px; }
            .upload-form { padding: 25px 15px; }
            button { min-width: auto; width: 100%; }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-upload"></i> Upload Audiobook</h1>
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
                <h2>Share Your Story</h2>
                <p>Upload your audiobook and share it with the world</p>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <?php if (isset($error)) echo "<div class='error'><i class='fas fa-exclamation-triangle'></i> $error</div>"; ?>
                
                <div class="form-section">
                    <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Title *</label>
                            <input type="text" id="title" name="title" placeholder="Enter audiobook title" required>
                        </div>
                        <div class="form-group">
                            <label for="author">Author *</label>
                            <input type="text" id="author" name="author" placeholder="Enter author name" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select a category</option>
                            <option value="Fiction">Fiction</option>
                            <option value="Non-Fiction">Non-Fiction</option>
                            <option value="Self-Development">Self-Development</option>
                            <option value="Business">Business</option>
                            <option value="Science">Science</option>
                            <option value="History">History</option>
                            <option value="Biography">Biography</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" placeholder="Describe your audiobook..." required></textarea>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-image"></i> Cover Image</h3>
                    <div class="file-upload" id="coverUpload">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h4>Upload Cover Image</h4>
                        <p>Drag & drop your cover image here or click to browse</p>
                        <input type="file" name="cover_image" accept="image/*" required>
                        <div class="file-info" id="coverInfo">
                            <i class="fas fa-file-image"></i>
                            <span id="coverFileName"></span>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-music"></i> Audio File</h3>
                    <div class="file-upload" id="audioUpload">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h4>Upload Audio File</h4>
                        <p>Drag & drop your audio file here or click to browse</p>
                        <input type="file" name="audio_file" accept="audio/*" required>
                        <div class="file-info" id="audioInfo">
                            <i class="fas fa-file-audio"></i>
                            <span id="audioFileName"></span>
                        </div>
                    </div>
                </div>
                
                <div class="submit-section">
                    <button type="submit">
                        <i class="fas fa-upload"></i> Upload Audiobook
                    </button>
                </div>
            </form>
            
            <div class="upload-tips">
                <h4><i class="fas fa-lightbulb"></i> Upload Tips</h4>
                <ul>
                    <li><i class="fas fa-check"></i> Supported image formats: JPG, PNG, GIF (Max 5MB)</li>
                    <li><i class="fas fa-check"></i> Supported audio formats: MP3, WAV, M4A (Max 100MB)</li>
                    <li><i class="fas fa-check"></i> Use high-quality images for better presentation</li>
                    <li><i class="fas fa-check"></i> Ensure audio files are clear and well-recorded</li>
                    <li><i class="fas fa-check"></i> Provide detailed descriptions to help listeners discover your work</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script>
        // File upload handling
        const coverUpload = document.getElementById('coverUpload');
        const audioUpload = document.getElementById('audioUpload');
        const coverInfo = document.getElementById('coverInfo');
        const audioInfo = document.getElementById('audioInfo');
        const coverFileName = document.getElementById('coverFileName');
        const audioFileName = document.getElementById('audioFileName');
        
        // Cover image upload
        coverUpload.querySelector('input').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                coverFileName.textContent = file.name;
                coverInfo.classList.add('show');
            }
        });
        
        // Audio file upload
        audioUpload.querySelector('input').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                audioFileName.textContent = file.name;
                audioInfo.classList.add('show');
            }
        });
        
        // Drag and drop functionality
        [coverUpload, audioUpload].forEach(upload => {
            upload.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            
            upload.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });
            
            upload.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const input = this.querySelector('input');
                    input.files = files;
                    input.dispatchEvent(new Event('change'));
                }
            });
        });
    </script>
</body>
</html>