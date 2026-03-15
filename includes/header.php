<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'GitLearn - Learn Git Commands'; ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo $metaDescription ?? 'Learn Git version control with GitLearn - Free comprehensive tutorials, commands reference, and troubleshooting guides for developers.'; ?>">
    <meta name="keywords" content="<?php echo $metaKeywords ?? 'git, version control, git commands, git tutorial, learn git, git reference, git troubleshooting, developers, programming'; ?>">
    <meta name="author" content="Nodesign Co., Ltd.">
    <meta name="robots" content="index, follow">
    <meta name="language" content="en">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo getCurrentUrl(); ?>">
    <meta property="og:title" content="<?php echo $title ?? 'GitLearn - Learn Git Commands'; ?>">
    <meta property="og:description" content="<?php echo $metaDescription ?? 'Learn Git version control with GitLearn - Free comprehensive tutorials, commands reference, and troubleshooting guides for developers.'; ?>">
    <meta property="og:image" content="<?php echo getBaseUrl(); ?>/images/gitlearn-og-image.jpg">
    <meta property="og:site_name" content="GitLearn">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo getCurrentUrl(); ?>">
    <meta property="twitter:title" content="<?php echo $title ?? 'GitLearn - Learn Git Commands'; ?>">
    <meta property="twitter:description" content="<?php echo $metaDescription ?? 'Learn Git version control with GitLearn - Free comprehensive tutorials, commands reference, and troubleshooting guides for developers.'; ?>">
    <meta property="twitter:image" content="<?php echo getBaseUrl(); ?>/images/gitlearn-og-image.jpg">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo getCurrentUrl(); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo getBaseUrl(); ?>/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo getBaseUrl(); ?>/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo getBaseUrl(); ?>/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo getBaseUrl(); ?>/images/favicon-16x16.png">
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "EducationalOrganization",
        "name": "GitLearn",
        "description": "A comprehensive educational platform for mastering Git version control",
        "url": "<?php echo getBaseUrl(); ?>",
        "logo": "<?php echo getBaseUrl(); ?>/images/gitlearn-logo.png",
        "foundingDate": "2024",
        "founder": {
            "@type": "Organization",
            "name": "Nodesign Co., Ltd."
        },
        "educationalCredentialAwarded": "Git Version Control Knowledge",
        "hasCredential": {
            "@type": "EducationalOccupationalCredential",
            "name": "Git Mastery Certificate"
        },
        "offers": {
            "@type": "Course",
            "name": "Git Version Control Course",
            "description": "Free comprehensive Git learning course",
            "provider": {
                "@type": "Organization",
                "name": "GitLearn"
            },
            "courseMode": "online",
            "isAccessibleForFree": true
        }
    }
    </script>
    
    <!-- Google Analytics (Replace GA_TRACKING_ID with your actual tracking ID) -->
    <!-- 
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_TRACKING_ID"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'GA_TRACKING_ID');
    </script>
    -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem;
        }
        
        nav a:hover,
        nav a.active {
            color: #ffd700;
            text-shadow: 0 0 5px rgba(255, 215, 0, 0.5);
        }
        
        /* Breadcrumb Styles */
        .breadcrumb {
            background-color: #f8f9fa;
            padding: 0.75rem 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .breadcrumb nav {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb span {
            color: #6c757d;
        }
        
        main {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }
        
        .page-header p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            background: #cce7ff;
            color: #004085;
            border: 1px solid #99d6ff;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
        }
        
        .grid {
            display: grid;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
        
        code {
            background: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #e83e8c;
            font-size: 0.9rem;
        }
        
        pre {
            background: #2d3748;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 5px;
            overflow-x: auto;
            margin: 1rem 0;
        }
        
        pre code {
            background: none;
            color: inherit;
            padding: 0;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 1rem; }
        .mb-2 { margin-bottom: 2rem; }
        .mt-1 { margin-top: 1rem; }
        .mt-2 { margin-top: 2rem; }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            nav ul {
                justify-content: center;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .container {
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">GitLearn</a>
                <nav>
                    <ul>
                        <li><a href="index.php" <?php echo ($currentPage === 'index') ? 'class="active"' : ''; ?>>Home</a></li>
                        <li><a href="git-docs.php" <?php echo ($currentPage === 'git-docs') ? 'class="active"' : ''; ?>>Git Docs</a></li>
                        <li><a href="ext-fix.php" <?php echo ($currentPage === 'ext-fix') ? 'class="active"' : ''; ?>>Fix Errors</a></li>
                        <li><a href="ext-quick.php" <?php echo ($currentPage === 'ext-quick') ? 'class="active"' : ''; ?>>Quick Use</a></li>
                        <li><a href="support.php" <?php echo ($currentPage === 'support') ? 'class="active"' : ''; ?>>Support</a></li>
                        <li><a href="seo-status.php" <?php echo ($currentPage === 'seo-status') ? 'class="active"' : ''; ?>>SEO</a></li>
                        <li><a href="admin.php" <?php echo ($currentPage === 'admin') ? 'class="active"' : ''; ?>>Admin</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    
    <!-- Breadcrumb Navigation -->
    <?php if ($currentPage !== 'index'): ?>
    <div class="breadcrumb">
        <div class="container">
            <nav><?php echo generateBreadcrumb($currentPage); ?></nav>
        </div>
    </div>
    <?php endif; ?>
    
    <main>
        <div class="container">
