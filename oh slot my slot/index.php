<?php
include 'config/database.php';
include 'includes/header.php';
?>

<div class="main-content">
    <div class="search-box">
        <h1><i class="fas fa-search-location"></i> Find Your Perfect Parking Spot</h1>
        <p>Book parking slots at malls, airports, railway stations, hospitals, and more!</p>
        
        <form action="user/search.php" method="GET" class="search-form">
            <div class="form-group">
                <input type="text" name="location" class="form-control" placeholder="Enter location or area name" required>
            </div>
            <div class="form-group">
                <select name="area_type" class="form-control">
                    <option value="">All Parking Types</option>
                    <option value="mall">Malls</option>
                    <option value="airport">Airports</option>
                    <option value="railway">Railway Stations</option>
                    <option value="hospital">Hospitals</option>
                    <option value="apartment">Apartments</option>
                    <option value="company">Companies</option>
                    <option value="smart_city">Smart Cities</option>
                    <option value="tourist">Tourist Places</option>
                </select>
            </div>
            <button type="submit" class="btn">Search Parking</button>
        </form>
    </div>

    <h2>Popular Parking Locations</h2>
    <div class="grid">
        <?php
        $sql = "SELECT * FROM parking_areas LIMIT 4";
        $result = $conn->query($sql);
        
        while($row = $result->fetch_assoc()) {
            ?>
            <div class="card parking-card" data-type="<?php echo $row['area_type']; ?>">
                <h3><i class="fas fa-parking"></i> <?php echo $row['name']; ?></h3>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></p>
                <p><span class="available-badge"><?php echo $row['available_slots']; ?> Slots Available</span></p>
                <p class="price-tag">₹<?php echo $row['price_per_hour']; ?>/hour</p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="user/book.php?parking_id=<?php echo $row['id']; ?>" class="btn">Book Now</a>
                <?php else: ?>
                    <a href="user/login.php" class="btn">Login to Book</a>
                <?php endif; ?>
            </div>
            <?php
        }
        ?>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <h2>Why Choose Oh Slot My Slot?</h2>
        <div class="grid" style="margin-top: 30px;">
            <div class="card">
                <i class="fas fa-clock" style="font-size: 48px; color: var(--primary-color);"></i>
                <h3>24/7 Availability</h3>
                <p>Book parking slots anytime, anywhere</p>
            </div>
            <div class="card">
                <i class="fas fa-rupee-sign" style="font-size: 48px; color: var(--primary-color);"></i>
                <h3>Best Prices</h3>
                <p>Competitive rates with no hidden charges</p>
            </div>
            <div class="card">
                <i class="fas fa-shield-alt" style="font-size: 48px; color: var(--primary-color);"></i>
                <h3>Secure Parking</h3>
                <p>Safe and secure parking with CCTV surveillance</p>
            </div>
            <div class="card">
                <i class="fas fa-mobile-alt" style="font-size: 48px; color: var(--primary-color);"></i>
                <h3>Easy Booking</h3>
                <p>Simple and fast booking process</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>