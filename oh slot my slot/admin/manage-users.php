<?php
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include '../includes/header.php';

// Delete user
if(isset($_GET['delete'])) {
    $user_id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // Check if user has any active bookings
    $check_sql = "SELECT * FROM bookings WHERE user_id='$user_id' AND status='active'";
    $check_result = $conn->query($check_sql);
    
    if($check_result->num_rows == 0) {
        $delete_sql = "DELETE FROM users WHERE id='$user_id' AND role='user'";
        if($conn->query($delete_sql)) {
            echo "<div class='alert alert-success'>User deleted successfully!</div>";
        }
    } else {
        echo "<div class='alert alert-error'>Cannot delete user with active bookings!</div>";
    }
}

// Get all users
$sql = "SELECT * FROM users WHERE role='user' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <h2><i class="fas fa-users-cog"></i> Manage Users</h2>
    
    <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered On</th>
                        <th>Total Bookings</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): 
                        // Get user's booking count
                        $booking_count_sql = "SELECT COUNT(*) as count FROM bookings WHERE user_id='{$row['id']}'";
                        $booking_count_result = $conn->query($booking_count_sql);
                        $booking_count = $booking_count_result->fetch_assoc()['count'];
                    ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone'] ?: 'N/A'; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                            <td><?php echo $booking_count; ?></td>
                            <td>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this user?')"
                                   class="btn btn-danger" style="padding: 5px 10px; font-size: 14px;">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-error">
            <h3>No users found!</h3>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>