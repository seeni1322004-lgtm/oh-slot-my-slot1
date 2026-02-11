<?php
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include '../includes/header.php';

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$total_parkings = $conn->query("SELECT COUNT(*) as count FROM parking_areas")->fetch_assoc()['count'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$active_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='active'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as sum FROM bookings WHERE status='completed'")->fetch_assoc()['sum'];
?>

<div class="main-content">
    <h2><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h2>
    <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>
    
    <div class="grid" style="margin-top: 30px;">
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h3><i class="fas fa-users"></i> Total Users</h3>
            <p style="font-size: 36px; font-weight: bold;"><?php echo $total_users; ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <h3><i class="fas fa-parking"></i> Parking Areas</h3>
            <p style="font-size: 36px; font-weight: bold;"><?php echo $total_parkings; ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <h3><i class="fas fa-calendar-check"></i> Total Bookings</h3>
            <p style="font-size: 36px; font-weight: bold;"><?php echo $total_bookings; ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
            <h3><i class="fas fa-clock"></i> Active Bookings</h3>
            <p style="font-size: 36px; font-weight: bold;"><?php echo $active_bookings; ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
            <h3><i class="fas fa-rupee-sign"></i> Total Revenue</h3>
            <p style="font-size: 36px; font-weight: bold;">₹<?php echo number_format($total_revenue ?: 0, 2); ?></p>
        </div>
    </div>
    
    <div style="margin-top: 40px;">
        <h3>Quick Actions</h3>
        <div class="grid">
            <a href="add-parking.php" class="card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-plus-circle" style="font-size: 32px; color: #4CAF50;"></i>
                <h4>Add Parking Area</h4>
                <p>Create new parking location</p>
            </a>
            
            <a href="view-bookings.php" class="card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-list" style="font-size: 32px; color: #4CAF50;"></i>
                <h4>View All Bookings</h4>
                <p>Manage all bookings</p>
            </a>
            
            <a href="manage-users.php" class="card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-user-cog" style="font-size: 32px; color: #4CAF50;"></i>
                <h4>Manage Users</h4>
                <p>View and manage users</p>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>