<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/lib/helpers.php';
require_once __DIR__ . '/../app/controllers/SupportController.php';

$title = 'Git Support & Help Center - Get Expert Assistance | GitLearn';
$metaDescription = 'Get expert help with Git problems. Submit your questions, error reports, and feature requests to our Git support team for fast, professional assistance.';
$metaKeywords = 'git support, git help, git assistance, git questions, git errors, git contact, technical support';
$currentPage = getCurrentPage();

startSession();

$supportController = new SupportController();
$result = null;
$formError = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $supportController->submitSupport();
}

includeHeader($title);
?>

<div class="page-header">
    <h1>Support & Contact</h1>
    <p>Need help with Git? Have questions about GitLearn? We're here to assist you!</p>
</div>

<?php if ($result): ?>
    <?php if ($result['success']): ?>
    <div class="alert alert-success">
        <strong>Success!</strong> <?php echo htmlspecialchars($result['message']); ?>
    </div>
    <?php else: ?>
    <div class="alert alert-error">
        <strong>Error:</strong> <?php echo htmlspecialchars($result['message']); ?>
    </div>
    <?php endif; ?>
<?php endif; ?>

<div class="grid grid-2">
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 2rem;">Send us a Message</h2>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="name">Your Name *</label>
                <input type="text" id="name" name="name" required maxlength="255" 
                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required maxlength="255"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="subject">Subject *</label>
                <select id="subject" name="subject" required>
                    <option value="">Select a topic...</option>
                    <option value="Git Help - Beginner Questions" <?php echo (($_POST['subject'] ?? '') === 'Git Help - Beginner Questions') ? 'selected' : ''; ?>>Git Help - Beginner Questions</option>
                    <option value="Git Help - Advanced Issues" <?php echo (($_POST['subject'] ?? '') === 'Git Help - Advanced Issues') ? 'selected' : ''; ?>>Git Help - Advanced Issues</option>
                    <option value="Error Diagnosis Tool" <?php echo (($_POST['subject'] ?? '') === 'Error Diagnosis Tool') ? 'selected' : ''; ?>>Error Diagnosis Tool</option>
                    <option value="Quick Commands Generator" <?php echo (($_POST['subject'] ?? '') === 'Quick Commands Generator') ? 'selected' : ''; ?>>Quick Commands Generator</option>
                    <option value="Website Feedback" <?php echo (($_POST['subject'] ?? '') === 'Website Feedback') ? 'selected' : ''; ?>>Website Feedback</option>
                    <option value="Feature Request" <?php echo (($_POST['subject'] ?? '') === 'Feature Request') ? 'selected' : ''; ?>>Feature Request</option>
                    <option value="Bug Report" <?php echo (($_POST['subject'] ?? '') === 'Bug Report') ? 'selected' : ''; ?>>Bug Report</option>
                    <option value="General Question" <?php echo (($_POST['subject'] ?? '') === 'General Question') ? 'selected' : ''; ?>>General Question</option>
                    <option value="Other" <?php echo (($_POST['subject'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="message">Your Message *</label>
                <textarea id="message" name="message" rows="8" required maxlength="2000" 
                          placeholder="Please describe your question or issue in detail. If you're having a Git problem, include the commands you ran and any error messages you received."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                <small style="color: #666; display: block; margin-top: 0.5rem;">
                    Maximum 2000 characters. Be as specific as possible for the best help.
                </small>
            </div>
            
            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
    
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 2rem;">Frequently Asked Questions</h2>
        
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">❓ How quickly will I get a response?</h3>
            <p>We typically respond to support messages within 24-48 hours. For urgent Git issues, try our automated tools first:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li><a href="ext-fix.php">Error Diagnosis Tool</a> - Instant solutions for Git errors</li>
                <li><a href="ext-quick.php">Command Generator</a> - Get the right commands for your workflow</li>
                <li><a href="git-docs.php">Documentation</a> - Comprehensive Git command reference</li>
            </ul>
        </div>
        
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">💡 What should I include in my message?</h3>
            <p>To get the best help, please include:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>What you're trying to accomplish</li>
                <li>The exact Git commands you ran</li>
                <li>Complete error messages (copy and paste)</li>
                <li>Your operating system (Windows, Mac, Linux)</li>
                <li>Your Git version (run <code>git --version</code>)</li>
            </ul>
        </div>
        
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">🔧 Common Git Issues</h3>
            <p>Before contacting support, check if your issue is covered in our tools:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li><strong>Repository errors:</strong> "not a git repository", "origin already exists"</li>
                <li><strong>Push/pull problems:</strong> "failed to push", "merge conflicts"</li>
                <li><strong>File issues:</strong> "pathspec did not match", "unstage files"</li>
                <li><strong>History problems:</strong> "unrelated histories", "reset commits"</li>
            </ul>
            <a href="ext-fix.php" class="btn btn-secondary">Try Error Diagnosis</a>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">📚 Self-Help Resources</h3>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li><a href="git-docs.php">GitLearn Documentation</a> - Our comprehensive Git guide</li>
                <li><a href="https://git-scm.com/docs" target="_blank">Official Git Documentation</a></li>
                <li><a href="https://git-scm.com/book" target="_blank">Pro Git Book (Free)</a></li>
                <li><a href="https://learngitbranching.js.org/" target="_blank">Interactive Git Tutorial</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">About GitLearn Support</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">🏢 Our Mission</h3>
            <p>GitLearn is a <strong>non-profit educational project</strong> by <strong>Nodesign Co., Ltd.</strong> We're committed to making Git version control accessible to everyone through:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Free educational resources</li>
                <li>Interactive learning tools</li>
                <li>Community support</li>
                <li>Comprehensive documentation</li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">👥 Our Team</h3>
            <p>Our support team consists of experienced developers who use Git daily. We understand the challenges of learning version control and are here to help you succeed.</p>
            <p>Whether you're a complete beginner or an experienced developer facing a tricky Git problem, we're here to provide clear, helpful guidance.</p>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Alternative Contact Methods</h2>
    
    <div class="grid grid-3">
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🔧</div>
            <h3 style="margin-bottom: 1rem;">Instant Help</h3>
            <p style="margin-bottom: 1rem;">For immediate assistance with Git errors and commands</p>
            <div>
                <a href="ext-fix.php" class="btn btn-secondary" style="margin-bottom: 0.5rem; width: 100%; display: inline-block;">Fix Git Errors</a>
                <a href="ext-quick.php" class="btn btn-secondary" style="width: 100%; display: inline-block;">Generate Commands</a>
            </div>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📖</div>
            <h3 style="margin-bottom: 1rem;">Documentation</h3>
            <p style="margin-bottom: 1rem;">Comprehensive guides and command references</p>
            <a href="git-docs.php" class="btn btn-secondary" style="width: 100%; display: inline-block;">Browse Git Docs</a>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">💬</div>
            <h3 style="margin-bottom: 1rem;">Personal Support</h3>
            <p style="margin-bottom: 1rem;">Get personalized help from our team</p>
            <p style="color: #28a745; font-weight: bold;">Use the form above →</p>
        </div>
    </div>
</div>

<div class="card text-center">
    <h2 style="color: #667eea; margin-bottom: 1rem;">Still Need Help?</h2>
    <p style="margin-bottom: 2rem;">We're committed to helping you master Git. Don't hesitate to reach out!</p>
    <a href="#" onclick="document.getElementById('name').focus(); return false;" class="btn">📝 Send us a Message</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for message field
    const messageField = document.getElementById('message');
    const maxLength = 2000;
    
    if (messageField) {
        const counter = document.createElement('div');
        counter.style.cssText = 'text-align: right; color: #666; font-size: 0.9rem; margin-top: 0.5rem;';
        messageField.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - messageField.value.length;
            counter.textContent = `${remaining} characters remaining`;
            
            if (remaining < 100) {
                counter.style.color = '#dc3545';
            } else if (remaining < 300) {
                counter.style.color = '#ffc107';
            } else {
                counter.style.color = '#666';
            }
        }
        
        messageField.addEventListener('input', updateCounter);
        updateCounter();
    }
    
    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();
            
            if (!name || !email || !subject || !message) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if (message.length < 10) {
                e.preventDefault();
                alert('Please provide a more detailed message (at least 10 characters).');
                return false;
            }
        });
    }
});
</script>

<?php includeFooter(); ?>
