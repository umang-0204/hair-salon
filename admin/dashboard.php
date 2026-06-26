<?php
$page_title = "My Dashboard";
// Ensure session and helpers are available before any output
require_once '../includes/helpers.php';
redirect_if_not_logged_in('customer');
require_once '../includes/header_customer.php';

// Fetch user data
$user_id = $_SESSION['roles']['customer']['id'];

// Fetch customer bookings
$stmt = $pdo->prepare("SELECT b.*, s.name as salon_name, s.address as salon_address, 
                       (SELECT GROUP_CONCAT(ser.name SEPARATOR ', ') FROM booking_services bs JOIN services ser ON bs.service_id = ser.id WHERE bs.booking_id = b.id) as service_name 
                       FROM bookings b 
                       JOIN salons s ON b.salon_id = s.id 
                       WHERE b.customer_id = ? 
                       ORDER BY b.booking_date DESC, b.start_time DESC");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<div class="min-h-screen bg-background">
    <div class="container mx-auto px-4 py-12">
        <div class="mb-10">
            <h1 class="text-4xl font-display font-bold mb-2">Hello, <?php echo htmlspecialchars($_SESSION['roles']['customer']['name']); ?></h1>
            <p class="text-muted-foreground text-lg">Manage your appointments and beauty journey.</p>
        </div>

        <div class="bg-card border border-border/50 rounded-3xl p-8 shadow-sm">
            <h2 class="text-2xl font-display font-bold mb-8 flex items-center">
                My Appointments
                <span class="ml-3 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-sans"><?php echo count($bookings); ?> Total</span>
            </h2>

            <?php if (empty($bookings)): ?>
                <div class="text-center py-16 text-muted-foreground">
                    <i data-lucide="calendar" class="w-16 h-16 mx-auto mb-4 opacity-20"></i>
                    <p class="text-lg">You have no bookings yet.</p>
                    <a href="salons.php" class="text-primary hover:underline mt-4 inline-block font-medium">Find a salon to book</a>
                </div>
            <?php else: ?>
                <div class="space-y-6">
                    <?php foreach ($bookings as $booking): ?>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 rounded-2xl border border-border/50 hover:bg-secondary/20 transition-colors">
                            <div class="flex gap-6">
                                <div class="w-20 h-20 rounded-xl bg-primary/10 flex flex-col items-center justify-center text-primary shrink-0">
                                    <span class="text-xs font-semibold uppercase"><?php echo date("M", strtotime($booking['booking_date'])); ?></span>
                                    <span class="text-2xl font-bold font-display"><?php echo date("d", strtotime($booking['booking_date'])); ?></span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-3 mb-1">
                                        <h3 class="font-semibold text-xl"><?php echo htmlspecialchars($booking['service_name']); ?></h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider <?php echo get_status_badge_class($booking['status']); ?>">
                                            <?php echo $booking['status']; ?>
                                        </span>
                                    </div>
                                    <p class="text-muted-foreground flex items-center text-sm mb-1">
                                        <i data-lucide="clock" class="w-4 h-4 mr-1.5"></i> <?php echo substr($booking['start_time'], 0, 5); ?>
                                    </p>
                                    <p class="text-muted-foreground flex items-center text-sm">
                                        <i data-lucide="map-pin" class="w-4 h-4 mr-1.5"></i> <?php echo htmlspecialchars($booking['salon_name']); ?>
                                    </p>
                                </div>
                            </div>
                            
                            <?php if ($booking['status'] !== 'cancelled'): ?>
                                <button onclick="cancelBooking(<?php echo $booking['id']; ?>)" class="mt-4 sm:mt-0 inline-flex items-center text-destructive hover:bg-destructive/10 px-4 py-2 rounded-lg transition-colors font-medium">
                                    <i data-lucide="x-circle" class="w-4 h-4 mr-2"></i> Cancel
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    async function cancelBooking(id) {
        if (confirm("Are you sure you want to cancel this booking?")) {
            try {
                const response = await fetch('../api/bookings.php?action=update_status', {
                    method: 'POST',
                    body: new URLSearchParams({ id: id, status: 'cancelled' })
                });
                if (response.ok) {
                    location.reload();
                } else {
                    alert("Failed to cancel booking");
                }
            } catch (error) {
                alert("An error occurred");
            }
        }
    }
</script>

<?php require_once '../includes/footer.php'; ?>
