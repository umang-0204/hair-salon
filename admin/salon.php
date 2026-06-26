<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: salons.php");
    exit();
}

// Fetch Salon
$stmt = $pdo->prepare("SELECT * FROM salons WHERE id = ? AND status = 'active'");
$stmt->execute([$id]);
$salon = $stmt->fetch();

if (!$salon) {
    die("Salon not found.");
}

// Fetch Services
$stmt = $pdo->prepare("SELECT * FROM services WHERE salon_id = ?");
$stmt->execute([$id]);
$services = $stmt->fetchAll();

// Fetch Salon Images
$stmt = $pdo->prepare("SELECT * FROM salon_images WHERE salon_id = ?");
$stmt->execute([$id]);
$salon_images = $stmt->fetchAll();

$hero_image = !empty($salon_images) ? '../' . $salon_images[0]['image_path'] : 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=2000';

$page_title = $salon['name'];
require_once '../includes/header_customer.php';
?>

<div class="min-h-screen bg-background">
    <!-- Header Image -->
    <div class="h-[40vh] relative w-full">
        <img 
            src="<?php echo htmlspecialchars($hero_image); ?>" 
            alt="<?php echo htmlspecialchars($salon['name']); ?>" 
            class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-background via-background/20 to-transparent"></div>
    </div>

    <main class="container mx-auto px-4 relative -mt-32 z-10 pb-20">
        <div class="bg-card border border-border/50 rounded-3xl p-8 shadow-2xl mb-12 max-w-4xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-4xl font-display font-bold"><?php echo htmlspecialchars($salon['name']); ?></h1>
                    <div class="flex items-center bg-primary/10 text-primary px-2 py-1 rounded-lg text-sm font-semibold">
                        <i data-lucide="star" class="w-4 h-4 fill-primary mr-1"></i> 4.8
                    </div>
                </div>
                <p class="text-muted-foreground text-lg mb-2 flex items-center">
                    <i data-lucide="map-pin" class="w-5 h-5 mr-2"></i> <?php echo htmlspecialchars($salon['address']); ?>
                </p>
                <?php if (!empty($salon['opening_time']) && !empty($salon['closing_time'])): ?>
                <p class="text-muted-foreground text-md mb-4 flex items-center text-primary font-medium">
                    <i data-lucide="clock" class="w-5 h-5 mr-2"></i> 
                    <?php echo date("g:i A", strtotime($salon['opening_time'])) . ' - ' . date("g:i A", strtotime($salon['closing_time'])); ?>
                </p>
                <?php endif; ?>
                <p class="text-foreground/80 max-w-2xl"><?php echo htmlspecialchars($salon['description'] ?: "A premier luxury salon offering exceptional services."); ?></p>
            </div>
            <button onclick="toggleBookingModal()" class="bg-primary text-primary-foreground rounded-full px-8 py-3 shrink-0 font-medium hover:opacity-90 transition-opacity">
                Book Now
            </button>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="space-y-12">
                <section>
                    <h2 class="text-3xl font-display font-bold mb-6 flex items-center">
                        Services <div class="ml-4 flex-1 h-px bg-border/50"></div>
                    </h2>
                    <?php if (empty($services)): ?>
                        <p class="text-muted-foreground italic">No services listed yet.</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($services as $service): ?>
                                <div class="group p-6 rounded-2xl border border-border/50 bg-card hover:border-primary/30 transition-all flex justify-between items-center">
                                    <div>
                                        <h3 class="font-semibold text-xl mb-1"><?php echo htmlspecialchars($service['name']); ?></h3>
                                        <p class="text-muted-foreground flex items-center text-sm">
                                            <i data-lucide="clock" class="w-4 h-4 mr-1"></i> <?php echo $service['duration_mins']; ?> mins
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <span class="font-display font-bold text-2xl text-primary">
                                            ₹<?php echo number_format($service['price'] / 100, 2); ?>
                                        </span>
                                        <button onclick="openBooking(<?php echo $service['id']; ?>)" class="border border-border rounded-full rounded-tr-none px-6 py-2 hover:bg-primary hover:text-primary-foreground group-hover:scale-105 transition-transform">
                                            Book
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <?php if (!empty($salon_images)): ?>
                <section class="mt-12">
                    <h2 class="text-3xl font-display font-bold mb-6 flex items-center">
                        Gallery <div class="ml-4 flex-1 h-px bg-border/50"></div>
                    </h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <?php foreach ($salon_images as $img): ?>
                            <div class="group rounded-2xl overflow-hidden aspect-video border border-border/50 relative">
                                <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" alt="Salon Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 group-hover:bg-black/10 transition-colors duration-500"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Booking Modal (Simple HTML/JS Implementation) -->
    <div id="bookingModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 hidden backdrop-blur-sm p-4">
        <div class="bg-card w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl relative">
            <button onclick="toggleBookingModal()" class="absolute top-4 right-4 text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
            <div class="p-8">
                <h2 class="font-display text-2xl font-bold mb-6">Book Appointment</h2>
                <form id="bookingForm" class="space-y-6">
                    <input type="hidden" name="salon_id" value="<?php echo $id; ?>">
                    
                    <div class="space-y-3 max-h-48 overflow-y-auto pr-2">
                        <label class="text-sm font-medium block sticky top-0 bg-card z-10 py-1">Select Services</label>
                        <?php foreach ($services as $s): ?>
                            <label class="flex items-center space-x-3 p-3 border rounded-xl hover:bg-muted/50 transition-colors cursor-pointer">
                                <input type="checkbox" name="service_ids[]" value="<?php echo $s['id']; ?>" data-price="<?php echo $s['price']; ?>" data-duration="<?php echo $s['duration_mins']; ?>" class="service-cb w-5 h-5 rounded text-primary focus:ring-primary accent-primary">
                                <div class="flex-1 text-sm">
                                    <div class="font-medium"><?php echo htmlspecialchars($s['name']); ?></div>
                                    <div class="text-muted-foreground"><?php echo $s['duration_mins']; ?> mins</div>
                                </div>
                                <div class="text-sm font-bold">₹<?php echo number_format($s['price']/100, 2); ?></div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="bg-primary/5 p-4 rounded-xl flex justify-between items-center text-sm font-medium border border-primary/20">
                        <span>Duration: <span id="totalDuration" class="text-primary font-bold">0</span> mins</span>
                        <span>Total: ₹<span id="totalPrice" class="text-primary font-bold text-lg">0.00</span></span>
                        <input type="hidden" id="hiddenDuration" value="0">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium">Date</label>
                            <input type="date" id="bookingDate" name="booking_date" required min="<?php echo date('Y-m-d'); ?>" class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium">Time</label>
                            <select name="start_time" id="timeSlots" required class="flex h-12 w-full rounded-xl border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:opacity-50">
                                <option value="">Select services & date first</option>
                            </select>
                        </div>
                    </div>

                    <div id="booking-error" class="hidden p-3 rounded-lg bg-destructive/10 text-destructive text-sm"></div>

                    <button type="submit" id="bookBtn" class="w-full h-12 bg-primary text-primary-foreground rounded-xl text-lg font-medium hover:opacity-90 transition-opacity">
                        Confirm Booking
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const salonId = <?php echo $id; ?>;
    const serviceCheckboxes = document.querySelectorAll('.service-cb');
    const totalDurationEl = document.getElementById('totalDuration');
    const hiddenDurationEl = document.getElementById('hiddenDuration');
    const totalPriceEl = document.getElementById('totalPrice');
    const bookingDateEl = document.getElementById('bookingDate');
    const timeSlotsEl = document.getElementById('timeSlots');

    function calculateTotals() {
        let dur = 0; let price = 0;
        serviceCheckboxes.forEach(cb => {
            if (cb.checked) {
                dur += parseInt(cb.dataset.duration);
                price += parseInt(cb.dataset.price);
            }
        });
        totalDurationEl.textContent = dur;
        hiddenDurationEl.value = dur;
        totalPriceEl.textContent = (price/100).toFixed(2);
        fetchSlots();
    }

    serviceCheckboxes.forEach(cb => cb.addEventListener('change', calculateTotals));
    bookingDateEl.addEventListener('change', fetchSlots);

    async function fetchSlots() {
        const date = bookingDateEl.value;
        const dur = hiddenDurationEl.value;
        if (!date || dur == 0) {
            timeSlotsEl.innerHTML = '<option value="">Select services & date first</option>';
            return;
        }
        
        timeSlotsEl.disabled = true;
        timeSlotsEl.innerHTML = '<option value="">Loading slots...</option>';
        try {
            const res = await fetch(`../api/bookings.php?action=get_slots&salon_id=${salonId}&date=${date}&duration=${dur}`);
            const slots = await res.json();
            
            if (slots.length === 0) {
                timeSlotsEl.innerHTML = '<option value="">No slots available</option>';
            } else {
                timeSlotsEl.innerHTML = '<option value="">Choose a time</option>';
                slots.forEach(slot => {
                    const opt = document.createElement('option');
                    opt.value = slot.start_time || slot;
                    opt.textContent = slot.display || slot;
                    timeSlotsEl.appendChild(opt);
                });
            }
        } catch (e) {
            timeSlotsEl.innerHTML = '<option value="">Error loading slots</option>';
        } finally {
            timeSlotsEl.disabled = false;
        }
    }

    function toggleBookingModal() {
        const modal = document.getElementById('bookingModal');
        modal.classList.toggle('hidden');
    }

    function openBooking(serviceId) {
        document.querySelectorAll('.service-cb').forEach(cb => {
            cb.checked = (cb.value == serviceId);
        });
        calculateTotals();
        toggleBookingModal();
    }

    document.getElementById('bookingForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const submitBtn = document.getElementById('bookBtn');
        const errorMsg = document.getElementById('booking-error');
        
        <?php if (!$current_user): ?>
            alert("Please login to book an appointment");
            window.location.href = 'login.php';
            return;
        <?php endif; ?>

        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Booking...';
        errorMsg.classList.add('hidden');

        try {
            const response = await fetch('../api/bookings.php?action=create', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                alert("Booking confirmed!");
                toggleBookingModal();
                window.location.href = 'dashboard.php';
            } else {
                errorMsg.textContent = result.message || 'Booking failed';
                errorMsg.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Confirm Booking';
            }
        } catch (error) {
            errorMsg.textContent = 'An error occurred. Please try again.';
            errorMsg.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Confirm Booking';
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>
