<?php
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $area_type = mysqli_real_escape_string($conn, $_POST['area_type']);
    $total_slots = mysqli_real_escape_string($conn, $_POST['total_slots']);
    $price_per_hour = mysqli_real_escape_string($conn, $_POST['price_per_hour']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $sql = "INSERT INTO parking_areas (name, location, area_type, total_slots, available_slots, price_per_hour, address) 
            VALUES ('$name', '$location', '$area_type', '$total_slots', '$total_slots', '$price_per_hour', '$address')";
    
    if($conn->query($sql)) {
        $success = "Parking area added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

include '../includes/header.php';
?>

<div class="main-content" style="max-width: 600px; margin: 0 auto;">
    <h2><i class="fas fa-plus-circle"></i> Add New Parking Area</h2>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Parking Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="location">Location/City</label>
            <input type="text" class="form-control" id="location" name="location" required>
        </div>
        
        <div class="form-group">
            <label for="area_type">Area Type</label>
            <select class="form-control" id="area_type" name="area_type" required>
                <option value="">Select Type</option>
                <option value="mall">Mall</option>
                <option value="airport">Airport</option>
                <option value="railway">Railway Station</option>
                <option value="hospital">Hospital</option>
                <option value="apartment">Apartment</option>
                <option value="company">Company</option>
                <option value="smart_city">Smart City</option>
                <option value="tourist">Tourist Place</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="total_slots">Total Slots</label>
            <input type="number" class="form-control" id="total_slots" name="total_slots" min="1" required>
        </div>
        
        <div class="form-group">
            <label for="price_per_hour">Price Per Hour (₹)</label>
            <input type="number" class="form-control" id="price_per_hour" name="price_per_hour" min="0" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label for="address">Full Address</label>
            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
        </div>
        
        <button type="submit" class="btn">Add Parking Area</button>
        <a href="dashboard.php" class="btn" style="background: #6c757d;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>