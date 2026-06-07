<?php
session_start();
include('../dbconnect.php'); // Assuming dbconnect.php is one directory up
error_reporting(0);

// --- 🔒 Access Control: Check if user is logged in AND is an admin ---
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

if (!$isLoggedIn || !$isAdmin) {
    header('Location: ../login.php');
    exit;
}

$message = '';

// --- 1. Handle Appointment Status Update ---
if (isset($_POST['update_status']) && isset($conn)) {
    $appointment_id = $_POST['appointment_id'];
    $new_status = $_POST['new_status'];

    if ($new_status == 'pending' || $new_status == 'confirmed' || $new_status == 'cancelled') {
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
        $stmt->bind_param("si", $new_status, $appointment_id);

        if ($stmt->execute()) {
            $message = "<p class='success'>Appointment ID {$appointment_id} status updated to '{$new_status}' successfully!</p>";
        } else {
            $message = "<p class='error'>Error updating status: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>Invalid status value submitted.</p>";
    }
}

// --- 2. Fetch All Appointments ---
$appointments = [];
if (isset($conn)) {
    // Select appointments joining with users (for patient name) and doctors (for doctor name/specialization)
    $sql = "
        SELECT 
            a.appointment_id, 
            a.service_type, 
            a.appointment_date, 
            a.appointment_time, 
            a.status,
            u.username AS patient_name,
            d.full_name AS doctor_name,
            d.specialization
        FROM appointments a
        JOIN users u ON a.user_id = u.user_id
        JOIN doctors d ON a.doctor_fk_id = d.doctor_id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    }
}

// Close connection at the end of the script
if (isset($conn) && $conn->ping()) {
    // Note: Connection will be closed in the final PHP block
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Base styles inherited from admin_dashboard.php */
        :root {
            --bg-color: #f4f6f9;
            --main-bg-color: #ffffff;
            --text-color: #333;
            --header-bg: #007bff;
            --header-text: white;
            --sidebar-bg: #2c3e50;
            --sidebar-link: #ecf0f1;
            --sidebar-link-hover: #3498db;
            --primary-color: #009CFF;
            --success-color: #28a745;
            --cancel-color: #dc3545;
            --pending-color: #ffc107;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
        }
        .main-container {
            display: flex;
            width: 100%;
        }

        /* Sidebar Styling (Simplified for inclusion here) */
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            padding-top: 20px;
            height: 100vh;
        }
        .sidebar-logo {
            color: var(--header-text);
            text-align: center;
            padding: 10px 0 30px 0;
            font-size: 1.5em;
            font-weight: bold;
        }
        .sidebar a {
            display: block;
            color: var(--sidebar-link);
            padding: 15px 20px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: var(--sidebar-link-hover);
            color: var(--main-bg-color);
        }

        /* Content Styling */
        .content-area {
            flex-grow: 1;
            padding: 20px;
        }
        h1 {
            color: var(--primary-color);
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        /* Message Styling */
        .message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .success { background-color: #d4edda; color: var(--success-color); border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: var(--cancel-color); border: 1px solid #f5c6cb; }

        /* Table Styling */
        .appointment-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--main-bg-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .appointment-table th, .appointment-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.9em;
        }
        .appointment-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            color: #555;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            text-transform: capitalize;
            font-size: 0.8em;
        }
        .status-pending { background-color: var(--pending-color); color: #856404; }
        .status-confirmed { background-color: var(--success-color); color: white; }
        .status-cancelled { background-color: var(--cancel-color); color: white; }

        /* Form/Action Styling */
        .status-form select {
            padding: 5px;
            border-radius: 4px;
            margin-right: 5px;
        }
        .status-form button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .status-form button:hover {
            background-color: #007bbd;
        }
    </style>
</head>
<body>

<div class="main-container">

    <div class="sidebar">
        <div class="sidebar-logo">🏥 Clinic Admin</div>
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="manage_appointments.php" class="active"><i class="fas fa-calendar-check"></i> Manage Appointments</a>
        <a href="manage_doctors.php"><i class="fas fa-user-md"></i> Manage Doctors</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Patients</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content-area">
        <h1>Manage All Appointments</h1>

        <?php echo $message; ?>

        <?php if (!empty($appointments)): ?>
        <table class="appointment-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Department</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $app): ?>
                <tr>
                    <td><?php echo htmlspecialchars($app['appointment_id']); ?></td>
                    <td><?php echo htmlspecialchars($app['patient_name']); ?></td>
                    <td><?php echo htmlspecialchars($app['doctor_name']); ?></td>
                    <td><?php echo htmlspecialchars($app['service_type']); ?></td>
                    <td><?php echo htmlspecialchars($app['appointment_date']) . " @ " . htmlspecialchars($app['appointment_time']); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                            <?php echo htmlspecialchars($app['status']); ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" class="status-form" style="display: flex; align-items: center;">
                            <input type="hidden" name="appointment_id" value="<?php echo htmlspecialchars($app['appointment_id']); ?>">
                            <select name="new_status" required>
                                <option value="pending" <?php echo ($app['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo ($app['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirm</option>
                                <option value="cancelled" <?php echo ($app['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancel</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No appointments found in the system.</p>
        <?php endif; ?>

    </div>
</div>

</body>
</html>

<?php 
// Final closing of the connection
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>