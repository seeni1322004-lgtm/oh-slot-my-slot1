<?php
include '../config/database.php';
include '../includes/header.php';

$location = isset($_GET['location']) ? mysqli_real_escape_string($conn, $_GET['location']) : '';
$area_type = isset($_GET['area_type']) ? mysqli_real_escape_string($conn, $_GET['area_type']) : '';

$sql = "SELECT * FROM parking_areas WHERE available_slots > 0";

if(!empty($location)) {
    $sql .= " AND (name LIKE '%$location%' OR location LIKE '%$location%' OR address LIKE '%$location%')";
}

if(!empty($area_type)) {
    $sql .= " AND area_type = '$area_type'";
}

$sql .= " ORDER BY name ASC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <h2><i class="fas fa-search"></i> Search Results</h2>
    
    <div style="margin-bottom: 20px;">
        <a href="../index.php" class="btn"><i class="fas fa-arrow-left"></i> New Search</a>
    </div>
    
    <?php if($result->num_rows > 0): ?>
        <div class="grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card parking-card">
                    <h3><?php echo $row['name']; ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></p>
                    <p><i class="fas fa-tag"></i> Type: <?php echo ucfirst(str_replace('_', ' ', $row['area_type'])); ?></p>
                    <p><span class="available-badge"><?php echo $row['available_slots']; ?> Slots Available</span></p>
                    <p class="price-tag">₹<?php echo $row['price_per_hour']; ?>/hour</p>
                    <p><i class="fas fa-map"></i> <?php echo $row['address']; ?></p>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="book.php?parking_id=<?php echo $row['id']; ?>" class="btn" style="width: 100%;">Book Now</a>
                    <?php else: ?>
                        <a href="login.php" class="btn" style="width: 100%;">Login to Book</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-error">
            <h3>No parking slots found!</h3>
            <p>Try searching with different criteria or location.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>