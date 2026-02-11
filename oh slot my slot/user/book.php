<?php
include '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$parking_id = isset($_GET['parking_id']) ? mysqli_real_escape_string($conn, $_GET['parking_id']) : 0;
$error = '';
$success = '';

// Get parking details
$parking_sql = "SELECT * FROM parking_areas WHERE id = '$parking_id'";
$parking_result = $conn->query($parking_sql);

if($parking_result->num_rows == 0) {
    header("Location: search.php");
    exit();
}

$parking = $parking_result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $vehicle_number = mysqli_real_escape_string($conn, $_POST['vehicle_number']);
    $booking_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $total_hours = mysqli_real_escape_string($conn, $_POST['total_hours']);
    $total_amount = $total_hours * $parking['price_per_hour'];
    
    // Check if slots are still available
    if($parking['available_slots'] > 0) {
        // Create booking
        $booking_sql = "INSERT INTO bookings (user_id, parking_id, vehicle_number, booking_date, start_time, end_time, total_hours, total_amount) 
                       VALUES ('{$_SESSION['user_id']}', '$parking_id', '$vehicle_number', '$booking_date', '$start_time', '$end_time', '$total_hours', '$total_amount')";
        
        if($conn->query($booking_sql)) {
            // Update available slots
            $update_sql = "UPDATE parking_areas SET available_slots = available_slots - 1 WHERE id = '$parking_id'";
            $conn->query($update_sql);
            
            $success = "Booking successful! Your slot has been reserved.";
        } else {
            $error = "Booking failed: " . $conn->error;
        }
    } else {
        $error = "Sorry, no slots available!";
    }
}

include '../includes/header.php';
?>

<div class="main-content" style="max-width: 600px; margin: 0 auto;">
    <h2><i class="fas fa-parking"></i> Book Parking Slot</h2>
    
    <div class="card" style="margin-bottom: 20px;">
        <h3><?php echo $parking['name']; ?></h3>
        <p><i class="fas fa-map-marker-alt"></i> <?php echo $parking['location']; ?></p>
        <p><i class="fas fa-rupee-sign"></i> Price: ₹<?php echo $parking['price_per_hour']; ?> per hour</p>
        <p><span class="available-badge"><?php echo $parking['available_slots']; ?> Slots Available</span></p>
    </div>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <br><br>
            <a href="my-bookings.php" class="btn">View My Bookings</a>
        </div>
    <?php else: ?>
        <form method="POST" action="" onsubmit="return validateForm('bookingForm')">
            <div class="form-group">
                <label for="vehicle_number">Vehicle Number</label>
                <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" 
                       placeholder="e.g., KA01AB1234" required>
            </div>
            
            <div class="form-group">
                <label for="booking_date">Booking Date</label>
                <input type="date" class="form-control" id="booking_date" name="booking_date" required>
            </div>
            
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="time" class="form-control" id="start_time" name="start_time" required>
            </div>
            
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="time" class="form-control" id="end_time" name="end_time" required>
            </div>
            
            <div class="form-group">
                <label for="total_hours">Total Hours</label>
                <input type="number" class="form-control" id="total_hours" name="total_hours" 
                       min="1" max="24" required onchange="calculateAmount()">
            </div>
            
            <input type="hidden" id="price_per_hour" value="<?php echo $parking['price_per_hour']; ?>">
            
            <div class="form-group">
                <label>Total Amount</label>
                <input type="text" class="form-control" id="total_amount" readonly placeholder="₹0.00">
            </div>
            
            <button type="submit" class="btn" style="width: 100%;">Confirm Booking</button>
        </form>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>