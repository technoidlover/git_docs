<?php
/**
 * Database Status Checker - GitLearn
 * Check current state of database tables and data
 */

require_once __DIR__ . '/../app/config/config.php';

echo "<h1>GitLearn Database Status</h1>\n";
echo "<pre>\n";

try {
    // Connect to database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "Database Connection: " . DB_NAME . " on " . DB_HOST . "\n";
    echo "Connected as: " . DB_USER . "\n\n";
    
    // Get MySQL version
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo "MySQL Version: $version\n\n";
    
    // Check tables
    echo str_repeat("=", 50) . "\n";
    echo "TABLE STATUS:\n";
    echo str_repeat("=", 50) . "\n";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "📭 Database is EMPTY (no tables found)\n";
        echo "   Status: Ready for fresh installation\n";
        echo "   Action: Run setup.php to create tables\n\n";
    } else {
        echo "📊 Found " . count($tables) . " table(s):\n\n";
        
        foreach ($tables as $table) {
            try {
                // Get table info
                $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
                $tableStatus = $pdo->query("SHOW TABLE STATUS LIKE '$table'")->fetch();
                
                echo "Table: $table\n";
                echo "  Records: $count\n";
                echo "  Engine: " . ($tableStatus['Engine'] ?? 'Unknown') . "\n";
                echo "  Charset: " . ($tableStatus['Collation'] ?? 'Unknown') . "\n";
                
                // Show sample data for GitLearn tables
                if (in_array($table, ['git_faq', 'support_messages']) && $count > 0) {
                    if ($table === 'git_faq') {
                        $sample = $pdo->query("SELECT question, category FROM `$table` LIMIT 3")->fetchAll();
                        echo "  Sample: ";
                        foreach ($sample as $row) {
                            echo $row['category'] . ": " . substr($row['question'], 0, 30) . "... ";
                        }
                        echo "\n";
                    } elseif ($table === 'support_messages') {
                        $sample = $pdo->query("SELECT subject, status FROM `$table` LIMIT 3")->fetchAll();
                        echo "  Sample: ";
                        foreach ($sample as $row) {
                            echo $row['status'] . ": " . substr($row['subject'], 0, 20) . "... ";
                        }
                        echo "\n";
                    }
                }
                echo "\n";
                
            } catch (PDOException $e) {
                echo "Table: $table\n";
                echo "  ERROR: " . $e->getMessage() . "\n\n";
            }
        }
    }
    
    // Check GitLearn specific tables
    echo str_repeat("=", 50) . "\n";
    echo "GITLEARN TABLE CHECK:\n";
    echo str_repeat("=", 50) . "\n";
    
    $expectedTables = ['git_faq', 'support_messages'];
    $missingTables = [];
    
    foreach ($expectedTables as $expectedTable) {
        if (in_array($expectedTable, $tables)) {
            $count = $pdo->query("SELECT COUNT(*) FROM `$expectedTable`")->fetchColumn();
            echo "✅ $expectedTable: EXISTS ($count records)\n";
        } else {
            echo "❌ $expectedTable: MISSING\n";
            $missingTables[] = $expectedTable;
        }
    }
    
    echo "\n";
    
    if (empty($missingTables)) {
        echo "🎉 ALL GITLEARN TABLES PRESENT!\n";
        echo "   Status: Database is properly configured\n";
        echo "   Action: GitLearn is ready to use\n\n";
    } else {
        echo "⚠️  MISSING TABLES: " . implode(', ', $missingTables) . "\n";
        echo "   Status: Database needs setup\n";
        echo "   Action: Run setup.php to create missing tables\n\n";
    }
    
    // Quick system test
    echo str_repeat("=", 50) . "\n";
    echo "SYSTEM FUNCTIONALITY TEST:\n";
    echo str_repeat("=", 50) . "\n";
    
    if (in_array('git_faq', $tables)) {
        $faqCount = $pdo->query("SELECT COUNT(*) FROM git_faq")->fetchColumn();
        echo "📚 Git Documentation: $faqCount entries\n";
        
        $categories = $pdo->query("SELECT DISTINCT category FROM git_faq")->fetchAll(PDO::FETCH_COLUMN);
        echo "📂 Categories: " . implode(', ', $categories) . "\n";
    } else {
        echo "📚 Git Documentation: NOT AVAILABLE (table missing)\n";
    }
    
    if (in_array('support_messages', $tables)) {
        $supportCount = $pdo->query("SELECT COUNT(*) FROM support_messages")->fetchColumn();
        echo "💬 Support Messages: $supportCount entries\n";
        
        if ($supportCount > 0) {
            $statuses = $pdo->query("SELECT status, COUNT(*) as count FROM support_messages GROUP BY status")->fetchAll();
            foreach ($statuses as $status) {
                echo "   " . $status['status'] . ": " . $status['count'] . "\n";
            }
        }
    } else {
        echo "💬 Support System: NOT AVAILABLE (table missing)\n";
    }
    
    echo "\n";
    echo str_repeat("=", 50) . "\n";
    echo "DATABASE SUMMARY:\n";
    echo str_repeat("=", 50) . "\n";
    echo "Host: " . DB_HOST . "\n";
    echo "Database: " . DB_NAME . "\n";
    echo "Tables: " . count($tables) . "\n";
    echo "Status: " . (count($tables) === 0 ? "EMPTY" : (count($missingTables) === 0 ? "READY" : "INCOMPLETE")) . "\n";
    
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n\n";
    echo "Check your database configuration in config.php\n";
}

echo "</pre>\n";
?>

<hr>
<div style="text-align: center; padding: 20px;">
    <a href="clean-database.php" style="background: #ff4444; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;">🧹 Clean Database</a>
    <a href="setup.php" style="background: #44aa44; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;">🛠 Setup Database</a>
    <a href="test-connection.php" style="background: #4444aa; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;">🔍 Test Connection</a>
    <a href="/" style="background: #aa4444; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;">🏠 GitLearn Home</a>
</div>
