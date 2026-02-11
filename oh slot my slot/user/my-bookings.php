<?php
include '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Cancel booking
if(isset($_GET['cancel'])) {
    $booking_id = mysqli_real_escape_string($conn, $_GET['cancel']);
    
    // Get parking_id before cancelling
    $get_parking_sql = "SELECT parking_id FROM bookings WHERE id = '$booking_id' AND user_id = '$user_id'";
    $get_parking_result = $conn->query($get_parking_sql);
    $booking_data = $get_parking_result->fetch_assoc();
    
    // Update booking status
    $cancel_sql = "UPDATE bookings SET status = 'cancelled' WHERE id = '$booking_id' AND user_id = '$user_id'";
    if($conn->query($cancel_sql)) {
        // Increase available slots
        $update_slots_sql = "UPDATE parking_areas SET available_slots = available_slots + 1 WHERE id = '{$booking_data['parking_id']}'";
        $conn->query($update_slots_sql);
        
        echo "<div class='alert alert-success'>Booking cancelled successfully!</div>";
    }
}

// Get user's bookings
$sql = "SELECT b.*, p.name as parking_name, p.location, p.price_per_hour 
        FROM bookings b 
        JOIN parking_areas p ON b.parking_id = p.id 
        WHERE b.user_id = '$user_id' 
        ORDER BY b.booking_date DESC, b.start_time DESC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <h2><i class="fas fa-calendar-check"></i> My Bookings</h2>
    
    <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Parking Area</th>
                        <th>Vehicle</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Hours</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo $row['parking_name']; ?></strong><br>
                                <small><?php echo $row['location']; ?></small>
                            </td>
                            <td><?php echo $row['vehicle_number']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['booking_date'])); ?></td>
                            <td>
                                <?php echo date('h:i A', strtotime($row['start_time'])); ?> - 
                                <?php echo date('h:i A', strtotime($row['end_time'])); ?>
                            </td>
                            <td><?php echo $row['total_hours']; ?> hrs</td>
                            <td>₹<?php echo $row['total_amount']; ?></td>
                            <td>
                                <?php
                                $status_class = '';
                                $status_text = '';
                                
                                if($row['status'] == 'active') {
                                    $status_class = 'available-badge';
                                    $status_text = 'Active';
                                } elseif($row['status'] == 'completed') {
                                    $status_class = 'badge-secondary';
                                    $status_text = 'Completed';
                                } else {
                                    $status_class = 'badge-danger';
                                    $status_text = 'Cancelled';
                                }
                                ?>
                                <span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                            </td>
                            <td>
                                <?php if($row['status'] == 'active'): ?>
                                    <a href="?cancel=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to cancel this booking?')"
                                       class="btn btn-danger" style="padding: 5px 10px; font-size: 14px;">
                                        Cancel
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-error">
            <h3>No bookings found!</h3>
            <p>You haven't made any bookings yet.</p>
            <a href="search.php" class="btn">Search Parking</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>