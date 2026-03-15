<?php
/**
 * Git Quick Flow Generator
 * Interactive wizard for generating Git commands
 */

class GitQuickFlow {
    
    public static function getFlowSteps() {
        return [
            'start' => [
                'question' => 'What do you want to do?',
                'options' => [
                    'init' => 'Initialize a new repository',
                    'clone' => 'Clone an existing repository',
                    'commit' => 'Make a commit',
                    'branch' => 'Work with branches',
                    'remote' => 'Work with remotes',
                    'tag' => 'Create tags',
                    'undo' => 'Undo changes'
                ]
            ],
            'init' => [
                'question' => 'Repository initialization options:',
                'options' => [
                    'basic' => 'Basic initialization',
                    'with_remote' => 'Initialize and add remote',
                    'bare' => 'Create bare repository'
                ]
            ],
            'clone' => [
                'question' => 'Clone options:',
                'options' => [
                    'https' => 'Clone via HTTPS',
                    'ssh' => 'Clone via SSH',
                    'shallow' => 'Shallow clone (latest commit only)'
                ]
            ],
            'commit' => [
                'question' => 'What type of commit?',
                'options' => [
                    'add_all' => 'Add all changes and commit',
                    'add_specific' => 'Add specific files and commit',
                    'amend' => 'Amend last commit'
                ]
            ],
            'branch' => [
                'question' => 'Branch operations:',
                'options' => [
                    'create' => 'Create new branch',
                    'switch' => 'Switch to existing branch',
                    'merge' => 'Merge branches',
                    'delete' => 'Delete branch'
                ]
            ],
            'remote' => [
                'question' => 'Remote operations:',
                'options' => [
                    'add' => 'Add remote',
                    'push' => 'Push to remote',
                    'pull' => 'Pull from remote',
                    'fetch' => 'Fetch from remote'
                ]
            ],
            'tag' => [
                'question' => 'Tag operations:',
                'options' => [
                    'create' => 'Create tag',
                    'push_tags' => 'Push tags to remote',
                    'delete' => 'Delete tag'
                ]
            ],
            'undo' => [
                'question' => 'What do you want to undo?',
                'options' => [
                    'unstage' => 'Unstage files',
                    'last_commit' => 'Undo last commit',
                    'file_changes' => 'Discard file changes',
                    'reset_hard' => 'Reset to previous commit (dangerous)'
                ]
            ]
        ];
    }
    
    public static function generateCommands($flow, $params = []) {
        $commands = [];
        
        switch ($flow) {
            case 'init_basic':
                $commands[] = 'git init';
                break;
                
            case 'init_with_remote':
                $commands[] = 'git init';
                $commands[] = 'git remote add origin <repository-url>';
                break;
                
            case 'init_bare':
                $commands[] = 'git init --bare';
                break;
                
            case 'clone_https':
                $commands[] = 'git clone https://github.com/username/repository.git';
                break;
                
            case 'clone_ssh':
                $commands[] = 'git clone git@github.com:username/repository.git';
                break;
                
            case 'clone_shallow':
                $commands[] = 'git clone --depth 1 <repository-url>';
                break;
                
            case 'commit_add_all':
                $commands[] = 'git add .';
                $commands[] = 'git commit -m "Your commit message"';
                break;
                
            case 'commit_add_specific':
                $commands[] = 'git add <file1> <file2>';
                $commands[] = 'git commit -m "Your commit message"';
                break;
                
            case 'commit_amend':
                $commands[] = 'git commit --amend -m "Updated commit message"';
                break;
                
            case 'branch_create':
                $commands[] = 'git checkout -b <new-branch-name>';
                break;
                
            case 'branch_switch':
                $commands[] = 'git checkout <branch-name>';
                break;
                
            case 'branch_merge':
                $commands[] = 'git checkout main';
                $commands[] = 'git merge <branch-name>';
                break;
                
            case 'branch_delete':
                $commands[] = 'git branch -d <branch-name>';
                break;
                
            case 'remote_add':
                $commands[] = 'git remote add origin <repository-url>';
                break;
                
            case 'remote_push':
                $commands[] = 'git push origin <branch-name>';
                break;
                
            case 'remote_pull':
                $commands[] = 'git pull origin <branch-name>';
                break;
                
            case 'remote_fetch':
                $commands[] = 'git fetch origin';
                break;
                
            case 'tag_create':
                $commands[] = 'git tag <tag-name>';
                $commands[] = 'git tag -a <tag-name> -m "Tag message"  # Annotated tag';
                break;
                
            case 'tag_push_tags':
                $commands[] = 'git push origin --tags';
                break;
                
            case 'tag_delete':
                $commands[] = 'git tag -d <tag-name>';
                $commands[] = 'git push origin :refs/tags/<tag-name>  # Delete from remote';
                break;
                
            case 'undo_unstage':
                $commands[] = 'git reset HEAD <file>';
                $commands[] = 'git reset HEAD .  # Unstage all files';
                break;
                
            case 'undo_last_commit':
                $commands[] = 'git reset --soft HEAD~1  # Keep changes staged';
                $commands[] = 'git reset --mixed HEAD~1  # Keep changes unstaged';
                break;
                
            case 'undo_file_changes':
                $commands[] = 'git checkout -- <file>';
                $commands[] = 'git checkout -- .  # Discard all changes';
                break;
                
            case 'undo_reset_hard':
                $commands[] = 'git reset --hard HEAD~1  # WARNING: This will lose changes!';
                break;
                
            default:
                $commands[] = '# No commands generated for this flow';
        }
        
        return $commands;
    }
    
    public static function getCommandExplanation($flow) {
        $explanations = [
            'init_basic' => 'Initializes a new Git repository in the current directory.',
            'init_with_remote' => 'Initializes a new repository and adds a remote origin.',
            'init_bare' => 'Creates a bare repository (for servers, no working directory).',
            'clone_https' => 'Clones a repository using HTTPS protocol.',
            'clone_ssh' => 'Clones a repository using SSH protocol (requires SSH key setup).',
            'clone_shallow' => 'Creates a shallow clone with only the latest commit history.',
            'commit_add_all' => 'Stages all changes and creates a commit.',
            'commit_add_specific' => 'Stages specific files and creates a commit.',
            'commit_amend' => 'Modifies the last commit message or adds changes to it.',
            'branch_create' => 'Creates and switches to a new branch.',
            'branch_switch' => 'Switches to an existing branch.',
            'branch_merge' => 'Merges a branch into the main branch.',
            'branch_delete' => 'Deletes a branch (only if it has been merged).',
            'remote_add' => 'Adds a remote repository URL.',
            'remote_push' => 'Pushes local commits to the remote repository.',
            'remote_pull' => 'Pulls and merges changes from the remote repository.',
            'remote_fetch' => 'Downloads changes from remote without merging.',
            'tag_create' => 'Creates a tag to mark a specific commit.',
            'tag_push_tags' => 'Pushes all local tags to the remote repository.',
            'tag_delete' => 'Deletes a tag locally and from remote.',
            'undo_unstage' => 'Removes files from the staging area.',
            'undo_last_commit' => 'Undoes the last commit while preserving changes.',
            'undo_file_changes' => 'Discards changes to specific files.',
            'undo_reset_hard' => 'Resets to a previous commit and discards all changes.'
        ];
        
        return $explanations[$flow] ?? 'No explanation available.';
    }
}
?>
