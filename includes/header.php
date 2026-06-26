<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';

// Safe logout function
function logout() {
    session_unset();
    session_destroy();
    header("Location: " . BASE_URL . "/admin/login.php");
    exit();
}

$current_user = null;
$current_uri = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($current_uri, 'super_admin_dashboard') !== false) {
    $current_user = $_SESSION['roles']['super_admin'] ?? null;
} elseif (strpos($current_uri, 'admin_dashboard') !== false || strpos($current_uri, 'login.php') !== false) {
    $current_user = $_SESSION['roles']['salon_admin'] ?? null;
} elseif (strpos($current_uri, 'dashboard') !== false || strpos($current_uri, 'salon.php') !== false || strpos($current_uri, 'salons.php') !== false) {
    $current_user = $_SESSION['roles']['customer'] ?? null;
} else {
    $current_user = $_SESSION['roles']['customer'] ?? $_SESSION['roles']['salon_admin'] ?? $_SESSION['roles']['super_admin'] ?? null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " - " . APP_NAME : APP_NAME; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(40 33% 98%)',
                        foreground: 'hsl(220 15% 10%)',
                        primary: 'hsl(220 15% 10%)',
                        'primary-foreground': 'hsl(40 33% 98%)',
                        secondary: 'hsl(35 25% 90%)',
                        'secondary-foreground': 'hsl(220 15% 10%)',
                        muted: 'hsl(35 20% 92%)',
                        'muted-foreground': 'hsl(220 10% 40%)',
                        accent: 'hsl(35 40% 85%)',
                        border: 'hsl(35 20% 88%)',
                        card: 'hsl(0 0% 100%)',
                        'card-foreground': 'hsl(220 15% 10%)',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Playfair Display"', 'serif'],
                    },
                }
            }
        }
    </script>
    
    <style type="text/tailwindcss">
        @layer base {
            * {
                @apply border-border;
            }
            body {
                @apply bg-background text-foreground antialiased;
                font-family: theme('fontFamily.sans');
            }
            h1, h2, h3, h4, h5, h6 {
                font-family: theme('fontFamily.display');
                @apply tracking-tight text-foreground;
            }
        }
        @layer utilities {
            .glass {
                @apply bg-white/70 backdrop-blur-md border border-white/20;
            }
            .text-gradient {
                @apply bg-clip-text text-transparent bg-gradient-to-r from-primary to-primary/60;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-50 w-full border-b glass">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center gap-4 group">
                    <img src="<?php echo BASE_URL; ?>/includes/images/logo.png" alt="Cutting Edges Logo" class="h-10 sm:h-12 w-auto object-contain group-hover:scale-105 transition-transform">
                    <?php if ($current_user): ?>
                        <span class="hidden sm:inline-flex px-3 py-1 text-[10px] font-bold uppercase tracking-widest rounded-full bg-primary/10 text-primary border border-primary/20">
                            <?php echo str_replace('_', ' ', $current_user['role']); ?>
                        </span>
                    <?php endif; ?>
                </a>
                
                <nav class="hidden md:flex items-center gap-6">
                    <?php if (!$current_user || $current_user['role'] === 'customer'): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/salons.php" class="text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                            Find a Salon
                        </a>
                    <?php elseif ($current_user['role'] === 'super_admin'): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/super_admin_dashboard.php" class="text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                            Manage System
                        </a>
                    <?php elseif ($current_user['role'] === 'salon_admin'): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/admin_dashboard.php" class="text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                            My Salon
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>/index.php#about" class="text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                        About Us
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <?php if ($current_user): ?>
                    <div class="relative group">
                        <button class="relative h-10 w-10 rounded-full flex items-center justify-center bg-secondary hover:bg-secondary/80 transition-colors">
                            <i data-lucide="user" class="h-5 w-5 text-foreground"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-56 glass rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-2">
                            <div class="flex flex-col space-y-1 p-2 border-b border-border/50">
                                <p class="font-medium whitespace-nowrap"><?php echo htmlspecialchars($current_user['name']); ?></p>
                                <p class="text-xs text-muted-foreground truncate"><?php echo htmlspecialchars($current_user['email']); ?></p>
                                <div class="pt-1">
                                    <span class="inline-flex text-[10px] font-bold uppercase tracking-wider bg-primary/10 text-primary px-2 py-0.5 rounded-md">
                                        <?php echo str_replace('_', ' ', $current_user['role']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php
                            $dashboard_link = BASE_URL . "/admin/dashboard.php";
                            if ($current_user['role'] === 'super_admin') $dashboard_link = BASE_URL . "/admin/super_admin_dashboard.php";
                            if ($current_user['role'] === 'salon_admin') $dashboard_link = BASE_URL . "/admin/admin_dashboard.php";
                            ?>
                            <a href="<?php echo $dashboard_link; ?>" class="flex items-center gap-2 p-2 text-sm hover:bg-secondary rounded-md">
                                <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Dashboard
                            </a>
                            <button onclick="document.dispatchEvent(new CustomEvent('openChangePassword'))" class="w-full flex items-center gap-2 p-2 text-sm hover:bg-secondary rounded-md text-left">
                                <i data-lucide="key" class="h-4 w-4"></i> Change Password
                            </button>
                            <a href="<?php echo BASE_URL; ?>/api/auth.php?action=logout&role=<?php echo $current_user['role']; ?>" class="flex items-center gap-2 p-2 text-sm text-destructive hover:bg-destructive/10 rounded-md">
                                <i data-lucide="log-out" class="h-4 w-4"></i> Log out
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex gap-2">
                        <a href="<?php echo BASE_URL; ?>/admin/login.php" class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium hover:bg-secondary rounded-md">
                            Log in
                        </a>
                        <a href="<?php echo BASE_URL; ?>/admin/register.php" class="rounded-full px-6 py-2 bg-primary text-primary-foreground text-sm font-medium hover:opacity-90 transition-opacity">
                            Sign up
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="flex-1">
