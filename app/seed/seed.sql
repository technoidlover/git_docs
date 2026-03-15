-- GitLearn Database Schema and Seed Data
-- This file creates the database structure and populates initial data
-- Updated to work with remote MySQL server

-- Select the database
USE gitlearn;

-- Drop existing tables if they exist (clean setup)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS support_messages;
DROP TABLE IF EXISTS git_faq;
SET FOREIGN_KEY_CHECKS = 1;

-- Create support_messages table
CREATE TABLE support_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(500) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'answered', 'closed') DEFAULT 'pending',
    admin_response TEXT NULL,
    admin_name VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Create git_faq table
CREATE TABLE git_faq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(500) NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    tags VARCHAR(500) DEFAULT '',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_sort_order (sort_order)
);

-- Insert Git FAQ data
INSERT INTO git_faq (question, answer, category, tags, sort_order) VALUES
-- Basics
('What is Git?', 'Git is a distributed version control system that tracks changes in source code during software development. It allows multiple developers to work on the same project efficiently.', 'basics', 'git, version control, introduction', 1),
('How do I install Git?', 'You can download Git from https://git-scm.com/downloads. Choose the version for your operating system (Windows, macOS, or Linux) and follow the installation instructions.', 'basics', 'installation, setup', 2),
('How do I configure Git after installation?', 'Set your name and email with: <code>git config --global user.name "Your Name"</code> and <code>git config --global user.email "your.email@example.com"</code>', 'basics', 'configuration, setup', 3),
('What is a Git repository?', 'A Git repository is a directory that contains your project files and the entire history of changes. It can be local (on your computer) or remote (on a server like GitHub).', 'basics', 'repository, repo', 4),

-- Getting Started
('How do I create a new Git repository?', 'Use <code>git init</code> in your project directory to initialize a new Git repository, or <code>git clone &lt;url&gt;</code> to copy an existing repository.', 'getting-started', 'init, clone, repository', 1),
('How do I check the status of my repository?', 'Use <code>git status</code> to see which files have been modified, staged, or are untracked.', 'getting-started', 'status, files', 2),
('How do I add files to staging area?', 'Use <code>git add &lt;filename&gt;</code> for specific files or <code>git add .</code> to add all modified files to the staging area.', 'getting-started', 'add, staging', 3),
('How do I commit changes?', 'Use <code>git commit -m "Your commit message"</code> to save your staged changes with a descriptive message.', 'getting-started', 'commit, save', 4),
('How do I see commit history?', 'Use <code>git log</code> to view the commit history, or <code>git log --oneline</code> for a compact view.', 'getting-started', 'log, history', 5),

-- Branches
('What is a Git branch?', 'A branch is an independent line of development. It allows you to work on features without affecting the main codebase.', 'branches', 'branch, development', 1),
('How do I create a new branch?', 'Use <code>git branch &lt;branch-name&gt;</code> to create a branch, or <code>git checkout -b &lt;branch-name&gt;</code> to create and switch to it immediately.', 'branches', 'create, branch', 2),
('How do I switch between branches?', 'Use <code>git checkout &lt;branch-name&gt;</code> or the newer <code>git switch &lt;branch-name&gt;</code> command.', 'branches', 'switch, checkout', 3),
('How do I merge branches?', 'Switch to the target branch (usually main) with <code>git checkout main</code>, then use <code>git merge &lt;branch-name&gt;</code>.', 'branches', 'merge, combine', 4),
('How do I delete a branch?', 'Use <code>git branch -d &lt;branch-name&gt;</code> to delete a merged branch, or <code>git branch -D &lt;branch-name&gt;</code> to force delete.', 'branches', 'delete, remove', 5),

-- Remote Repositories
('What is a remote repository?', 'A remote repository is a version of your project hosted on a server (like GitHub, GitLab) that allows collaboration with other developers.', 'remotes', 'remote, server, collaboration', 1),
('How do I add a remote repository?', 'Use <code>git remote add origin &lt;repository-url&gt;</code> to add a remote named "origin".', 'remotes', 'add, origin', 2),
('How do I push changes to remote?', 'Use <code>git push origin &lt;branch-name&gt;</code> to upload your commits to the remote repository.', 'remotes', 'push, upload', 3),
('How do I pull changes from remote?', 'Use <code>git pull origin &lt;branch-name&gt;</code> to download and merge changes from the remote repository.', 'remotes', 'pull, download', 4),
('What is the difference between fetch and pull?', '<code>git fetch</code> downloads changes without merging them, while <code>git pull</code> downloads and automatically merges changes.', 'remotes', 'fetch, pull, difference', 5),

-- Common Issues
('How do I undo the last commit?', 'Use <code>git reset --soft HEAD~1</code> to undo the commit but keep changes staged, or <code>git reset --hard HEAD~1</code> to discard changes completely.', 'troubleshooting', 'undo, reset, commit', 1),
('How do I discard changes to a file?', 'Use <code>git checkout -- &lt;filename&gt;</code> or <code>git restore &lt;filename&gt;</code> to discard unstaged changes.', 'troubleshooting', 'discard, restore', 2),
('How do I resolve merge conflicts?', 'Open the conflicted files, look for conflict markers (&lt;&lt;&lt;&lt;&lt;&lt;&lt;, =======, &gt;&gt;&gt;&gt;&gt;&gt;&gt;), edit to resolve conflicts, then <code>git add</code> and <code>git commit</code>.', 'troubleshooting', 'conflict, merge, resolve', 3),
('How do I unstage files?', 'Use <code>git reset HEAD &lt;filename&gt;</code> or <code>git restore --staged &lt;filename&gt;</code> to remove files from staging area.', 'troubleshooting', 'unstage, reset', 4),
('What if I forgot to add files to my commit?', 'Add the files with <code>git add &lt;filename&gt;</code>, then use <code>git commit --amend</code> to add them to the last commit.', 'troubleshooting', 'amend, forgot, files', 5),

-- Advanced
('What is rebasing?', 'Rebasing rewrites commit history by moving commits to a new base. Use <code>git rebase &lt;branch&gt;</code> to rebase current branch onto another.', 'advanced', 'rebase, history', 1),
('How do I create and use tags?', 'Create a tag with <code>git tag &lt;tag-name&gt;</code> or annotated tag with <code>git tag -a &lt;tag-name&gt; -m "message"</code>. Push tags with <code>git push origin --tags</code>.', 'advanced', 'tags, version', 2),
('What is cherry-picking?', 'Cherry-picking applies a specific commit from one branch to another. Use <code>git cherry-pick &lt;commit-hash&gt;</code>.', 'advanced', 'cherry-pick, commit', 3),
('How do I view differences between commits?', 'Use <code>git diff</code> for unstaged changes, <code>git diff --staged</code> for staged changes, or <code>git diff &lt;commit1&gt; &lt;commit2&gt;</code> between commits.', 'advanced', 'diff, compare', 4),
('How do I stash changes temporarily?', 'Use <code>git stash</code> to temporarily save changes, <code>git stash pop</code> to restore them, or <code>git stash list</code> to see all stashes.', 'advanced', 'stash, temporary', 5);

-- Insert some sample support messages for testing
INSERT INTO support_messages (name, email, subject, message, status) VALUES
('John Doe', 'john@example.com', 'Question about branching', 'I''m having trouble understanding how to work with branches. Can you help?', 'pending'),
('Jane Smith', 'jane@example.com', 'Merge conflict help', 'I keep getting merge conflicts and don''t know how to resolve them properly.', 'pending'),
('Bob Wilson', 'bob@example.com', 'Great tutorial!', 'Thank you for this amazing Git learning resource. It has helped me a lot!', 'answered');
