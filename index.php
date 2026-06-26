<?php
require_once 'includes/config.php';

// Removed strict role redirects to allow testing multiple roles simultaneously in different tabs

$page_title = "Premium Hair Salon & Grooming";
require_once 'includes/header_public.php';

// Fetch featured salons (limit 3)
$stmt = $pdo->prepare("SELECT * FROM salons WHERE status = 'active' LIMIT 3");
$stmt->execute();
$featured_salons = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="relative pt-24 pb-32 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img 
            src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=2000" 
            alt="Luxury Salon" 
            class="w-full h-full object-cover opacity-20"
        />
        <div class="absolute inset-0 bg-gradient-to-b from-background/80 via-background/95 to-background"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 text-center max-w-4xl">
        <h1 class="text-5xl md:text-7xl font-display font-bold leading-tight mb-6">
            Discover & Book the <br />
            <span class="text-gradient">Finest Salons</span>
        </h1>
        <p class="text-lg md:text-xl text-muted-foreground mb-10 max-w-2xl mx-auto">
            Experience luxury grooming. Find top-rated professionals, book appointments seamlessly, and manage your beauty routine all in one place.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="admin/salons.php" class="bg-primary text-primary-foreground rounded-full h-14 px-8 text-lg w-full sm:w-auto shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                Book an Appointment
                <i data-lucide="arrow-right" class="h-5 w-5"></i>
            </a>
            <a href="admin/register.php" class="border border-border rounded-full h-14 px-8 text-lg w-full sm:w-auto glass hover:bg-secondary flex items-center justify-center">
                Join as a Partner
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-secondary/30">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div class="text-center">
                <div class="w-16 h-16 rounded-2xl bg-white/50 border border-white/20 text-primary mx-auto flex items-center justify-center mb-6 shadow-sm">
                    <i data-lucide="map-pin" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Discover Locally</h3>
                <p class="text-muted-foreground">Find the best-rated salons and stylists in your neighborhood with real reviews.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 rounded-2xl bg-white/50 border border-white/20 text-primary mx-auto flex items-center justify-center mb-6 shadow-sm">
                    <i data-lucide="calendar" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Instant Booking</h3>
                <p class="text-muted-foreground">Book your desired time slot instantly without phone calls or waiting.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 rounded-2xl bg-white/50 border border-white/20 text-primary mx-auto flex items-center justify-center mb-6 shadow-sm">
                    <i data-lucide="check-circle-2" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Verified Quality</h3>
                <p class="text-muted-foreground">Every salon on our platform is carefully vetted to ensure premium service.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Salons Section -->
<section class="py-24">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-4xl font-display font-bold mb-4">Featured Salons</h2>
                <p class="text-muted-foreground text-lg">Curated spots for your next transformation.</p>
            </div>
            <a href="admin/salons.php" class="hidden sm:flex text-primary font-semibold hover:underline items-center gap-1">
                View all <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (empty($featured_salons)): ?>
                <div class="col-span-3 text-center py-12 text-muted-foreground">
                    <p class="mb-4">No salons active yet. Join as a partner to be the first!</p>
                    <a href="admin/register.php" class="text-primary hover:underline">Register your salon</a>
                </div>
            <?php else: ?>
                <?php foreach ($featured_salons as $salon): ?>
                    <a href="admin/salon.php?id=<?php echo $salon['id']; ?>" class="group">
                        <div class="rounded-3xl overflow-hidden border border-border/50 bg-card hover:shadow-2xl hover:shadow-primary/5 transition-all duration-500 flex flex-col h-full">
                            <div class="h-48 overflow-hidden relative">
                                <img 
                                    src="https://images.unsplash.com/photo-<?php echo ($salon['id'] % 2 === 0) ? '1527799820374-dcf8d9d4a388' : '1580618672591-b0898200632b'; ?>?auto=format&fit=crop&q=80&w=800"
                                    alt="<?php echo htmlspecialchars($salon['name']); ?>"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    onerror="this.src='https://placehold.co/800x400/e2e8f0/475569?text=<?php echo urlencode($salon['name']); ?>'"
                                />
                                <div class="absolute top-4 right-4 bg-background/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1">
                                    <i data-lucide="star" class="w-3 h-3 fill-primary text-primary"></i> 4.9
                                </div>
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="text-2xl font-display font-bold mb-2 group-hover:text-primary transition-colors"><?php echo htmlspecialchars($salon['name']); ?></h3>
                                <p class="text-muted-foreground text-sm mb-4 line-clamp-2"><?php echo htmlspecialchars($salon['description']); ?></p>
                                <div class="mt-auto flex items-center text-sm text-muted-foreground">
                                    <i data-lucide="map-pin" class="w-4 h-4 mr-1"></i> <?php echo htmlspecialchars($salon['address']); ?>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
