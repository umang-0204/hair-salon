<?php
$page_title = "Platform Administration";
// Ensure helpers (session, redirect) are loaded before any output
require_once '../includes/helpers.php';
redirect_if_not_logged_in('super_admin');
require_once '../includes/header_super.php';

// Fetch all salons
$stmt = $pdo->query("SELECT s.*, u.name as owner_name, u.email as owner_email 
                     FROM salons s 
                     JOIN users u ON s.owner_id = u.id 
                     ORDER BY s.created_at DESC");
$salons = $stmt->fetchAll();

// Fetch Platform Stats
$total_salons = count($salons);
$pending_salons = count(array_filter($salons, fn($s) => $s['status'] === 'pending'));
$active_salons = count(array_filter($salons, fn($s) => $s['status'] === 'active'));
?>

<div class="min-h-screen bg-background">
    <div class="container mx-auto px-4 py-12">
        <div class="mb-10">
            <h1 class="text-4xl font-display font-bold mb-2">Platform Overview</h1>
            <p class="text-muted-foreground text-lg">Monitor and manage all salon partners.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-card border border-border/50 p-6 rounded-3xl shadow-sm">
                <p class="text-muted-foreground text-sm font-medium uppercase tracking-wider mb-2">Total Salons</p>
                <p class="text-4xl font-display font-bold"><?php echo $total_salons; ?></p>
            </div>
            <div class="bg-card border border-border/50 p-6 rounded-3xl shadow-sm">
                <p class="text-muted-foreground text-sm font-medium uppercase tracking-wider mb-2">Pending Review</p>
                <p class="text-4xl font-display font-bold text-amber-600"><?php echo $pending_salons; ?></p>
            </div>
            <div class="bg-card border border-border/50 p-6 rounded-3xl shadow-sm">
                <p class="text-muted-foreground text-sm font-medium uppercase tracking-wider mb-2">Active Partners</p>
                <p class="text-4xl font-display font-bold text-green-600"><?php echo $active_salons; ?></p>
            </div>
        </div>

        <div class="bg-card border border-border/50 rounded-3xl p-8 shadow-sm">
            <h2 class="text-2xl font-display font-bold mb-8">Salon Partners</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b bg-muted/50">
                            <th class="p-4 rounded-tl-xl font-medium">Salon Info</th>
                            <th class="p-4 font-medium">Owner</th>
                            <th class="p-4 font-medium">Status</th>
                            <th class="p-4 rounded-tr-xl font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($salons)): ?>
                            <tr><td colSpan="4" class="p-8 text-center text-muted-foreground">No salons registered yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($salons as $s): ?>
                                <tr class="border-b last:border-0 hover:bg-secondary/20 transition-colors">
                                    <td class="p-4">
                                        <p class="font-bold text-lg mb-0.5"><?php echo htmlspecialchars($s['name']); ?></p>
                                        <p class="text-muted-foreground flex items-center text-xs">
                                            <i data-lucide="map-pin" class="w-3 h-3 mr-1"></i> <?php echo htmlspecialchars($s['address']); ?>
                                        </p>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-medium"><?php echo htmlspecialchars($s['owner_name']); ?></p>
                                        <p class="text-muted-foreground text-xs"><?php echo htmlspecialchars($s['owner_email']); ?></p>
                                    </td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider <?php echo get_status_badge_class($s['status']); ?>">
                                            <?php echo $s['status']; ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <button onclick="openSalonDetailsModal(<?php echo htmlspecialchars(json_encode($s)); ?>)" class="bg-secondary text-foreground px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-secondary/80 transition-colors">
                                                View Details
                                            </button>
                                            <?php if ($s['status'] !== 'active'): ?>
                                                <button onclick="updateSalonStatus(<?php echo $s['id']; ?>, 'active')" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-green-700 transition-colors">
                                                    Approve
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($s['status'] !== 'suspended'): ?>
                                                <button onclick="updateSalonStatus(<?php echo $s['id']; ?>, 'suspended')" class="border border-destructive text-destructive px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-destructive/10 transition-colors">
                                                    Suspend
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Salon Details Modal -->
<div id="salonModal" class="fixed inset-0 z-50 hidden flexitems-center justify-center p-4 bg-black/50 backdrop-blur-sm">
    <div class="bg-background rounded-3xl w-full max-w-2xl max-h-[90vh] flex flex-col shadow-2xl overflow-hidden mx-auto my-auto mt-20">
        <div class="p-6 border-b flex items-center justify-between bg-muted/30">
            <h3 class="text-2xl font-display font-bold" id="modalSalonName">Salon Details</h3>
            <button onclick="closeModal()" class="text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-2">Owner Information</h4>
                    <p class="font-medium" id="modalOwnerName"></p>
                    <p class="text-sm text-foreground/80 mt-1">
                        <i data-lucide="mail" class="inline w-3 h-3 mr-1"></i><span id="modalOwnerEmail"></span>
                    </p>
                    <p class="text-sm text-foreground/80 mt-1">
                        <i data-lucide="phone" class="inline w-3 h-3 mr-1"></i><span id="modalSalonPhone"></span>
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-2">Location</h4>
                    <p class="text-sm text-foreground/80" id="modalAddress"></p>
                    <p class="text-sm text-foreground/80 mt-1" id="modalCityState"></p>
                    <a id="modalMapLink" href="#" target="_blank" class="inline-flex items-center text-sm text-primary hover:underline mt-2">
                        <i data-lucide="map" class="w-4 h-4 mr-1"></i> View on Map
                    </a>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-2">Registration Status</h4>
                <p id="modalStatus" class="font-medium capitalize"></p>
            </div>
        </div>
        <div class="p-6 border-t bg-muted/20 flex justify-end gap-3">
            <button onclick="closeModal()" class="px-6 py-2 rounded-xl bg-secondary text-foreground font-medium hover:bg-secondary/80 transition-colors">Close</button>
        </div>
    </div>
</div>

<script>
    function openSalonDetailsModal(salon) {
        document.getElementById('modalSalonName').textContent = salon.name;
        document.getElementById('modalOwnerName').textContent = salon.owner_name;
        document.getElementById('modalOwnerEmail').textContent = salon.owner_email;
        document.getElementById('modalSalonPhone').textContent = salon.phone || 'N/A';
        document.getElementById('modalAddress').textContent = salon.address;
        document.getElementById('modalCityState').textContent = `${salon.city}, ${salon.state} - ${salon.pincode}`;
        
        const mapLink = document.getElementById('modalMapLink');
        if (salon.google_map_link) {
            mapLink.href = salon.google_map_link;
            mapLink.style.display = 'inline-flex';
        } else {
            mapLink.style.display = 'none';
        }
        
        document.getElementById('modalStatus').textContent = salon.status;
        const modal = document.getElementById('salonModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        lucide.createIcons();
    }

    function closeModal() {
        const modal = document.getElementById('salonModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    async function updateSalonStatus(id, status) {
        if (!confirm(`Are you sure you want to ${status === 'active' ? 'approve' : 'suspend'} this salon?`)) return;
        
        try {
            const response = await fetch('../api/salons.php?action=update_status', {
                method: 'POST',
                body: new URLSearchParams({ id: id, status: status })
            });
            if (response.ok) {
                location.reload();
            } else {
                alert("Failed to update status");
            }
        } catch (error) {
            alert("An error occurred");
        }
    }

    lucide.createIcons();
</script>

<?php require_once '../includes/footer.php'; ?>
