<?php
/**
 * Simple Database Setup - Create GitLearn Tables
 * Run this to create missing git_faq and support_messages tables
 */

require_once __DIR__ . '/app/config/config.php';

echo "<h1>GitLearn Database Quick Setup</h1>\n";
echo "<pre>\n";

try {
    // Connect to database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✅ Connected to database: " . DB_NAME . "\n\n";
    
    // Check existing tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Current tables: " . count($tables) . "\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }
    echo "\n";
    
    // Create git_faq table
    echo "Creating git_faq table...\n";
    $createGitFaq = "
    CREATE TABLE IF NOT EXISTS git_faq (
        id INT AUTO_INCREMENT PRIMARY KEY,
        question VARCHAR(500) NOT NULL,
        answer TEXT NOT NULL,
        category VARCHAR(100) NOT NULL,
        git_command VARCHAR(200),
        example TEXT,
        reference_url VARCHAR(500),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createGitFaq);
    echo "✅ git_faq table created\n";
    
    // Create support_messages table
    echo "Creating support_messages table...\n";
    $createSupport = "
    CREATE TABLE IF NOT EXISTS support_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('pending', 'replied', 'closed') DEFAULT 'pending',
        admin_reply TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        replied_at TIMESTAMP NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createSupport);
    echo "✅ support_messages table created\n\n";
    
    // Insert sample git_faq data
    echo "Inserting sample Git FAQ data...\n";
    
    $sampleFaqs = [
        [
            'question' => 'How to initialize a new Git repository?',
            'answer' => 'Use git init to create a new Git repository in the current directory.',
            'category' => 'Basic Commands',
            'git_command' => 'git init',
            'example' => 'git init\ngit init my-project',
            'reference_url' => 'https://git-scm.com/docs/git-init'
        ],
        [
            'question' => 'How to clone a repository?',
            'answer' => 'Use git clone to copy a repository from a remote source.',
            'category' => 'Basic Commands', 
            'git_command' => 'git clone',
            'example' => 'git clone https://github.com/user/repo.git\ngit clone git@github.com:user/repo.git',
            'reference_url' => 'https://git-scm.com/docs/git-clone'
        ],
        [
            'question' => 'How to add files to staging area?',
            'answer' => 'Use git add to stage files for the next commit.',
            'category' => 'Basic Commands',
            'git_command' => 'git add',
            'example' => 'git add file.txt\ngit add .\ngit add -A',
            'reference_url' => 'https://git-scm.com/docs/git-add'
        ],
        [
            'question' => 'How to commit changes?',
            'answer' => 'Use git commit to save staged changes to the repository.',
            'category' => 'Basic Commands',
            'git_command' => 'git commit',
            'example' => 'git commit -m "Add new feature"\ngit commit -am "Fix bug"',
            'reference_url' => 'https://git-scm.com/docs/git-commit'
        ],
        [
            'question' => 'How to check repository status?',
            'answer' => 'Use git status to see the current state of your working directory.',
            'category' => 'Information Commands',
            'git_command' => 'git status',
            'example' => 'git status\ngit status -s',
            'reference_url' => 'https://git-scm.com/docs/git-status'
        ],
        [
            'question' => 'How to create a new branch?',
            'answer' => 'Use git branch or git checkout -b to create a new branch.',
            'category' => 'Branching',
            'git_command' => 'git branch',
            'example' => 'git branch feature-branch\ngit checkout -b feature-branch',
            'reference_url' => 'https://git-scm.com/docs/git-branch'
        ]
    ];
    
    $insertFaq = "INSERT INTO git_faq (question, answer, category, git_command, example, reference_url) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($insertFaq);
    
    foreach ($sampleFaqs as $faq) {
        $stmt->execute([
            $faq['question'],
            $faq['answer'], 
            $faq['category'],
            $faq['git_command'],
            $faq['example'],
            $faq['reference_url']
        ]);
    }
    
    echo "✅ Inserted " . count($sampleFaqs) . " sample FAQ entries\n\n";
    
    // Insert sample support message
    echo "Inserting sample support message...\n";
    
    $insertSupport = "INSERT INTO support_messages (name, email, subject, message, status) VALUES (?, ?, ?, ?, ?)";
    $supportStmt = $pdo->prepare($insertSupport);
    $supportStmt->execute([
        'Demo User',
        'demo@example.com', 
        'Welcome to GitLearn',
        'This is a sample support message to test the system. GitLearn is working great!',
        'pending'
    ]);
    
    echo "✅ Inserted sample support message\n\n";
    
    // Verify tables
    echo "Verifying database setup...\n";
    $finalTables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($finalTables as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
        echo "✅ Table '$table': $count records\n";
    }
    
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "🎉 DATABASE SETUP COMPLETED SUCCESSFULLY!\n\n";
    
    echo "GitLearn is now ready to use:\n";
    echo "- Git Documentation: http://localhost:8000/git-docs.php\n";
    echo "- Admin Panel: http://localhost:8000/admin.php\n";
    echo "- Support System: http://localhost:8000/support.php\n";
    echo "- Homepage: http://localhost:8000/\n\n";
    
    echo "Admin Credentials:\n";
    echo "- Username: " . ADMIN_USERNAME . "\n";
    echo "- Password: " . ADMIN_PASSWORD . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
    echo "Please check:\n";
    echo "1. Database connection settings in config.php\n";
    echo "2. Database permissions\n";
    echo "3. MySQL server is running\n";
}

echo "</pre>\n";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
pre { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
h1 { color: #333; }
</style>

<div style="text-align: center; margin: 20px;">
    <a href="/" style="background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">🏠 Go to Homepage</a>
    <a href="/git-docs.php" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">📚 Test Git Docs</a>
    <a href="/admin.php" style="background: #ffc107; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;">👤 Admin Panel</a>
</div>
