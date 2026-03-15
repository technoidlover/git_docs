<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/lib/helpers.php';
require_once __DIR__ . '/../app/lib/git_rules.php';

$title = 'Fix Git Errors - Instant Diagnosis & Solutions | GitLearn';
$currentPage = getCurrentPage();

startSession();

$diagnosis = null;
$errorMessage = '';
$formError = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $formError = 'Invalid security token. Please try again.';
    } else {
        $errorMessage = trim($_POST['error_text'] ?? '');
        
        if (empty($errorMessage)) {
            $formError = 'Please paste your Git error message.';
        } elseif (strlen($errorMessage) > MAX_ERROR_TEXT_LENGTH) {
            $formError = 'Error message is too long. Maximum ' . MAX_ERROR_TEXT_LENGTH . ' characters allowed.';
        } else {
            $diagnosis = GitErrorRules::diagnoseError($errorMessage);
        }
    }
}

includeHeader($title);
?>

<div class="page-header">
    <h1>Fix Git Errors</h1>
    <p>Paste your Git error message below to get instant diagnosis and step-by-step solutions</p>
</div>

<?php if (!empty($formError)): ?>
<div class="alert alert-error">
    <?php echo htmlspecialchars($formError); ?>
</div>
<?php endif; ?>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Git Error Diagnosis Tool</h2>
    
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="error_text">Paste your Git error message here:</label>
            <textarea 
                id="error_text" 
                name="error_text" 
                rows="8" 
                placeholder="Example:
fatal: not a git repository (or any of the parent directories): .git

OR

error: failed to push some refs to 'origin'
hint: Updates were rejected because the remote contains work that you do not have locally..."
                style="font-family: 'Courier New', monospace; font-size: 0.9rem;"
            ><?php echo htmlspecialchars($errorMessage); ?></textarea>
            <small style="color: #666; display: block; margin-top: 0.5rem;">
                Maximum <?php echo MAX_ERROR_TEXT_LENGTH; ?> characters. Include the complete error message for best results.
            </small>
        </div>
        
        <button type="submit" class="btn">Diagnose Error</button>
    </form>
</div>

<?php if ($diagnosis): ?>
<div class="card" style="border-left: 4px solid #667eea;">
    <h2 style="color: #667eea; margin-bottom: 2rem;">
        🔍 Diagnosis: <?php echo htmlspecialchars($diagnosis['diagnosis']); ?>
    </h2>
    
    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 5px; margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1rem; color: #495057;">Description</h3>
        <p><?php echo htmlspecialchars($diagnosis['description']); ?></p>
    </div>
    
    <div style="background: #d4edda; padding: 1.5rem; border-radius: 5px; margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1rem; color: #155724;">💡 Solutions</h3>
        <ol style="margin-left: 2rem;">
            <?php foreach ($diagnosis['solutions'] as $solution): ?>
            <li style="margin-bottom: 1rem;">
                <?php echo $solution; // Solutions already contain HTML code tags ?>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
    
    <?php if (!empty($diagnosis['references'])): ?>
    <div style="background: #cce7ff; padding: 1.5rem; border-radius: 5px;">
        <h3 style="margin-bottom: 1rem; color: #004085;">📚 References</h3>
        <ul style="margin-left: 2rem;">
            <?php foreach ($diagnosis['references'] as $reference): ?>
            <li style="margin-bottom: 0.5rem;">
                <a href="<?php echo htmlspecialchars($reference); ?>" target="_blank" style="color: #004085;">
                    <?php echo htmlspecialchars($reference); ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

<div class="card text-center">
    <h3 style="color: #667eea; margin-bottom: 1rem;">Was this helpful?</h3>
    <p style="margin-bottom: 2rem;">If you need more specific help or have questions about this solution, feel free to contact our support team.</p>
    <a href="support.php" class="btn btn-success">Get Additional Support</a>
</div>
<?php endif; ?>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Common Git Errors</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">🚫 Repository Issues</h3>
            <ul style="margin-left: 2rem; margin-bottom: 2rem;">
                <li><strong>fatal: not a git repository</strong><br>
                    <small>Directory is not initialized as a Git repository</small></li>
                <li><strong>fatal: remote origin already exists</strong><br>
                    <small>Trying to add a remote that already exists</small></li>
                <li><strong>fatal: could not read from remote repository</strong><br>
                    <small>Authentication or access issues with remote</small></li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">📤 Push/Pull Problems</h3>
            <ul style="margin-left: 2rem; margin-bottom: 2rem;">
                <li><strong>error: failed to push some refs</strong><br>
                    <small>Push rejected, usually due to newer remote commits</small></li>
                <li><strong>your branch is ahead/behind</strong><br>
                    <small>Local and remote branches are out of sync</small></li>
                <li><strong>merge conflict</strong><br>
                    <small>Automatic merge failed, manual resolution needed</small></li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">📁 File & Index Issues</h3>
            <ul style="margin-left: 2rem; margin-bottom: 2rem;">
                <li><strong>error: pathspec did not match any file</strong><br>
                    <small>Specified file or path doesn't exist</small></li>
                <li><strong>you need to resolve your current index first</strong><br>
                    <small>Unresolved conflicts or incomplete operations</small></li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">🔄 History Problems</h3>
            <ul style="margin-left: 2rem; margin-bottom: 2rem;">
                <li><strong>refusing to merge unrelated histories</strong><br>
                    <small>Branches don't share a common ancestor</small></li>
                <li><strong>error: cannot rebase</strong><br>
                    <small>Rebase operation cannot be completed</small></li>
            </ul>
        </div>
    </div>
    
    <div class="text-center" style="margin-top: 2rem;">
        <p style="margin-bottom: 1rem;"><strong>Don't see your error above?</strong></p>
        <p>Paste your complete error message in the tool above for a detailed diagnosis and solution.</p>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">How to Use This Tool</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">📋 Step 1: Copy the Error</h3>
            <p>When Git shows an error, copy the entire error message including:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>The error type (fatal, error, warning)</li>
                <li>The complete error description</li>
                <li>Any hints or suggestions Git provides</li>
                <li>File paths or branch names mentioned</li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">🔍 Step 2: Get Diagnosis</h3>
            <p>Our tool will analyze your error and provide:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Clear explanation of what went wrong</li>
                <li>Step-by-step solutions to fix the issue</li>
                <li>Links to official Git documentation</li>
                <li>Tips to prevent similar errors</li>
            </ul>
        </div>
    </div>
    
    <div class="alert alert-info" style="margin-top: 2rem;">
        <strong>💡 Pro Tip:</strong> Include as much context as possible in your error message. 
        The more information you provide, the more accurate and helpful our diagnosis will be.
    </div>
</div>

<div class="card text-center">
    <h2 style="color: #667eea; margin-bottom: 1rem;">Need More Git Help?</h2>
    <p style="margin-bottom: 2rem;">Explore our other tools and resources to master Git version control.</p>
    <div>
        <a href="git-docs.php" class="btn btn-secondary" style="margin-right: 1rem;">Browse Documentation</a>
        <a href="ext-quick.php" class="btn btn-success">Generate Commands</a>
    </div>
</div>

<?php includeFooter(); ?>
