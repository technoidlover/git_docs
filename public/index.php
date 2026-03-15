<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/lib/helpers.php';

$title = 'GitLearn - Master Git Version Control | Free Git Tutorial & Commands Reference';
$metaDescription = 'Learn Git version control with GitLearn - Free comprehensive tutorials, Git commands reference, troubleshooting guides, and interactive tools for developers of all levels.';
$metaKeywords = 'git tutorial, learn git, git commands, version control, git reference, git troubleshooting, git for beginners, git advanced, git workflow, developers';
$currentPage = getCurrentPage();

includeHeader($title);
?>

<div class="page-header">
    <h1>Welcome to GitLearn</h1>
    <p>A comprehensive educational platform for mastering Git version control</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1rem;">About GitLearn</h2>
        <p>GitLearn is a <strong>non-profit educational project</strong> created by <strong>Nodesign Co., Ltd.</strong> Our mission is to provide free, accessible resources for learning Git version control.</p>
        <p>Whether you're a beginner just starting with version control or an experienced developer looking to solve specific Git problems, GitLearn has the tools and resources you need.</p>
        
        <h3 style="margin-top: 2rem; margin-bottom: 1rem;">What We Offer:</h3>
        <ul style="margin-left: 2rem; margin-bottom: 2rem;">
            <li><strong>Comprehensive Git Documentation</strong> - Learn all Git commands with examples</li>
            <li><strong>Error Diagnosis Tool</strong> - Paste your Git errors and get instant solutions</li>
            <li><strong>Interactive Command Generator</strong> - Get the right Git commands for your workflow</li>
            <li><strong>Community Support</strong> - Ask questions and get help from our team</li>
        </ul>
        
        <a href="git-docs.php" class="btn">Start Learning Git</a>
    </div>
    
    <div class="card">
        <h2 style="color: #667eea; margin-bottom: 1rem;">Quick Access</h2>
        
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">📚 Git Documentation</h3>
            <p>Browse our comprehensive collection of Git commands with syntax, examples, and official documentation links.</p>
            <a href="git-docs.php" class="btn btn-secondary">Browse Commands</a>
        </div>
        
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">🔧 Fix Git Errors</h3>
            <p>Paste your Git error message and get instant diagnosis with step-by-step solutions.</p>
            <a href="ext-fix.php" class="btn btn-secondary">Fix Errors</a>
        </div>
        
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">⚡ Quick Commands</h3>
            <p>Interactive wizard to generate the exact Git commands you need for your workflow.</p>
            <a href="ext-quick.php" class="btn btn-secondary">Generate Commands</a>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">💬 Get Support</h3>
            <p>Have questions? Need help? Our support team is here to assist you.</p>
            <a href="support.php" class="btn btn-secondary">Contact Support</a>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem; text-align: center;">Why Learn Git?</h2>
    
    <div class="grid grid-3">
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🔄</div>
            <h3 style="margin-bottom: 1rem;">Version Control</h3>
            <p>Track changes to your code over time and never lose your work again. Git keeps a complete history of your project.</p>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">👥</div>
            <h3 style="margin-bottom: 1rem;">Collaboration</h3>
            <p>Work seamlessly with teams of any size. Git enables multiple developers to work on the same project without conflicts.</p>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🌿</div>
            <h3 style="margin-bottom: 1rem;">Branching</h3>
            <p>Create independent lines of development for features, experiments, or bug fixes without affecting the main codebase.</p>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">☁️</div>
            <h3 style="margin-bottom: 1rem;">Distributed</h3>
            <p>Every Git repository is a full backup. Work offline and sync with remote repositories when you're ready.</p>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
            <h3 style="margin-bottom: 1rem;">History & Blame</h3>
            <p>See exactly what changed, when it changed, and who changed it. Perfect for debugging and understanding code evolution.</p>
        </div>
        
        <div style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🏷️</div>
            <h3 style="margin-bottom: 1rem;">Tagging & Releases</h3>
            <p>Mark important milestones in your project history and create stable release points for your software.</p>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem; text-align: center;">Getting Started</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">🆕 New to Git?</h3>
            <p>If you're completely new to Git, start with our basics section:</p>
            <ol style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Learn what Git is and why it's important</li>
                <li>Install Git on your system</li>
                <li>Configure your Git environment</li>
                <li>Create your first repository</li>
                <li>Make your first commit</li>
            </ol>
            <a href="git-docs.php#basics" class="btn">Start with Basics</a>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">🔥 Having Git Problems?</h3>
            <p>Already using Git but running into issues? We can help:</p>
            <ul style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Paste your error message for instant diagnosis</li>
                <li>Get step-by-step solutions with explanations</li>
                <li>Learn how to prevent similar issues</li>
                <li>Access official documentation references</li>
            </ul>
            <a href="ext-fix.php" class="btn btn-danger">Fix Git Errors</a>
        </div>
    </div>
</div>

<div class="card text-center">
    <h2 style="color: #667eea; margin-bottom: 1rem;">Ready to Master Git?</h2>
    <p style="font-size: 1.2rem; margin-bottom: 2rem;">Join thousands of developers who have improved their Git skills with GitLearn</p>
    <div>
        <a href="git-docs.php" class="btn" style="margin-right: 1rem;">Browse Documentation</a>
        <a href="ext-quick.php" class="btn btn-success">Generate Commands</a>
    </div>
</div>

<!-- Additional Structured Data for SEO -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Course",
    "name": "Git Version Control Mastery",
    "description": "Comprehensive Git tutorial covering all aspects of version control for developers",
    "provider": {
        "@type": "Organization",
        "name": "GitLearn",
        "url": "<?php echo getBaseUrl(); ?>"
    },
    "courseMode": "online",
    "isAccessibleForFree": true,
    "educationalLevel": "Beginner to Advanced",
    "about": {
        "@type": "Thing",
        "name": "Git Version Control"
    },
    "teaches": [
        "Git commands and workflows",
        "Version control best practices",
        "Git troubleshooting and error resolution",
        "Collaborative development with Git"
    ],
    "audience": {
        "@type": "Audience",
        "name": "Software Developers"
    }
}
</script>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "What is GitLearn?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "GitLearn is a free educational platform for learning Git version control, offering comprehensive tutorials, command references, and troubleshooting tools."
            }
        },
        {
            "@type": "Question",
            "name": "Is GitLearn free to use?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, GitLearn is completely free. It's a non-profit educational project created to provide accessible Git learning resources."
            }
        },
        {
            "@type": "Question",
            "name": "What Git topics does GitLearn cover?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "GitLearn covers all Git topics from basic commands to advanced workflows, including troubleshooting, branching, merging, and collaborative development."
            }
        }
    ]
}
</script>

<?php includeFooter(); ?>
