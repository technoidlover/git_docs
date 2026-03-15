<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/lib/helpers.php';
require_once __DIR__ . '/../app/models/FaqModel.php';

$title = 'Git Documentation - Complete Commands Reference & Examples | GitLearn';
$metaDescription = 'Comprehensive Git documentation with commands, examples, and tutorials. Learn Git basics, branching, merging, troubleshooting, and advanced workflows.';
$metaKeywords = 'git documentation, git commands reference, git examples, git tutorial, git manual, git help, version control guide';
$currentPage = getCurrentPage();

// Initialize FAQ model to get categorized content
$faqModel = new FaqModel();
$categories = $faqModel->getCategories();
$allFaqs = $faqModel->getAllFaqs();

// Group FAQs by category
$faqsByCategory = [];
foreach ($allFaqs as $faq) {
    $faqsByCategory[$faq['category']][] = $faq;
}

includeHeader($title);
?>

<div class="page-header">
    <h1>Git Documentation</h1>
    <p>Comprehensive guide to Git commands with examples and official references</p>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Quick Navigation</h2>
    <div class="grid grid-3">
        <?php foreach ($categories as $category): ?>
            <a href="#<?php echo htmlspecialchars($category['category']); ?>" class="btn btn-secondary" style="text-align: center;">
                <?php echo ucwords(str_replace('-', ' ', htmlspecialchars($category['category']))); ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if (empty($allFaqs)): ?>
<div class="alert alert-info">
    <strong>No documentation available yet.</strong> Please check back later or contact support if you need help with Git commands.
</div>
<?php else: ?>

<?php foreach ($faqsByCategory as $categoryName => $faqs): ?>
<div class="card" id="<?php echo htmlspecialchars($categoryName); ?>">
    <h2 style="color: #667eea; margin-bottom: 2rem; border-bottom: 2px solid #e9ecef; padding-bottom: 0.5rem;">
        <?php echo ucwords(str_replace('-', ' ', htmlspecialchars($categoryName))); ?>
    </h2>
    
    <?php foreach ($faqs as $faq): ?>
    <div style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #e9ecef;">
        <h3 style="color: #495057; margin-bottom: 1rem;">
            <?php echo htmlspecialchars($faq['question']); ?>
        </h3>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 5px; margin-bottom: 1rem;">
            <?php echo $faq['answer']; // Answer already contains HTML code tags ?>
        </div>
        
        <?php if (!empty($faq['tags'])): ?>
        <div style="margin-bottom: 1rem;">
            <strong>Tags:</strong>
            <?php 
            $tags = explode(',', $faq['tags']);
            foreach ($tags as $tag): 
                $tag = trim($tag);
                if (!empty($tag)):
            ?>
                <span style="background: #e9ecef; padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.9rem; margin-right: 0.5rem;">
                    <?php echo htmlspecialchars($tag); ?>
                </span>
            <?php 
                endif;
            endforeach; 
            ?>
        </div>
        <?php endif; ?>
        
        <div style="font-size: 0.9rem; color: #6c757d;">
            <strong>Related Resources:</strong>
            <a href="https://git-scm.com/docs" target="_blank" style="color: #667eea; text-decoration: none;">Official Git Documentation</a> |
            <a href="https://git-scm.com/book" target="_blank" style="color: #667eea; text-decoration: none;">Pro Git Book</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<?php endif; ?>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Essential Git Commands Reference</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">Repository Setup</h3>
            <pre><code># Initialize a new repository
git init

# Clone an existing repository
git clone &lt;repository-url&gt;

# Add remote repository
git remote add origin &lt;url&gt;</code></pre>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">Basic Workflow</h3>
            <pre><code># Check repository status
git status

# Add files to staging
git add &lt;file&gt;
git add .

# Commit changes
git commit -m "Commit message"</code></pre>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">Branching</h3>
            <pre><code># Create and switch to new branch
git checkout -b &lt;branch-name&gt;

# Switch branches
git checkout &lt;branch-name&gt;

# Merge branch
git merge &lt;branch-name&gt;</code></pre>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">Remote Operations</h3>
            <pre><code># Push to remote
git push origin &lt;branch&gt;

# Pull from remote
git pull origin &lt;branch&gt;

# Fetch changes
git fetch origin</code></pre>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">Viewing History</h3>
            <pre><code># View commit log
git log
git log --oneline

# View file differences
git diff
git diff --staged</code></pre>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">Undoing Changes</h3>
            <pre><code># Unstage files
git reset HEAD &lt;file&gt;

# Discard changes
git checkout -- &lt;file&gt;

# Undo last commit
git reset --soft HEAD~1</code></pre>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Additional Resources</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">📖 Learning Resources</h3>
            <ul style="margin-left: 2rem;">
                <li><a href="https://git-scm.com/docs" target="_blank">Official Git Documentation</a></li>
                <li><a href="https://git-scm.com/book" target="_blank">Pro Git Book (Free)</a></li>
                <li><a href="https://learngitbranching.js.org/" target="_blank">Interactive Git Tutorial</a></li>
                <li><a href="https://git-scm.com/docs/gittutorial" target="_blank">Git Tutorial</a></li>
            </ul>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">🛠️ GitLearn Tools</h3>
            <ul style="margin-left: 2rem;">
                <li><a href="ext-fix.php">Git Error Diagnosis Tool</a></li>
                <li><a href="ext-quick.php">Interactive Command Generator</a></li>
                <li><a href="support.php">Get Support & Ask Questions</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="card text-center">
    <h2 style="color: #667eea; margin-bottom: 1rem;">Need Help with Git?</h2>
    <p style="margin-bottom: 2rem;">Our tools can help you solve problems and generate the right commands for your workflow.</p>
    <div>
        <a href="ext-fix.php" class="btn btn-danger" style="margin-right: 1rem;">Fix Git Errors</a>
        <a href="ext-quick.php" class="btn btn-success">Generate Commands</a>
    </div>
</div>

<?php includeFooter(); ?>
