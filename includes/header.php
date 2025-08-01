<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Bioskop Online</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="/assets/css/main.css" as="style">
    <link rel="preload" href="/assets/js/main.js" as="script">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;800&display=swap" as="style">
    
    <!-- Critical CSS - inline for faster loading -->
    <style>
        body{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);font-family:'Montserrat',sans-serif;margin:0;padding:0}
        .loading{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.8);display:flex;justify-content:center;align-items:center;z-index:9999}
        .spinner{width:40px;height:40px;border:4px solid rgba(255,255,255,.3);border-top:4px solid #007bff;border-radius:50%;animation:spin 1s linear infinite}
        @keyframes spin{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}
    </style>
    
    <!-- Bootstrap CSS - Load from CDN with integrity check -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-9ndCyUa6J/+0ktf8vVBJdE1qLJcYJGJSJZK5Zr4dOYQJ6k5LjQlYD5jPl+nKLdOW" crossorigin="anonymous">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    
    <!-- Font Awesome - Load asynchronously -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;800&display=swap" rel="stylesheet">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : 'Sistem pemesanan tiket bioskop online terpercaya dengan film-film terbaru dan terbaik.'; ?>">
    <meta name="keywords" content="bioskop, film, tiket, pemesanan online, cinema">
    <meta name="author" content="Bioskop Online">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Bioskop Online">
    <meta property="og:description" content="<?php echo isset($meta_description) ? $meta_description : 'Sistem pemesanan tiket bioskop online terpercaya'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    
    <!-- Performance optimizations -->
    <meta name="theme-color" content="#667eea">
    <meta name="msapplication-TileColor" content="#667eea">
    
    <?php if (isset($additional_head)): ?>
        <?php echo $additional_head; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Loading spinner -->
    <div class="loading" id="loadingSpinner">
        <div class="spinner"></div>
    </div>
    
    <script>
        // Hide loading spinner when page is loaded
        window.addEventListener('load', function() {
            document.getElementById('loadingSpinner').style.display = 'none';
        });
        
        // Fallback: Hide spinner after 3 seconds
        setTimeout(function() {
            document.getElementById('loadingSpinner').style.display = 'none';
        }, 3000);
    </script>