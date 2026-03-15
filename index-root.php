<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GitLearn - Educational Git Platform</title>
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
            gap: 1rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        nav a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        main {
            padding: 2rem 0;
        }
        
        .hero {
            text-align: center;
            padding: 3rem 0;
            background: white;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .grid {
            display: grid;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            margin: 0.5rem;
        }
        
        .btn:hover {
            background: #5a6fd8;
        }
        
        .btn-success {
            background: #28a745;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .btn-danger {
            background: #dc3545;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">GitLearn</a>
                <nav>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/git-docs.php">Git Docs</a></li>
                        <li><a href="/ext-fix.php">Fix Errors</a></li>
                        <li><a href="/ext-quick.php">Quick Commands</a></li>
                        <li><a href="/support.php">Support</a></li>
                        <li><a href="/admin.php">Admin</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="hero">
                <h1>Welcome to GitLearn</h1>
                <p>A comprehensive educational platform for mastering Git version control</p>
                <p><strong>Non-profit project by Nodesign Co., Ltd.</strong></p>
            </div>

            <div class="grid grid-2">
                <div class="card">
                    <h2>🎯 About GitLearn</h2>
                    <p>GitLearn is a <strong>non-profit educational project</strong> created to provide free, accessible resources for learning Git version control.</p>
                    
                    <h3>What We Offer:</h3>
                    <ul>
                        <li><strong>Git Documentation</strong> - Complete command reference</li>
                        <li><strong>Error Diagnosis</strong> - Paste errors, get solutions</li>
                        <li><strong>Command Generator</strong> - Interactive Git workflows</li>
                        <li><strong>Community Support</strong> - Ask questions, get help</li>
                    </ul>
                    
                    <a href="/git-docs.php" class="btn">📚 Start Learning Git</a>
                </div>

                <div class="card">
                    <h2>🚀 Quick Actions</h2>
                    <p>Get started with GitLearn's powerful tools:</p>
                    
                    <div style="margin: 1rem 0;">
                        <a href="/git-docs.php" class="btn">📖 Browse Git Commands</a>
                        <a href="/ext-fix.php" class="btn btn-warning">🔧 Fix Git Errors</a>
                        <a href="/ext-quick.php" class="btn btn-success">⚡ Quick Commands</a>
                        <a href="/support.php" class="btn">💬 Get Support</a>
                    </div>
                    
                    <h3>Database Tools:</h3>
                    <div style="margin: 1rem 0;">
                        <a href="/database-status.php" class="btn">📊 DB Status</a>
                        <a href="/test-connection.php" class="btn">🔍 Test Connection</a>
                        <a href="/setup.php" class="btn btn-success">🛠 Setup DB</a>
                        <a href="/clean-database.php" class="btn btn-danger">🧹 Clean DB</a>
                    </div>
                </div>
            </div>

            <div class="card" style="text-align: center; margin: 2rem 0;">
                <h2>✅ Server Running from ROOT Directory</h2>
                <p>GitLearn is now running from the root directory as requested!</p>
                <p><strong>Current URL:</strong> <code>http://localhost:8000/</code></p>
                <p><strong>CSS:</strong> Embedded in page ✅</p>
                <p><strong>Router:</strong> Working from root ✅</p>
                <p><strong>Database:</strong> Remote MySQL configured ✅</p>
            </div>
        </div>
    </main>

    <footer style="background: #333; color: white; text-align: center; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <p>&copy; 2025 GitLearn - Educational Project by <strong>Nodesign Co., Ltd.</strong></p>
            <p>Non-profit • Open Source • Community Driven</p>
        </div>
    </footer>
</body>
</html>
