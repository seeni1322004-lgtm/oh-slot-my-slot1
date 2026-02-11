<?php
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include '../includes/header.php';

// Update booking status
if(isset($_GET['complete'])) {
    $booking_id = mysqli_real_escape_string($conn, $_GET['complete']);
    $update_sql = "UPDATE bookings SET status='completed' WHERE id='$booking_id'";
    $conn->query($update_sql);
    
    // Increase available slots
    $get_parking_sql = "SELECT parking_id FROM bookings WHERE id='$booking_id'";
    $get_parking_result = $conn->query($get_parking_sql);
    $booking_data = $get_parking_result->fetch_assoc();
    
    $update_slots_sql = "UPDATE parking_areas SET available_slots = available_slots + 1 WHERE id='{$booking_data['parking_id']}'";
    $conn->query($update_slots_sql);
    
    echo "<div class='alert alert-success'>Booking marked as completed!</div>";
}

// Get all bookings
$sql = "SELECT b.*, u.username, u.email, p.name as parking_name, p.location 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN parking_areas p ON b.parking_id = p.id 
        ORDER BY b.booking_date DESC, b.start_time DESC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <h2><i class="fas fa-list"></i> All Bookings</h2>
    
    <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Parking Area</th>
                        <th>Vehicle</th>
                        <th>Date & Time</th>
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
                                <strong><?php echo $row['username']; ?></strong><br>
                                <small><?php echo $row['email']; ?></small>
                            </td>
                            <td>
                                <strong><?php echo $row['parking_name']; ?></strong><br>
                                <small><?php echo $row['location']; ?></small>
                            </td>
                            <td><?php echo $row['vehicle_number']; ?></td>
                            <td>
                                <?php echo date('d-m-Y', strtotime($row['booking_date'])); ?><br>
                                <?php echo date('h:i A', strtotime($row['start_time'])); ?> - 
                                <?php echo date('h:i A', strtotime($row['end_time'])); ?>
                            </td>
                            <td><?php echo $row['total_hours']; ?> hrs</td>
                            <td>₹<?php echo $row['total_amount']; ?></td>
                            <td>
                                <?php
                                $status_class = '';
                                if($row['status'] == 'active') {
                                    $status_class = 'available-badge';
                                } elseif($row['status'] == 'completed') {
                                    $status_class = 'badge-secondary';
                                } else {
                                    $status_class = 'badge-danger';
                                }
                                ?>
                                <span class="<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></span>
                            </td>
                            <td>
                                <?php if($row['status'] == 'active'): ?>
                                    <a href="?complete=<?php echo $row['id']; ?>" 
                                       class="btn" style="padding: 5px 10px; font-size: 14px;">
                                        Mark Completed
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
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>