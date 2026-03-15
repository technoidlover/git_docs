<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/lib/helpers.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/SupportController.php';

$title = 'Admin Panel - GitLearn Management';
$currentPage = getCurrentPage();

startSession();

$adminController = new AdminController();
$supportController = new SupportController();

$loginResult = null;
$isLoggedIn = $adminController->isLoggedIn();

// Handle login/logout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'login':
                $loginResult = $adminController->login();
                if ($loginResult['success']) {
                    $isLoggedIn = true;
                }
                break;
            case 'logout':
                $adminController->logout();
                $isLoggedIn = false;
                redirect('admin.php');
                break;
            case 'respond':
                $responseResult = $supportController->respondToMessage();
                break;
            case 'update_status':
                $statusResult = $supportController->updateMessageStatus($_POST['message_id'], $_POST['status']);
                break;
            case 'delete_message':
                $deleteResult = $supportController->deleteMessage($_POST['message_id']);
                break;
        }
    }
}

// Get data for logged-in admin
$dashboardStats = null;
$messages = [];
if ($isLoggedIn) {
    $dashboardStats = $adminController->getDashboardStats();
    $messages = $supportController->getAllMessages();
}

includeHeader($title);
?>

<?php if (!$isLoggedIn): ?>
<!-- Login Form -->
<div class="page-header">
    <h1>Admin Login</h1>
    <p>Access the GitLearn administrative panel</p>
</div>

<?php if ($loginResult && !$loginResult['success']): ?>
<div class="alert alert-error">
    <strong>Login Failed:</strong> <?php echo htmlspecialchars($loginResult['message']); ?>
</div>
<?php endif; ?>

<div style="max-width: 400px; margin: 0 auto;">
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 2rem; text-align: center;">Administrator Access</h2>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="login">
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn" style="width: 100%;">Login</button>
        </form>
        
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e9ecef; text-align: center;">
            <p style="color: #666; font-size: 0.9rem;">
                <strong>Default Credentials:</strong><br>
                Username: admin<br>
                Password: gitlearn2024
            </p>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Admin Dashboard -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <div>
            <h1>Admin Dashboard</h1>
            <p>GitLearn Administrative Panel</p>
        </div>
        <form method="POST" action="" style="margin: 0;">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="logout">
            <button type="submit" class="btn btn-secondary">Logout</button>
        </form>
    </div>
</div>

<?php if (isset($responseResult)): ?>
    <div class="alert <?php echo $responseResult['success'] ? 'alert-success' : 'alert-error'; ?>">
        <?php echo htmlspecialchars($responseResult['message']); ?>
    </div>
<?php endif; ?>

<?php if (isset($statusResult)): ?>
    <div class="alert <?php echo $statusResult['success'] ? 'alert-success' : 'alert-error'; ?>">
        <?php echo htmlspecialchars($statusResult['message']); ?>
    </div>
<?php endif; ?>

<?php if (isset($deleteResult)): ?>
    <div class="alert <?php echo $deleteResult['success'] ? 'alert-success' : 'alert-error'; ?>">
        <?php echo htmlspecialchars($deleteResult['message']); ?>
    </div>
<?php endif; ?>

<!-- Dashboard Stats -->
<?php if ($dashboardStats): ?>
<div class="grid grid-3">
    <div class="card text-center">
        <h3 style="color: #667eea; margin-bottom: 1rem;">Support Messages</h3>
        <div style="font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 0.5rem;">
            <?php echo $dashboardStats['support']['total'] ?? 0; ?>
        </div>
        <p style="color: #666;">Total Messages</p>
    </div>
    
    <div class="card text-center">
        <h3 style="color: #ffc107; margin-bottom: 1rem;">Pending</h3>
        <div style="font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 0.5rem;">
            <?php echo $dashboardStats['support']['pending'] ?? 0; ?>
        </div>
        <p style="color: #666;">Need Response</p>
    </div>
    
    <div class="card text-center">
        <h3 style="color: #28a745; margin-bottom: 1rem;">Answered</h3>
        <div style="font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 0.5rem;">
            <?php echo $dashboardStats['support']['answered'] ?? 0; ?>
        </div>
        <p style="color: #666;">Completed</p>
    </div>
</div>
<?php endif; ?>

<!-- Support Messages Management -->
<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Support Messages</h2>
    
    <?php if (empty($messages)): ?>
    <div class="alert alert-info">
        <strong>No messages yet.</strong> Support messages will appear here when users submit them.
    </div>
    <?php else: ?>
    
    <div style="margin-bottom: 2rem;">
        <button onclick="filterMessages('all')" class="btn btn-secondary" style="margin-right: 0.5rem;">All</button>
        <button onclick="filterMessages('pending')" class="btn" style="margin-right: 0.5rem; background: #ffc107;">Pending</button>
        <button onclick="filterMessages('answered')" class="btn" style="background: #28a745;">Answered</button>
    </div>
    
    <?php foreach ($messages as $message): ?>
    <div class="message-item" data-status="<?php echo htmlspecialchars($message['status']); ?>" 
         style="border: 1px solid #e9ecef; border-radius: 5px; padding: 1.5rem; margin-bottom: 1rem; background: <?php echo $message['status'] === 'pending' ? '#fff3cd' : '#d4edda'; ?>;">
        
        <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 300px;">
                <h3 style="margin-bottom: 0.5rem; color: #333;">
                    <?php echo htmlspecialchars($message['subject']); ?>
                </h3>
                <p style="color: #666; margin-bottom: 0.5rem;">
                    <strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?> 
                    (<?php echo htmlspecialchars($message['email']); ?>)
                </p>
                <p style="color: #666; font-size: 0.9rem;">
                    <strong>Date:</strong> <?php echo formatDate($message['created_at']); ?>
                </p>
            </div>
            
            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                <span style="padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem; background: <?php echo $message['status'] === 'pending' ? '#ffc107' : '#28a745'; ?>; color: white;">
                    <?php echo ucfirst(htmlspecialchars($message['status'])); ?>
                </span>
                
                <form method="POST" action="" style="display: inline-block; margin: 0;">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="action" value="delete_message">
                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;" 
                            onclick="return confirm('Are you sure you want to delete this message?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        
        <div style="background: white; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
            <strong>Message:</strong><br>
            <?php echo nl2br(htmlspecialchars($message['message'])); ?>
        </div>
        
        <?php if (!empty($message['admin_response'])): ?>
        <div style="background: #e8f5e8; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
            <strong>Your Response (by <?php echo htmlspecialchars($message['admin_name']); ?>):</strong><br>
            <?php echo nl2br(htmlspecialchars($message['admin_response'])); ?>
        </div>
        <?php endif; ?>
        
        <?php if ($message['status'] === 'pending'): ?>
        <form method="POST" action="" style="margin-top: 1rem;">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="respond">
            <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
            
            <div class="form-group">
                <label for="response_<?php echo $message['id']; ?>">Your Response:</label>
                <textarea id="response_<?php echo $message['id']; ?>" name="response" rows="4" 
                          placeholder="Provide a helpful response to this support request..." required></textarea>
            </div>
            
            <div class="form-group">
                <label for="admin_name_<?php echo $message['id']; ?>">Your Name:</label>
                <input type="text" id="admin_name_<?php echo $message['id']; ?>" name="admin_name" 
                       value="GitLearn Support Team" maxlength="255">
            </div>
            
            <button type="submit" class="btn btn-success">Send Response</button>
        </form>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Quick Actions</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">📊 Statistics</h3>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Total Support Messages: <strong><?php echo $dashboardStats['support']['total'] ?? 0; ?></strong></li>
                <li>Pending Messages: <strong><?php echo $dashboardStats['support']['pending'] ?? 0; ?></strong></li>
                <li>FAQ Entries: <strong><?php echo $dashboardStats['faq']['total'] ?? 0; ?></strong></li>
                <li>FAQ Categories: <strong><?php echo $dashboardStats['faq']['categories'] ?? 0; ?></strong></li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">🔗 Quick Links</h3>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="index.php" class="btn btn-secondary">View Website</a>
                <a href="git-docs.php" class="btn btn-secondary">Git Documentation</a>
                <a href="ext-fix.php" class="btn btn-secondary">Error Fix Tool</a>
                <a href="ext-quick.php" class="btn btn-secondary">Quick Commands</a>
            </div>
        </div>
    </div>
</div>

<script>
function filterMessages(status) {
    const messages = document.querySelectorAll('.message-item');
    
    messages.forEach(message => {
        if (status === 'all' || message.dataset.status === status) {
            message.style.display = 'block';
        } else {
            message.style.display = 'none';
        }
    });
    
    // Update button styles
    document.querySelectorAll('button[onclick^="filterMessages"]').forEach(btn => {
        btn.style.opacity = '0.7';
    });
    event.target.style.opacity = '1';
}

// Auto-refresh page every 5 minutes for new messages
setInterval(function() {
    if (document.hidden === false) {
        location.reload();
    }
}, 300000); // 5 minutes
</script>

<?php endif; ?>

<?php includeFooter(); ?>
