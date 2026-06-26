<?php
$page_title = "Discover Salons";
require_once '../includes/header_customer.php';

$search = $_GET['search'] ?? '';

// Fetch active salons with search filter
$query = "SELECT * FROM salons WHERE status = 'active'";
if (!empty($search)) {
    $query .= " AND (name LIKE :search OR address LIKE :search)";
}

$stmt = $pdo->prepare($query);
if (!empty($search)) {
    $search_param = "%$search%";
    $stmt->bindParam(':search', $search_param);
}
$stmt->execute();
$salons = $stmt->fetchAll();
?>

<div class="min-h-screen bg-background flex flex-col">
    <main class="flex-1 container mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
            <div>
                <h1 class="text-4xl font-display font-bold mb-2">Discover Salons</h1>
                <p class="text-muted-foreground text-lg">Find the perfect match for your style needs.</p>
            </div>
            
            <form action="salons.php" method="GET" class="relative w-full md:w-96">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-muted-foreground"></i>
                <input 
                    name="search"
                    placeholder="Search by name or location..." 
                    value="<?php echo htmlspecialchars($search); ?>"
                    class="pl-10 h-12 w-full rounded-full border border-border/50 bg-card/50 glass focus:outline-none focus:ring-2 focus:ring-primary/20"
                />
            </form>
        </div>

        <?php if (empty($salons)): ?>
            <div class="text-center py-20 bg-secondary/20 rounded-3xl">
                <h3 class="text-2xl font-display font-bold mb-2">No salons found</h3>
                <p class="text-muted-foreground">Try adjusting your search criteria.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                <?php foreach ($salons as $salon): ?>
                    <a href="salon.php?id=<?php echo $salon['id']; ?>" class="group">
                        <div class="rounded-3xl overflow-hidden border border-border/50 bg-card transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-primary/20 cursor-pointer flex flex-col h-full">
                            <div class="h-56 overflow-hidden relative">
                                <img 
                                    src="https://images.unsplash.com/photo-<?php echo ($salon['id'] % 2 === 0) ? '1600948836101-f9ffda59d250' : '1560066984-138dadb4c035'; ?>?auto=format&fit=crop&q=80&w=800"
                                    alt="<?php echo htmlspecialchars($salon['name']); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                    onerror="this.src='https://placehold.co/800x400/e2e8f0/475569?text=<?php echo urlencode($salon['name']); ?>'"
                                />
                                <div class="absolute top-4 right-4 bg-background/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1 shadow-sm">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-primary text-primary"></i> 4.8
                                </div>
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="text-2xl font-display font-bold mb-2 group-hover:text-primary transition-colors"><?php echo htmlspecialchars($salon['name']); ?></h3>
                                <div class="flex items-center text-sm text-muted-foreground mb-4">
                                    <i data-lucide="map-pin" class="w-4 h-4 mr-1.5 flex-shrink-0"></i> 
                                    <span class="truncate"><?php echo htmlspecialchars($salon['address']); ?></span>
                                </div>
                                <p class="text-muted-foreground text-sm line-clamp-2 mt-auto"><?php echo htmlspecialchars($salon['description']); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require_once '../includes/footer.php'; ?>
