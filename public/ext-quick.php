<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/lib/helpers.php';
require_once __DIR__ . '/../app/lib/quick_flow.php';

$title = 'Quick Git Commands - Interactive Generator | GitLearn';
$currentPage = getCurrentPage();

startSession();

$flowSteps = GitQuickFlow::getFlowSteps();
$selectedFlow = $_GET['flow'] ?? '';
$generatedCommands = [];
$explanation = '';

if (!empty($selectedFlow)) {
    $generatedCommands = GitQuickFlow::generateCommands($selectedFlow);
    $explanation = GitQuickFlow::getCommandExplanation($selectedFlow);
}

includeHeader($title);
?>

<div class="page-header">
    <h1>Quick Git Commands</h1>
    <p>Interactive wizard to generate the exact Git commands you need for your workflow</p>
</div>

<?php if (empty($selectedFlow)): ?>
<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">What do you want to do?</h2>
    <p style="margin-bottom: 2rem;">Choose your Git task below and we'll generate the exact commands you need:</p>
    
    <div class="grid grid-2">
        <?php foreach ($flowSteps['start']['options'] as $key => $option): ?>
        <a href="?flow=<?php echo $key; ?>" class="card" style="text-decoration: none; color: inherit; transition: all 0.3s ease;">
            <h3 style="color: #667eea; margin-bottom: 1rem;">
                <?php
                $icons = [
                    'init' => '🆕',
                    'clone' => '📥',
                    'commit' => '💾',
                    'branch' => '🌿',
                    'remote' => '☁️',
                    'tag' => '🏷️',
                    'undo' => '↩️'
                ];
                echo $icons[$key] ?? '📝';
                ?>
                <?php echo htmlspecialchars($option); ?>
            </h3>
            <p style="color: #666;">Click to see available options and generate commands</p>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<?php else: ?>

<?php if (isset($flowSteps[$selectedFlow])): ?>
<!-- Show sub-options for the selected flow -->
<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">
        <?php echo htmlspecialchars($flowSteps[$selectedFlow]['question']); ?>
    </h2>
    
    <div class="grid grid-2">
        <?php foreach ($flowSteps[$selectedFlow]['options'] as $subKey => $subOption): ?>
        <a href="?flow=<?php echo $selectedFlow . '_' . $subKey; ?>" class="card" style="text-decoration: none; color: inherit;">
            <h3 style="color: #667eea; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($subOption); ?>
            </h3>
            <p style="color: #666;">Click to generate commands</p>
        </a>
        <?php endforeach; ?>
    </div>
    
    <div style="margin-top: 2rem; text-align: center;">
        <a href="ext-quick.php" class="btn btn-secondary">← Back to Main Menu</a>
    </div>
</div>

<?php else: ?>
<!-- Show generated commands -->
<div class="card" style="border-left: 4px solid #28a745;">
    <h2 style="color: #28a745; margin-bottom: 2rem;">✅ Generated Commands</h2>
    
    <?php if (!empty($explanation)): ?>
    <div style="background: #d4edda; padding: 1.5rem; border-radius: 5px; margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1rem; color: #155724;">📋 What this does:</h3>
        <p><?php echo htmlspecialchars($explanation); ?></p>
    </div>
    <?php endif; ?>
    
    <div style="background: #2d3748; color: #e2e8f0; padding: 1.5rem; border-radius: 5px; position: relative;">
        <button 
            onclick="copyCommands()" 
            style="position: absolute; top: 10px; right: 10px; background: #4a5568; color: white; border: none; padding: 5px 15px; border-radius: 3px; cursor: pointer; font-size: 12px;"
            id="copyBtn"
        >
            Copy All
        </button>
        
        <pre style="background: none; color: inherit; padding: 0; margin: 0;"><code><?php echo htmlspecialchars(implode("\n", $generatedCommands)); ?></code></pre>
    </div>
    
    <div style="margin-top: 2rem;">
        <h3 style="margin-bottom: 1rem; color: #495057;">💡 Usage Tips:</h3>
        <ul style="margin-left: 2rem;">
            <li>Replace placeholders like <code>&lt;repository-url&gt;</code>, <code>&lt;branch-name&gt;</code>, etc. with actual values</li>
            <li>Run these commands in your terminal/command prompt</li>
            <li>Make sure you're in the correct directory before running the commands</li>
            <li>Some commands may require additional setup (like SSH keys for remote repositories)</li>
        </ul>
    </div>
    
    <div style="margin-top: 2rem; text-align: center;">
        <a href="ext-quick.php" class="btn btn-secondary" style="margin-right: 1rem;">← Generate More Commands</a>
        <a href="git-docs.php" class="btn">📚 Learn More About These Commands</a>
    </div>
</div>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Command Breakdown</h2>
    
    <?php foreach ($generatedCommands as $index => $command): ?>
        <?php if (strpos($command, '#') === 0): continue; endif; // Skip comments ?>
        <div style="margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #e9ecef;">
            <h4 style="margin-bottom: 1rem; color: #495057;">
                Step <?php echo $index + 1; ?>: <code style="font-size: 1rem;"><?php echo htmlspecialchars($command); ?></code>
            </h4>
            
            <?php
            // Simple explanations for common commands
            $commandExplanations = [
                'git init' => 'Creates a new Git repository in the current directory.',
                'git clone' => 'Downloads a complete copy of a repository from a remote source.',
                'git add' => 'Stages files for the next commit (prepares them to be saved).',
                'git commit' => 'Saves staged changes to the repository with a descriptive message.',
                'git push' => 'Uploads local commits to a remote repository.',
                'git pull' => 'Downloads and merges changes from a remote repository.',
                'git fetch' => 'Downloads changes from remote without merging them.',
                'git checkout' => 'Switches between branches or restores files.',
                'git merge' => 'Combines changes from one branch into another.',
                'git branch' => 'Creates, lists, or deletes branches.',
                'git remote' => 'Manages remote repository connections.',
                'git tag' => 'Creates labels for specific commits (usually for releases).',
                'git reset' => 'Undoes changes or moves the current branch pointer.',
                'git status' => 'Shows the current state of your working directory and staging area.'
            ];
            
            $baseCommand = explode(' ', trim($command))[0] . ' ' . (explode(' ', trim($command))[1] ?? '');
            $explanation = $commandExplanations[$baseCommand] ?? 'Executes a Git operation.';
            ?>
            
            <p style="color: #666;"><?php echo htmlspecialchars($explanation); ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>
<?php endif; ?>

<div class="card">
    <h2 style="color: #667eea; margin-bottom: 2rem;">Common Git Workflows</h2>
    
    <div class="grid grid-2">
        <div>
            <h3 style="margin-bottom: 1rem;">🔄 Basic Workflow</h3>
            <ol style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Make changes to your files</li>
                <li>Check status: <code>git status</code></li>
                <li>Stage changes: <code>git add .</code></li>
                <li>Commit: <code>git commit -m "message"</code></li>
                <li>Push: <code>git push origin main</code></li>
            </ol>
            <a href="?flow=commit" class="btn btn-secondary">Generate Commit Commands</a>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">🌿 Feature Branch Workflow</h3>
            <ol style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Create feature branch</li>
                <li>Make and commit changes</li>
                <li>Push feature branch</li>
                <li>Create pull request</li>
                <li>Merge to main branch</li>
            </ol>
            <a href="?flow=branch" class="btn btn-secondary">Generate Branch Commands</a>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">📥 Starting New Project</h3>
            <ol style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Initialize repository</li>
                <li>Add remote origin</li>
                <li>Create initial commit</li>
                <li>Push to remote</li>
            </ol>
            <a href="?flow=init" class="btn btn-secondary">Generate Init Commands</a>
        </div>
        
        <div>
            <h3 style="margin-bottom: 1rem;">↩️ Fixing Mistakes</h3>
            <ol style="margin-left: 2rem; margin-bottom: 1rem;">
                <li>Identify what needs to be undone</li>
                <li>Choose appropriate reset method</li>
                <li>Apply the undo operation</li>
                <li>Verify the result</li>
            </ol>
            <a href="?flow=undo" class="btn btn-secondary">Generate Undo Commands</a>
        </div>
    </div>
</div>

<div class="card text-center">
    <h2 style="color: #667eea; margin-bottom: 1rem;">Need Help Understanding Git?</h2>
    <p style="margin-bottom: 2rem;">Check out our comprehensive documentation or get support if you're stuck.</p>
    <div>
        <a href="git-docs.php" class="btn btn-secondary" style="margin-right: 1rem;">📚 Browse Documentation</a>
        <a href="support.php" class="btn">💬 Get Support</a>
    </div>
</div>

<script>
function copyCommands() {
    const codeBlock = document.querySelector('pre code');
    const text = codeBlock.textContent;
    
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.textContent = 'Copied!';
        btn.style.background = '#28a745';
        
        setTimeout(() => {
            btn.textContent = 'Copy All';
            btn.style.background = '#4a5568';
        }, 2000);
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        
        const btn = document.getElementById('copyBtn');
        btn.textContent = 'Copied!';
        setTimeout(() => {
            btn.textContent = 'Copy All';
        }, 2000);
    });
}
</script>

<?php includeFooter(); ?>
