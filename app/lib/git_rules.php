<?php
/**
 * Git Error Rules
 * Regex patterns and solutions for common Git errors
 */

class GitErrorRules {
    
    private static $errorRules = [
        [
            'pattern' => '/fatal: not a git repository/i',
            'diagnosis' => 'Not a Git Repository',
            'description' => 'The current directory is not initialized as a Git repository.',
            'solutions' => [
                'Initialize a new Git repository: <code>git init</code>',
                'Navigate to an existing Git repository directory',
                'Clone an existing repository: <code>git clone &lt;repository-url&gt;</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-init',
                'https://git-scm.com/docs/git-clone'
            ]
        ],
        [
            'pattern' => '/fatal: remote origin already exists/i',
            'diagnosis' => 'Remote Origin Already Exists',
            'description' => 'You are trying to add a remote named "origin" but it already exists.',
            'solutions' => [
                'Remove existing remote: <code>git remote remove origin</code>',
                'Use a different remote name: <code>git remote add &lt;name&gt; &lt;url&gt;</code>',
                'Update existing remote URL: <code>git remote set-url origin &lt;new-url&gt;</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-remote'
            ]
        ],
        [
            'pattern' => '/error: failed to push some refs/i',
            'diagnosis' => 'Push Rejected',
            'description' => 'Your push was rejected, usually because the remote has newer commits.',
            'solutions' => [
                'Pull the latest changes first: <code>git pull origin &lt;branch&gt;</code>',
                'Force push (dangerous): <code>git push --force-with-lease</code>',
                'Fetch and merge: <code>git fetch && git merge origin/&lt;branch&gt;</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-push',
                'https://git-scm.com/docs/git-pull'
            ]
        ],
        [
            'pattern' => '/merge conflict/i',
            'diagnosis' => 'Merge Conflict',
            'description' => 'Git cannot automatically merge changes and requires manual resolution.',
            'solutions' => [
                'Open conflicted files and resolve conflicts manually',
                'Use merge tools: <code>git mergetool</code>',
                'After resolving: <code>git add &lt;files&gt;</code> then <code>git commit</code>',
                'Abort merge: <code>git merge --abort</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-merge',
                'https://git-scm.com/book/en/v2/Git-Branching-Basic-Branching-and-Merging'
            ]
        ],
        [
            'pattern' => '/your branch is ahead of.*by \d+ commits?/i',
            'diagnosis' => 'Branch Ahead of Remote',
            'description' => 'Your local branch has commits that are not pushed to the remote.',
            'solutions' => [
                'Push your commits: <code>git push origin &lt;branch&gt;</code>',
                'Create a pull request if working with a team',
                'Reset to remote state: <code>git reset --hard origin/&lt;branch&gt;</code> (loses local commits)'
            ],
            'references' => [
                'https://git-scm.com/docs/git-push',
                'https://git-scm.com/docs/git-status'
            ]
        ],
        [
            'pattern' => '/your branch is behind.*by \d+ commits?/i',
            'diagnosis' => 'Branch Behind Remote',
            'description' => 'Your local branch is missing commits from the remote.',
            'solutions' => [
                'Pull the latest changes: <code>git pull origin &lt;branch&gt;</code>',
                'Fetch and fast-forward: <code>git fetch && git merge --ff-only origin/&lt;branch&gt;</code>',
                'Rebase your changes: <code>git pull --rebase origin &lt;branch&gt;</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-pull',
                'https://git-scm.com/docs/git-rebase'
            ]
        ],
        [
            'pattern' => '/fatal: refusing to merge unrelated histories/i',
            'diagnosis' => 'Unrelated Histories',
            'description' => 'Git refuses to merge branches that do not share a common ancestor.',
            'solutions' => [
                'Allow unrelated histories: <code>git pull --allow-unrelated-histories</code>',
                'Manually merge and resolve conflicts',
                'Start fresh by cloning the remote repository'
            ],
            'references' => [
                'https://git-scm.com/docs/git-pull'
            ]
        ],
        [
            'pattern' => '/error: pathspec.*did not match any file/i',
            'diagnosis' => 'File Not Found',
            'description' => 'The specified file or path does not exist in the repository.',
            'solutions' => [
                'Check file path and spelling',
                'Use <code>git status</code> to see available files',
                'Use <code>git ls-files</code> to list tracked files',
                'Add the file first: <code>git add &lt;file&gt;</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-status',
                'https://git-scm.com/docs/git-ls-files'
            ]
        ],
        [
            'pattern' => '/fatal: could not read from remote repository/i',
            'diagnosis' => 'Remote Access Denied',
            'description' => 'Cannot access the remote repository, usually due to authentication issues.',
            'solutions' => [
                'Check your SSH keys: <code>ssh -T git@github.com</code>',
                'Verify repository URL is correct',
                'Use HTTPS instead of SSH if having SSH issues',
                'Check your Git credentials'
            ],
            'references' => [
                'https://docs.github.com/en/authentication/connecting-to-github-with-ssh',
                'https://git-scm.com/docs/git-remote'
            ]
        ],
        [
            'pattern' => '/error: you need to resolve your current index first/i',
            'diagnosis' => 'Unresolved Index',
            'description' => 'There are unresolved conflicts or incomplete operations in the Git index.',
            'solutions' => [
                'Complete the current merge: resolve conflicts and commit',
                'Abort current operation: <code>git merge --abort</code> or <code>git rebase --abort</code>',
                'Reset the index: <code>git reset HEAD</code>',
                'Check status: <code>git status</code>'
            ],
            'references' => [
                'https://git-scm.com/docs/git-reset',
                'https://git-scm.com/docs/git-status'
            ]
        ]
    ];
    
    public static function diagnoseError($errorText) {
        $errorText = trim($errorText);
        
        if (empty($errorText)) {
            return null;
        }
        
        foreach (self::$errorRules as $rule) {
            if (preg_match($rule['pattern'], $errorText)) {
                return $rule;
            }
        }
        
        return [
            'pattern' => '',
            'diagnosis' => 'Unknown Git Error',
            'description' => 'This error is not recognized in our database. Please check the official Git documentation or search online for solutions.',
            'solutions' => [
                'Check Git status: <code>git status</code>',
                'Check Git configuration: <code>git config --list</code>',
                'Consult Git documentation: <a href="https://git-scm.com/docs" target="_blank">https://git-scm.com/docs</a>',
                'Search on Stack Overflow or GitHub issues'
            ],
            'references' => [
                'https://git-scm.com/docs',
                'https://stackoverflow.com/questions/tagged/git'
            ]
        ];
    }
    
    public static function getAllRules() {
        return self::$errorRules;
    }
}
?>
