<?php
$page_title = "Sign In";
require_once '../includes/header_no_nav.php'; // We need a version without the main nav or just handle it in header.php
?>

<div class="min-h-screen grid md:grid-cols-2 bg-background">
    <div class="hidden md:block relative overflow-hidden bg-primary">
        <div class="absolute inset-0 bg-black/40 z-10"></div>
        <img 
            src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&q=80&w=1600" 
            alt="Salon" 
            class="absolute inset-0 w-full h-full object-cover"
        />
        <div class="absolute inset-0 z-20 flex flex-col justify-between p-12 text-white">
            <a href="../index.php" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                <i data-lucide="arrow-left" class="h-5 w-5"></i> Back to Home
            </a>
            <div>
                <h1 class="text-5xl font-display font-bold mb-4">Elevate your style.</h1>
                <p class="text-xl text-white/80 max-w-md">Sign in to manage your appointments, discover new looks, and connect with top stylists.</p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-center p-8">
        <div class="w-full max-w-md space-y-8">
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <a href="../index.php" class="md:hidden flex items-center mb-8">
                    <img src="../includes/images/logo.png" alt="Cutting Edges Logo" class="h-10 sm:h-12 w-auto object-contain">
                </a>
                <h2 class="text-3xl font-bold tracking-tight">Welcome back</h2>
                <p class="text-muted-foreground mt-2">Enter your credentials to access your account</p>
            </div>

            <form id="loginForm" class="space-y-6 mt-8">
                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium leading-none">Email</label>
                    <input 
                        id="email" 
                        name="email"
                        type="email" 
                        placeholder="hello@example.com" 
                        required
                        class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    />
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-sm font-medium leading-none">Password</label>
                        <a href="#" class="text-sm font-medium text-primary hover:underline">Forgot password?</a>
                    </div>
                    <input 
                        id="password" 
                        name="password"
                        type="password" 
                        placeholder="••••••••"
                        required
                        class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    />
                </div>

                <div id="error-message" class="hidden p-3 rounded-lg bg-destructive/10 text-destructive text-sm"></div>

                <button type="submit" id="submitBtn" class="inline-flex items-center justify-center whitespace-nowrap rounded-xl text-lg font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-12 w-full">
                    <span>Sign In</span>
                </button>
            </form>

            <p class="text-center text-muted-foreground">
                Don't have an account? 
                <a href="register.php" class="font-semibold text-primary hover:underline">Sign up for free</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const submitBtn = document.getElementById('submitBtn');
        const errorMsg = document.getElementById('error-message');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i data-lucide="loader-2" class="mr-2 h-5 w-5 animate-spin"></i> Loading...';
        lucide.createIcons();
        errorMsg.classList.add('hidden');

        try {
            const response = await fetch('../api/auth.php?action=login', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                const user = result.user;
                if (user.role === 'super_admin') window.location.href = 'super_admin_dashboard.php';
                else if (user.role === 'salon_admin') window.location.href = 'admin_dashboard.php';
                else window.location.href = 'dashboard.php';
            } else {
                errorMsg.textContent = result.message || 'Login failed';
                errorMsg.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Sign In';
            }
        } catch (error) {
            errorMsg.textContent = 'An error occurred. Please try again.';
            errorMsg.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Sign In';
        }
    });

    // Initialize Lucide icons
    lucide.createIcons();
</script>

<?php require_once '../includes/footer_no_nav.php'; ?>
