<?php
/**
 * Simple Git Documentation Page - Test Version
 */

require_once __DIR__ . '/app/config/config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Git Documentation - GitLearn</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .btn { background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px; display: inline-block; }
        .command { background: #f8f9fa; padding: 1rem; border-radius: 5px; font-family: monospace; margin: 1rem 0; border-left: 4px solid #667eea; }
        .category { margin: 2rem 0; }
        h3 { color: #667eea; border-bottom: 2px solid #eee; padding-bottom: 0.5rem; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>📚 Git Documentation</h1>
            <p>Complete reference for Git commands and workflows</p>
        </div>";

try {
    // Try to connect to database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // Check if git_faq table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'git_faq'")->fetchAll();
    
    if (empty($tables)) {
        echo "<div class='card'>
                <h2>⚠️ Database Not Set Up</h2>
                <p>The git_faq table doesn't exist yet. Please run the setup first.</p>
                <a href='/quick-setup.php' class='btn'>🛠 Run Quick Setup</a>
                <a href='/setup.php' class='btn'>📥 Full Setup</a>
              </div>";
    } else {
        // Get FAQ data
        $faqs = $pdo->query("SELECT * FROM git_faq ORDER BY category, question")->fetchAll();
        
        if (empty($faqs)) {
            echo "<div class='card'>
                    <h2>📭 No Data Found</h2>
                    <p>The git_faq table exists but has no data.</p>
                    <a href='/quick-setup.php' class='btn'>📊 Add Sample Data</a>
                  </div>";
        } else {
            // Group by category
            $categories = [];
            foreach ($faqs as $faq) {
                $categories[$faq['category']][] = $faq;
            }
            
            echo "<div class='card'>
                    <h2>✅ Found " . count($faqs) . " Git Commands in " . count($categories) . " Categories</h2>
                  </div>";
            
            foreach ($categories as $category => $categoryFaqs) {
                echo "<div class='category'>
                        <h3>$category</h3>";
                
                foreach ($categoryFaqs as $faq) {
                    echo "<div class='card'>
                            <h4>" . htmlspecialchars($faq['question']) . "</h4>
                            <p>" . htmlspecialchars($faq['answer']) . "</p>";
                    
                    if ($faq['git_command']) {
                        echo "<div class='command'>
                                <strong>Command:</strong> " . htmlspecialchars($faq['git_command']) . "
                              </div>";
                    }
                    
                    if ($faq['example']) {
                        echo "<div class='command'>
                                <strong>Example:</strong><br>" . nl2br(htmlspecialchars($faq['example'])) . "
                              </div>";
                    }
                    
                    if ($faq['reference_url']) {
                        echo "<p><a href='" . htmlspecialchars($faq['reference_url']) . "' target='_blank' class='btn'>📖 Official Docs</a></p>";
                    }
                    
                    echo "</div>";
                }
                
                echo "</div>";
            }
        }
    }
    
} catch (Exception $e) {
    echo "<div class='card'>
            <h2>❌ Database Error</h2>
            <p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
            <p>Please check your database configuration and try again.</p>
            <a href='/database-status.php' class='btn'>🔍 Check DB Status</a>
            <a href='/test-connection.php' class='btn'>🔗 Test Connection</a>
          </div>";
}

echo "
        <div class='card' style='text-align: center;'>
            <h3>Navigation</h3>
            <a href='/' class='btn'>🏠 Home</a>
            <a href='/ext-fix.php' class='btn'>🔧 Fix Errors</a>
            <a href='/ext-quick.php' class='btn'>⚡ Quick Commands</a>
            <a href='/support.php' class='btn'>💬 Support</a>
            <a href='/admin.php' class='btn'>👤 Admin</a>
        </div>
    </div>
</body>
</html>";
?>
