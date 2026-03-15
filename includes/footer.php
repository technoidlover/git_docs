        </div>
    </main>
    
    <footer style="background: #2d3748; color: white; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <div class="grid grid-3">
                <div>
                    <h3 style="margin-bottom: 1rem; color: #ffd700;">GitLearn</h3>
                    <p>A non-profit educational project by <strong>Nodesign Co., Ltd.</strong></p>
                    <p>Learn Git commands, solve common errors, and master version control.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem; color: #ffd700;">Quick Links</h4>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="git-docs.php" style="color: #e2e8f0; text-decoration: none;">Git Documentation</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="ext-fix.php" style="color: #e2e8f0; text-decoration: none;">Fix Git Errors</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="ext-quick.php" style="color: #e2e8f0; text-decoration: none;">Quick Commands</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="support.php" style="color: #e2e8f0; text-decoration: none;">Get Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem; color: #ffd700;">Resources</h4>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="https://git-scm.com/docs" target="_blank" style="color: #e2e8f0; text-decoration: none;">Official Git Docs</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="https://github.com" target="_blank" style="color: #e2e8f0; text-decoration: none;">GitHub</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="https://gitlab.com" target="_blank" style="color: #e2e8f0; text-decoration: none;">GitLab</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="https://stackoverflow.com/questions/tagged/git" target="_blank" style="color: #e2e8f0; text-decoration: none;">Git on Stack Overflow</a></li>
                    </ul>
                </div>
            </div>
            <hr style="margin: 2rem 0; border: none; border-top: 1px solid #4a5568;">
            <div style="text-align: center;">
                <p>&copy; <?php echo date('Y'); ?> GitLearn by Nodesign Co., Ltd. | Educational Non-Profit Project</p>
                <p style="margin-top: 0.5rem; font-size: 0.9rem; opacity: 0.8;">
                    Helping developers learn Git, one command at a time.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Simple JavaScript for form validation and UI enhancement
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 300);
                }, 5000);
            });
            
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Copy code blocks to clipboard
            document.querySelectorAll('pre code').forEach(block => {
                const button = document.createElement('button');
                button.textContent = 'Copy';
                button.style.cssText = 'position: absolute; top: 5px; right: 5px; background: #4a5568; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; font-size: 12px;';
                
                const pre = block.parentNode;
                pre.style.position = 'relative';
                pre.appendChild(button);
                
                button.addEventListener('click', () => {
                    navigator.clipboard.writeText(block.textContent).then(() => {
                        button.textContent = 'Copied!';
                        setTimeout(() => {
                            button.textContent = 'Copy';
                        }, 2000);
                    });
                });
            });
        });
    </script>
</body>
</html>
