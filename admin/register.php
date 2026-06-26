<?php
$page_title = "Create an Account";
require_once '../includes/header_no_nav.php';
?>

<div class="min-h-screen flex items-center justify-center p-4 bg-background">
    <div class="w-full max-w-2xl space-y-8 glass p-8 rounded-3xl shadow-xl">
        <a href="../index.php" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
            <i data-lucide="arrow-left" class="mr-2 h-4 w-4"></i> Back to Home
        </a>
        
        <div id="stepHeader">
            <h2 class="text-3xl font-display font-bold tracking-tight">Create an account</h2>
            <p class="text-muted-foreground mt-2">Join LuxeSalon to book or manage appointments.</p>
        </div>

        <form id="registerForm" class="space-y-6">
            <!-- Role Selection -->
            <div id="roleSelection" class="space-y-4">
                <label class="text-base font-medium">I am a...</label>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <input type="radio" name="role" value="customer" id="role_customer" class="peer sr-only" checked>
                        <label
                            for="role_customer"
                            class="flex flex-col items-center justify-between rounded-xl border-2 border-muted bg-popover p-4 hover:bg-accent hover:text-accent-foreground peer-checked:border-primary peer-checked:bg-primary/5 cursor-pointer transition-all"
                        >
                            <i data-lucide="user" class="mb-2 h-6 w-6"></i>
                            Customer
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="role" value="salon_admin" id="role_salon_admin" class="peer sr-only">
                        <label
                            for="role_salon_admin"
                            class="flex flex-col items-center justify-between rounded-xl border-2 border-muted bg-popover p-4 hover:bg-accent hover:text-accent-foreground peer-checked:border-primary peer-checked:bg-primary/5 cursor-pointer transition-all"
                        >
                            <i data-lucide="building" class="mb-2 h-6 w-6"></i>
                            Salon Owner
                        </label>
                    </div>
                </div>
            </div>

            <!-- Salon Multi-step Indicator (Hidden for Customer) -->
            <div id="stepIndicator" class="hidden grid grid-cols-2 gap-0 border-b border-border/50 mb-8">
                <div id="indicator1" class="py-4 text-center border-b-2 border-primary font-semibold text-primary">1. Basic Info</div>
                <div id="indicator2" class="py-4 text-center border-b-2 border-transparent text-muted-foreground font-medium">2. Location & Hours</div>
            </div>

            <!-- Step 1: Basic Info -->
            <div id="step1" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Customer Fields -->
                <div id="customerFields" class="md:col-span-2 space-y-4">
                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium leading-none">Full Name</label>
                        <input id="name" name="name" placeholder="Jane Doe" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" />
                    </div>
                    <div class="space-y-2">
                        <label for="customer_email" class="text-sm font-medium leading-none">Email Address</label>
                        <input id="customer_email" name="email" type="email" placeholder="jane@example.com" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" />
                    </div>
                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium leading-none">Password</label>
                        <input id="password" name="password" type="password" placeholder="••••••••" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" />
                    </div>
                </div>

                <!-- Shared/Salon Fields (Step 1) -->
                <div id="salonStep1Fields" class="hidden md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="salon_name" class="text-sm font-medium leading-none">Salon Name</label>
                        <input id="salon_name" name="salon_name" placeholder="Luxe Barber Shop" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                    <div class="space-y-2">
                        <label for="owner_name" class="text-sm font-medium leading-none">Owner Name</label>
                        <input id="owner_name" name="owner_name_display" placeholder="John Smith" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-medium leading-none">Email Address</label>
                        <input id="email" name="email" type="email" placeholder="owner@example.com" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                    <div class="space-y-2">
                        <label for="phone" class="text-sm font-medium leading-none">Phone Number</label>
                        <input id="phone" name="phone" placeholder="+91 98765 43210" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                </div>
            </div>

            <!-- Step 2: Location & Hours (Hidden initially) -->
            <div id="step2" class="hidden space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="opening_time" class="text-sm font-medium leading-none">Opening Time</label>
                        <input id="opening_time" name="opening_time" type="time" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" />
                    </div>
                    <div class="space-y-2">
                        <label for="closing_time" class="text-sm font-medium leading-none">Closing Time</label>
                        <input id="closing_time" name="closing_time" type="time" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" />
                    </div>
                </div>
                <div class="space-y-2">
                    <label for="address" class="text-sm font-medium leading-none">Full Address</label>
                    <textarea id="address" name="address" rows="2" class="flex w-full rounded-xl border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label for="city" class="text-sm font-medium leading-none">City</label>
                        <input id="city" name="city" placeholder="Mumbai" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                    <div class="space-y-2">
                        <label for="state" class="text-sm font-medium leading-none">State</label>
                        <input id="state" name="state" placeholder="MH" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                    <div class="space-y-2">
                        <label for="pincode" class="text-sm font-medium leading-none">Pincode</label>
                        <input id="pincode" name="pincode" placeholder="400001" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </div>
                </div>
                <div class="space-y-2">
                    <label for="google_map_link" class="text-sm font-medium leading-none">Google Map Link</label>
                    <input id="google_map_link" name="google_map_link" placeholder="https://maps.google.com/..." class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                </div>
            </div>

            <div id="error-message" class="hidden p-3 rounded-lg bg-destructive/10 text-destructive text-sm"></div>
            
            <div id="success-screen" class="hidden py-8 text-center space-y-4">
                <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="check-circle-2" class="w-12 h-12"></i>
                </div>
                <h2 class="text-2xl font-bold">Registration Submitted</h2>
                <p id="success-text" class="text-muted-foreground"></p>
                <div class="pt-6">
                    <a href="../index.php" class="text-primary font-semibold hover:underline">Back to Home</a>
                </div>
            </div>

            <div id="formActions" class="flex items-center justify-between gap-4">
                <button type="button" id="backBtn" class="hidden text-sm font-medium text-muted-foreground hover:text-foreground">Back</button>
                <div class="flex-1"></div>
                <button type="button" id="nextBtn" class="hidden inline-flex items-center justify-center rounded-xl bg-primary text-primary-foreground px-8 py-3 text-sm font-medium hover:bg-primary/90 transition-colors gap-2">
                    Next Step <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
                <button type="submit" id="submitBtn" class="inline-flex items-center justify-center rounded-xl bg-primary text-primary-foreground px-8 py-3 text-sm font-medium hover:bg-primary/90 transition-colors w-full md:w-auto">
                    <span>Create Account</span>
                </button>
            </div>
        </form>

        <p id="footerText" class="text-center text-muted-foreground">
            Already have an account? 
            <a href="login.php" class="font-semibold text-primary hover:underline">Sign in</a>
        </p>
    </div>
</div>

<script>
    const form = document.getElementById('registerForm');
    const roleRadios = document.querySelectorAll('input[name="role"]');
    const customerFields = document.getElementById('customerFields');
    const salonStep1Fields = document.getElementById('salonStep1Fields');
    const stepIndicator = document.getElementById('stepIndicator');
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const nextBtn = document.getElementById('nextBtn');
    const backBtn = document.getElementById('backBtn');
    const submitBtn = document.getElementById('submitBtn');
    const roleSelection = document.getElementById('roleSelection');
    const stepHeader = document.getElementById('stepHeader');
    const footerText = document.getElementById('footerText');
    const successScreen = document.getElementById('success-screen');
    const successText = document.getElementById('success-text');

    let currentStep = 1;
    let selectedRole = 'customer';

    function updateUI() {
        selectedRole = document.querySelector('input[name="role"]:checked').value;
        
        if (selectedRole === 'customer') {
            customerFields.classList.remove('hidden');
            salonStep1Fields.classList.add('hidden');
            stepIndicator.classList.add('hidden');
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
            nextBtn.classList.add('hidden');
            backBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
            submitBtn.querySelector('span').textContent = 'Create Account';
            submitBtn.classList.add('w-full');

            // Disable salon fields so they aren't submitted
            salonStep1Fields.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            step2.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            // Enable customer fields
            customerFields.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);

        } else {
            customerFields.classList.add('hidden');
            salonStep1Fields.classList.remove('hidden');
            stepIndicator.classList.remove('hidden');
            submitBtn.classList.remove('w-full');

            // Disable customer fields
            customerFields.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            // Enable salon fields
            salonStep1Fields.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            step2.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            
            if (currentStep === 1) {
                step1.classList.remove('hidden');
                step2.classList.add('hidden');
                nextBtn.classList.remove('hidden');
                backBtn.classList.add('hidden');
                submitBtn.classList.add('hidden');
                indicator1.classList.add('border-primary', 'text-primary');
                indicator1.classList.remove('border-transparent', 'text-muted-foreground');
                indicator2.classList.add('border-transparent', 'text-muted-foreground');
                indicator2.classList.remove('border-primary', 'text-primary');
            } else {
                step1.classList.add('hidden');
                step2.classList.remove('hidden');
                nextBtn.classList.add('hidden');
                backBtn.classList.remove('hidden');
                submitBtn.classList.remove('hidden');
                submitBtn.querySelector('span').textContent = 'Submit Registration';
                indicator1.classList.remove('border-primary', 'text-primary');
                indicator1.classList.add('border-transparent', 'text-muted-foreground');
                indicator2.classList.add('border-primary', 'text-primary');
                indicator2.classList.remove('border-transparent', 'text-muted-foreground');
            }
        }
    }

    roleRadios.forEach(radio => radio.addEventListener('change', () => {
        currentStep = 1;
        updateUI();
    }));

    nextBtn.addEventListener('click', () => {
        currentStep = 2;
        updateUI();
    });

    backBtn.addEventListener('click', () => {
        currentStep = 1;
        updateUI();
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        // Sync name if it's a salon admin
        if (data.role === 'salon_admin') {
            data.name = data.owner_name_display;
        }

        const errorMsg = document.getElementById('error-message');
        
        submitBtn.disabled = true;
        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i data-lucide="loader-2" class="mr-2 h-5 w-5 animate-spin"></i> Submitting...';
        lucide.createIcons();
        errorMsg.classList.add('hidden');

        try {
            const response = await fetch('../api/auth.php?action=register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok) {
                // Hide form and show success
                form.classList.add('hidden');
                stepHeader.classList.add('hidden');
                footerText.classList.add('hidden');
                successScreen.classList.remove('hidden');
                successText.textContent = result.message + ' Redirecting you to the homepage shortly...';
                lucide.createIcons();
                
                // Automatically redirect to home page after 3 seconds
                setTimeout(() => {
                    window.location.href = '../index.php';
                }, 3000);
            } else {
                errorMsg.textContent = result.message || 'Registration failed';
                errorMsg.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        } catch (error) {
            errorMsg.textContent = 'An error occurred. Please try again.';
            errorMsg.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    });

    lucide.createIcons();
    updateUI();
</script>

<?php require_once '../includes/footer_no_nav.php'; ?>
