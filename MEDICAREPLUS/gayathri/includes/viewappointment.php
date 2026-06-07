<?php
session_start();
include('dbconnect.php');
error_reporting(0); // Suppress errors for production

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$user_id = $_SESSION['user_id'] ?? 0; // Get user_id safely

// Database Connection Check
if (!$conn) {
    die("Database connection failed.");
}

// Handle the delete action
if (isset($_GET['delete_id']) && $isLoggedIn) {
    $delete_id = $_GET['delete_id'];

    // Use prepared statements for DELETE to prevent SQL injection
    $delete_stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ? AND user_id = ?");
    $delete_stmt->bind_param("ii", $delete_id, $user_id);
    
    if ($delete_stmt->execute()) {
        $delete_stmt->close();
        echo "<script>alert('Appointment deleted successfully!'); window.location.href = 'viewappointment.php';</script>";
        exit();
    } else {
        $delete_stmt->close();
        echo "<script>alert('Error deleting appointment: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e3f2fd; 
            padding: 40px;
        }
        h1, h2 {
            color: #007bff;
            margin-bottom: 25px;
            font-size: 1.8em;
            text-align: center;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            margin: 0 auto 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #009CFF;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .status-pending { color: orange; font-weight: bold; }
        .status-confirmed { color: green; font-weight: bold; }
        .status-cancelled { color: red; font-weight: bold; }
        .action-link {
            color: #007bff;
            text-decoration: none;
            margin-right: 10px;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .home-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #009CFF;
            font-weight: bold;
            text-decoration: none;
        }
        .home-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php if ($isLoggedIn): ?>

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <div class="container">
        <h2>Your Booked Appointments</h2>

        <?php
        // Fetch appointments for the logged-in user using Prepared Statements
        $sql = "SELECT 
                    a.appointment_id, 
                    u.username AS doctor_name, 
                    a.appointment_date, 
                    a.appointment_time, 
                    a.service_type, 
                    a.status 
                FROM appointments a
                JOIN users u ON a.doctor_fk_id = u.user_id 
                WHERE a.user_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Doctor</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['appointment_id']; ?></td>
                            <td><?php echo $row['doctor_name']; ?></td>
                            <td><?php echo $row['service_type']; ?></td>
                            <td><?php echo $row['appointment_date']; ?></td>
                            <td><?php echo $row['appointment_time']; ?></td>
                            <td>
                                <span class="status-<?php echo strtolower($row['status']); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="?delete_id=<?php echo $row['appointment_id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this appointment?');"
                                   class="action-link">Delete</a> |
                                <a href="update_appointment.php?update_id=<?php echo $row['appointment_id']; ?>" class="action-link">Update</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #555;">You have no appointments scheduled.</p>
        <?php endif; 
        
        $stmt->close();
        ?>
    </div>

<?php else: ?>
    <div class="container">
        <h2>Please log in to view your appointments.</h2>
        <p style="text-align: center;"><a href="login.php">Click here to Login</a></p>
    </div>
<?php endif; ?>

<a href="../index.php" class="home-link">Back to Home</a>

<?php
if (isset($conn)) {
    $conn->close();
}
?>

</body>
</html>