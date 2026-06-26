    </main>
    <footer class="border-t py-12 bg-secondary/30">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center mb-6">
                        <img src="<?php echo BASE_URL; ?>/includes/images/logo.png" alt="Cutting Edges Logo" class="h-10 sm:h-12 w-auto object-contain">
                    </div>
                    <p class="text-muted-foreground max-w-sm">
                        The world's premium destination for beauty and grooming services. Experience excellence in every cut.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Platform</h4>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li><a href="#" class="hover:text-foreground">Find a Salon</a></li>
                        <li><a href="#" class="hover:text-foreground">Join as Partner</a></li>
                        <li><a href="#" class="hover:text-foreground">Bookings</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li><a href="#" class="hover:text-foreground">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-foreground">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-foreground">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-border/50 text-center text-sm text-muted-foreground">
                <p>&copy; <?php echo date('Y'); ?> LuxeSalon. All rights reserved.</p>
            </div>
        </div>
    </footer>
<?php if (isset($current_user)): ?>
    <!-- Change Password Modal -->
    <div id="changePasswordModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 hidden backdrop-blur-sm p-4">
        <div class="bg-card w-full max-w-md rounded-3xl overflow-hidden shadow-2xl relative">
            <button onclick="document.getElementById('changePasswordModal').classList.add('hidden')" class="absolute top-4 right-4 text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
            <div class="p-8">
                <h2 class="font-display text-2xl font-bold mb-6">Change Password</h2>
                <form id="changePasswordForm" class="space-y-4 text-left">
                    <input type="hidden" name="action" value="change_password">
                    <input type="hidden" name="role" value="<?php echo htmlspecialchars($current_user['role']); ?>">
                    
                    <div class="space-y-2">
                        <label class="text-sm font-medium">Current Password</label>
                        <input type="password" name="current_password" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-sm font-medium">New Password</label>
                        <input type="password" name="new_password" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-sm font-medium">Confirm New Password</label>
                        <input type="password" name="confirm_password" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    
                    <div id="cp-message" class="hidden p-3 rounded-lg text-sm"></div>
                    
                    <button type="submit" id="cpBtn" class="w-full h-12 bg-primary text-primary-foreground rounded-xl text-lg font-medium hover:opacity-90 transition-opacity mt-4">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('openChangePassword', function() {
            document.getElementById('changePasswordModal').classList.remove('hidden');
        });

        document.getElementById('changePasswordForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const msgEl = document.getElementById('cp-message');
            const btn = document.getElementById('cpBtn');
            const newPwd = formData.get('new_password');
            const confirmPwd = formData.get('confirm_password');
            
            if (newPwd !== confirmPwd) {
                msgEl.textContent = "Passwords do not match.";
                msgEl.className = "p-3 rounded-lg text-sm bg-destructive/10 text-destructive block";
                return;
            }
            
            btn.disabled = true;
            btn.textContent = "Updating...";
            
            try {
                const response = await fetch('<?php echo BASE_URL; ?>/api/auth.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (response.ok) {
                    msgEl.textContent = result.message;
                    msgEl.className = "p-3 rounded-lg text-sm bg-green-500/10 text-green-600 block";
                    setTimeout(() => {
                        document.getElementById('changePasswordModal').classList.add('hidden');
                        this.reset();
                        msgEl.classList.add('hidden');
                    }, 2000);
                } else {
                    msgEl.textContent = result.message || "Failed to update password.";
                    msgEl.className = "p-3 rounded-lg text-sm bg-destructive/10 text-destructive block";
                }
            } catch (err) {
                msgEl.textContent = "An error occurred.";
                msgEl.className = "p-3 rounded-lg text-sm bg-destructive/10 text-destructive block";
            } finally {
                btn.disabled = false;
                btn.textContent = "Update Password";
            }
        });
    </script>
<?php endif; ?>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
