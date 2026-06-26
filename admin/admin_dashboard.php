<?php
$page_title = "Salon Dashboard";
require_once '../includes/header_salon.php';
redirect_if_not_logged_in('salon_admin');

$user_id = $_SESSION['roles']['salon_admin']['id'];

// Fetch my salon
$stmt = $pdo->prepare("SELECT * FROM salons WHERE owner_id = ?");
$stmt->execute([$user_id]);
$my_salon = $stmt->fetch();

$services = [];
$salon_images = [];
$bookings = [];

if ($my_salon) {
    $salon_id = $my_salon['id'];
    
    // Fetch Services
    $stmt = $pdo->prepare("SELECT * FROM services WHERE salon_id = ?");
    $stmt->execute([$salon_id]);
    $services = $stmt->fetchAll();
    
    // Fetch Salon Images
    $stmt = $pdo->prepare("SELECT * FROM salon_images WHERE salon_id = ?");
    $stmt->execute([$salon_id]);
    $salon_images = $stmt->fetchAll();
    
    // Fetch Bookings
    $stmt = $pdo->prepare("SELECT b.*, u.name as customer_name, 
                           (SELECT GROUP_CONCAT(ser.name SEPARATOR ', ') FROM booking_services bs JOIN services ser ON bs.service_id = ser.id WHERE bs.booking_id = b.id) as service_name 
                           FROM bookings b 
                           JOIN users u ON b.customer_id = u.id 
                           WHERE b.salon_id = ? 
                           ORDER BY b.booking_date DESC, b.start_time DESC");
    $stmt->execute([$salon_id]);
    $bookings = $stmt->fetchAll();
}

$tab = $_GET['tab'] ?? 'bookings';
?>

<div class="min-h-screen bg-background">
    <div class="container mx-auto px-4 py-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 bg-card border border-border/50 p-6 rounded-3xl shadow-sm gap-4">
            <div>
                <h1 class="text-3xl font-display font-bold"><?php echo $my_salon ? htmlspecialchars($my_salon['name']) : "Setup Your Salon"; ?></h1>
                <p class="text-muted-foreground mt-1">
                    <?php echo $my_salon ? "Status: " . ucfirst($my_salon['status']) : "You need to create a salon profile."; ?>
                </p>
            </div>
            <button onclick="toggleModal('salonModal')" class="border border-border rounded-full px-6 py-2 inline-flex items-center hover:bg-secondary transition-colors">
                <i data-lucide="settings" class="w-4 h-4 mr-2"></i> <?php echo $my_salon ? "Edit Info" : "Create Salon"; ?>
            </button>
        </div>

        <?php if ($my_salon): ?>
            <div class="w-full">
                <!-- Navigation Tabs -->
                <div class="flex w-full max-w-2xl bg-secondary/50 rounded-xl h-14 p-1 mb-8 overflow-hidden">
                    <a href="?tab=bookings" class="flex-1 flex items-center justify-center rounded-lg text-base font-medium transition-all <?php echo $tab === 'bookings' ? 'bg-white shadow-sm text-primary' : 'text-muted-foreground hover:text-foreground'; ?>">
                        <i data-lucide="calendar-days" class="w-4 h-4 mr-2"></i> Bookings
                    </a>
                    <a href="?tab=services" class="flex-1 flex items-center justify-center rounded-lg text-base font-medium transition-all <?php echo $tab === 'services' ? 'bg-white shadow-sm text-primary' : 'text-muted-foreground hover:text-foreground'; ?>">
                        <i data-lucide="scissors" class="w-4 h-4 mr-2"></i> Services
                    </a>
                    <a href="?tab=gallery" class="flex-1 flex items-center justify-center rounded-lg text-base font-medium transition-all <?php echo $tab === 'gallery' ? 'bg-white shadow-sm text-primary' : 'text-muted-foreground hover:text-foreground'; ?>">
                        <i data-lucide="image" class="w-4 h-4 mr-2"></i> Gallery
                    </a>
                </div>

                <!-- Bookings Tab -->
                <?php if ($tab === 'bookings'): ?>
                <div class="bg-card border border-border/50 rounded-3xl p-6 shadow-sm overflow-hidden">
                    <h2 class="text-2xl font-display font-bold mb-6">Recent Bookings</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b bg-muted/50">
                                    <th class="p-4 rounded-tl-xl font-medium whitespace-nowrap">Date & Time</th>
                                    <th class="p-4 font-medium whitespace-nowrap">Customer</th>
                                    <th class="p-4 font-medium whitespace-nowrap">Service</th>
                                    <th class="p-4 font-medium whitespace-nowrap">Status</th>
                                    <th class="p-4 rounded-tr-xl font-medium text-right whitespace-nowrap">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($bookings)): ?>
                                    <tr><td colSpan="5" class="p-8 text-center text-muted-foreground">No bookings found.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($bookings as $b): ?>
                                        <tr class="border-b last:border-0 hover:bg-secondary/20">
                                            <td class="p-4 font-medium">
                                                <?php echo format_date($b['booking_date']); ?> <br/><span class="text-muted-foreground font-normal"><?php echo substr($b['start_time'], 0, 5); ?></span>
                                            </td>
                                            <td class="p-4"><?php echo htmlspecialchars($b['customer_name']); ?></td>
                                            <td class="p-4"><?php echo htmlspecialchars($b['service_name']); ?></td>
                                            <td class="p-4">
                                                <span class="px-2 py-1 rounded-md text-xs font-semibold uppercase <?php echo get_status_badge_class($b['status']); ?>">
                                                    <?php echo $b['status']; ?>
                                                </span>
                                            </td>
                                            <td class="p-4 text-right">
                                                <?php if ($b['status'] === 'pending'): ?>
                                                    <div class="flex justify-end gap-2">
                                                        <button onclick="updateBooking(<?php echo $b['id']; ?>, 'confirmed')" class="p-2 border rounded-md text-green-600 hover:bg-green-50" title="Confirm Booking"><i data-lucide="check" class="w-4 h-4"></i></button>
                                                        <button onclick="updateBooking(<?php echo $b['id']; ?>, 'cancelled')" class="p-2 border rounded-md text-red-600 hover:bg-red-50" title="Cancel Booking"><i data-lucide="x" class="w-4 h-4"></i></button>
                                                    </div>
                                                <?php elseif ($b['status'] === 'confirmed'): ?>
                                                    <div class="flex justify-end gap-2">
                                                        <button onclick="updateBooking(<?php echo $b['id']; ?>, 'cancelled')" class="p-2 border rounded-md text-red-600 hover:bg-red-50" title="Cancel Booking"><i data-lucide="x" class="w-4 h-4"></i></button>
                                                    </div>
                                                <?php elseif ($b['status'] === 'cancelled'): ?>
                                                    <div class="flex justify-end gap-2">
                                                        <button onclick="updateBooking(<?php echo $b['id']; ?>, 'confirmed')" class="p-2 border rounded-md text-green-600 hover:bg-green-50" title="Confirm Booking"><i data-lucide="check" class="w-4 h-4"></i></button>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Services Tab -->
                <?php if ($tab === 'services'): ?>
                <div class="bg-card border border-border/50 rounded-3xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-display font-bold">Menu & Pricing</h2>
                        <button onclick="toggleModal('serviceModal')" class="bg-primary text-primary-foreground rounded-full px-6 py-2 flex items-center hover:opacity-90">
                            <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Add Service
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($services as $s): ?>
                            <div class="border p-4 rounded-2xl flex justify-between items-center hover:shadow-sm bg-background">
                                <div>
                                    <h4 class="font-semibold text-lg"><?php echo htmlspecialchars($s['name']); ?></h4>
                                    <p class="text-sm text-muted-foreground"><?php echo $s['duration_mins']; ?> mins</p>
                                </div>
                                <div class="font-display font-bold text-xl text-primary"><?php echo format_currency($s['price']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Gallery Tab -->
                <?php if ($tab === 'gallery'): ?>
                <div class="bg-card border border-border/50 rounded-3xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-display font-bold">Salon Gallery</h2>
                        <button onclick="toggleModal('galleryModal')" class="bg-primary text-primary-foreground rounded-full px-6 py-2 flex items-center hover:opacity-90">
                            <i data-lucide="image-plus" class="w-4 h-4 mr-2"></i> Add Image
                        </button>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <?php if (empty($salon_images)): ?>
                            <div class="col-span-full text-center py-8 text-muted-foreground">No images uploaded yet.</div>
                        <?php else: ?>
                            <?php foreach ($salon_images as $img): ?>
                                <div class="relative group rounded-xl overflow-hidden aspect-video border border-border/50">
                                    <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" alt="Salon Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                    <button onclick="deleteImage(<?php echo $img['id']; ?>)" class="absolute top-2 right-2 bg-destructive/90 text-destructive-foreground p-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Modals -->
    <!-- Salon Modal -->
    <div id="salonModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 hidden backdrop-blur-sm p-4">
        <div class="bg-card w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl relative p-8">
            <button onclick="toggleModal('salonModal')" class="absolute top-4 right-4 text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
            <h2 class="font-display text-2xl font-bold mb-6"><?php echo $my_salon ? "Edit Salon" : "Create Salon"; ?></h2>
            <form id="salonForm" class="space-y-4 max-h-[70vh] overflow-y-auto pr-2 custom-scrollbar">
                <input type="hidden" name="id" value="<?php echo $my_salon['id'] ?? ''; ?>">
                
                <?php if ($my_salon && !empty($my_salon['created_at'])): ?>
                <div class="bg-secondary/50 p-4 rounded-xl text-sm text-foreground flex items-center justify-between mb-4 border border-border/50">
                    <span class="font-medium flex items-center"><i data-lucide="calendar" class="w-4 h-4 mr-2 text-muted-foreground"></i> Registered Time</span>
                    <span class="font-semibold"><?php echo format_date($my_salon['created_at']) . ' ' . date("h:i A", strtotime($my_salon['created_at'])); ?></span>
                </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Salon Name</label>
                        <input name="name" value="<?php echo htmlspecialchars($my_salon['name'] ?? ''); ?>" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Phone Number</label>
                        <input name="phone" value="<?php echo htmlspecialchars($my_salon['phone'] ?? ''); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Address</label>
                        <input name="address" value="<?php echo htmlspecialchars($my_salon['address'] ?? ''); ?>" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Opening Time</label>
                        <input name="opening_time" type="time" value="<?php echo htmlspecialchars($my_salon['opening_time'] ?? ''); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Closing Time</label>
                        <input name="closing_time" type="time" value="<?php echo htmlspecialchars($my_salon['closing_time'] ?? ''); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="text-sm font-medium">City</label>
                        <input name="city" value="<?php echo htmlspecialchars($my_salon['city'] ?? ''); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="text-sm font-medium">State</label>
                        <input name="state" value="<?php echo htmlspecialchars($my_salon['state'] ?? ''); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Pincode</label>
                        <input name="pincode" value="<?php echo htmlspecialchars($my_salon['pincode'] ?? ''); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Google Map Link</label>
                        <input name="google_map_link" value="<?php echo htmlspecialchars($my_salon['google_map_link'] ?? ''); ?>" placeholder="https://maps.google.com/..." class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Description</label>
                        <textarea name="description" class="flex min-h-24 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20"><?php echo htmlspecialchars($my_salon['description'] ?? ''); ?></textarea>
                    </div>
                </div>
                <button type="submit" class="w-full h-12 bg-primary text-primary-foreground rounded-xl text-lg font-medium hover:opacity-90 transition-opacity mt-4">Save Profile</button>
            </form>
        </div>
    </div>

    <!-- Service Modal -->
    <div id="serviceModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 hidden backdrop-blur-sm p-4">
        <div class="bg-card w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl relative p-8">
            <button onclick="toggleModal('serviceModal')" class="absolute top-4 right-4 text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
            <h2 class="font-display text-2xl font-bold mb-6">Add New Service</h2>
            <form id="serviceForm" class="space-y-4">
                <input type="hidden" name="salon_id" value="<?php echo $my_salon['id'] ?? ''; ?>">
                <div>
                    <label class="text-sm font-medium">Service Name</label>
                    <input name="name" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Price (₹)</label>
                        <input name="price" type="number" step="0.01" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Duration (mins)</label>
                        <input name="duration" type="number" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <button type="submit" class="w-full h-12 bg-primary text-primary-foreground rounded-xl text-lg font-medium hover:opacity-90 transition-opacity">Save Service</button>
            </form>
        </div>
    </div>
    <!-- Gallery Modal -->
    <div id="galleryModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 hidden backdrop-blur-sm p-4">
        <div class="bg-card w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl relative p-8">
            <button onclick="toggleModal('galleryModal')" class="absolute top-4 right-4 text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
            <h2 class="font-display text-2xl font-bold mb-6">Upload Image</h2>
            <form id="galleryForm" class="space-y-4">
                <input type="hidden" name="salon_id" value="<?php echo $my_salon['id'] ?? ''; ?>">
                <div>
                    <label class="text-sm font-medium">Select Image</label>
                    <input type="file" name="image" accept="image/*" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 file:border-0 file:bg-primary/10 file:text-primary file:font-semibold file:rounded-md file:px-2 file:py-1">
                </div>
                <button type="submit" class="w-full h-12 bg-primary text-primary-foreground rounded-xl text-lg font-medium hover:opacity-90 transition-opacity">Upload</button>
            </form>
        </div>
    </div>

    </div>
</div>

<script>
    function toggleModal(id) {
        document.getElementById(id).classList.toggle('hidden');
    }

    async function handleForm(e, endpoint) {
        e.preventDefault();
        const formData = new FormData(e.target);
        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: formData
            });
            if (response.ok) {
                location.reload();
            } else {
                alert("Failed to save data");
            }
        } catch (error) {
            alert("An error occurred");
        }
    }

    document.getElementById('salonForm').addEventListener('submit', (e) => handleForm(e, '../api/salons.php?action=save_salon'));
    document.getElementById('serviceForm').addEventListener('submit', (e) => handleForm(e, '../api/salons.php?action=add_service'));

    document.getElementById('galleryForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Uploading...';
        
        try {
            const response = await fetch('../api/salons.php?action=upload_image', {
                method: 'POST',
                body: formData
            });
            if (response.ok) {
                location.reload();
            } else {
                const res = await response.json();
                alert(res.message || "Upload failed");
                submitBtn.disabled = false;
                submitBtn.textContent = 'Upload';
            }
        } catch (error) {
            alert("An error occurred");
            submitBtn.disabled = false;
            submitBtn.textContent = 'Upload';
        }
    });

    async function deleteImage(id) {
        if (!confirm("Are you sure you want to delete this image?")) return;
        try {
            const response = await fetch('../api/salons.php?action=delete_image', {
                method: 'POST',
                body: new URLSearchParams({ image_id: id })
            });
            if (response.ok) {
                location.reload();
            } else {
                alert("Failed to delete image");
            }
        } catch (error) {
            alert("An error occurred");
        }
    }

    async function updateBooking(id, status) {
        try {
            const response = await fetch('../api/bookings.php?action=update_status', {
                method: 'POST',
                body: new URLSearchParams({ id: id, status: status })
            });
            if (response.ok) {
                location.reload();
            } else {
                alert("Failed to update booking");
            }
        } catch (error) {
            alert("An error occurred");
        }
    }

    lucide.createIcons();
</script>

<?php require_once '../includes/footer.php'; ?>
