<?php
session_start();
include('../dbconnect.php');
error_reporting(0);

// Access Control
$isLoggedIn = isset($_SESSION['username']);
$isDoctor = (isset($_SESSION['role']) && $_SESSION['role'] == 'doctor');

if (!$isLoggedIn || !$isDoctor) {
    header('Location: ../login.php');
    exit;
}

$doctor_id = $_SESSION['user_id'];
$username = htmlspecialchars($_SESSION['username']);

// Handle Appointment Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appointment_id = filter_input(INPUT_POST, 'appointment_id', FILTER_SANITIZE_NUMBER_INT);
    $new_status = filter_input(INPUT_POST, 'new_status', FILTER_SANITIZE_SPECIAL_CHARS);
    
    $valid_statuses = ['Confirmed', 'Complete', 'Cancelled'];
    if (!empty($appointment_id) && in_array($new_status, $valid_statuses) && isset($conn)) {
        
        $update_stmt = $conn->prepare("
            UPDATE appointments 
            SET status = ? 
            WHERE appointment_id = ? AND doctor_fk_id = ?
        ");
        
        $update_stmt->bind_param("sii", $new_status, $appointment_id, $doctor_id);
        
        if ($update_stmt->execute()) {
            $_SESSION['status_message'] = "Appointment #{$appointment_id} status updated to '{$new_status}'.";
            $_SESSION['status_type'] = 'success';
        } else {
            $_SESSION['status_message'] = "Error updating appointment status: " . $conn->error;
            $_SESSION['status_type'] = 'error';
        }
        $update_stmt->close();
        
        header('Location: doctor_dashboard.php');
        exit;
    } else {
        $_SESSION['status_message'] = "Invalid status update request.";
        $_SESSION['status_type'] = 'error';
    }
}

// Check for status message
$status_message = '';
$status_type = '';
if (isset($_SESSION['status_message'])) {
    $status_message = $_SESSION['status_message'];
    $status_type = $_SESSION['status_type'];
    unset($_SESSION['status_message']);
    unset($_SESSION['status_type']);
}

// Fetch Appointments
$appointments = [];
if (isset($conn)) {
    $stmt = $conn->prepare("
        SELECT 
            a.appointment_id, 
            a.appointment_date, 
            a.appointment_time, 
            a.service_type, 
            a.status,
            u.username AS patient_name
        FROM appointments a
        JOIN users u ON a.user_id = u.user_id
        WHERE a.doctor_fk_id = ? 
        ORDER BY a.appointment_date ASC, a.appointment_time ASC
    ");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    $stmt->close();
}

// Fetch Reports
$reports = [];
if (isset($conn)) {
    $stmt = $conn->prepare("
        SELECT 
            r.report_id, 
            r.title, 
            r.content, 
            r.created_at,
            r.attachment_path,
            u_patient.username AS patient_name,
            u_creator.username AS staff_name
        FROM reports r
        JOIN users u_patient ON r.patient_id = u_patient.user_id
        JOIN users u_creator ON r.created_by_staff_id = u_creator.user_id 
        WHERE r.doctor_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="doctor_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="main-container">

    <div class="sidebar">
        <div class="sidebar-logo">🩺 Dr. Panel</div>
        <a href="doctor_dashboard.php" class="active"><i class="fas fa-calendar-alt"></i> Dashboard</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content-area">

        <div class="header">
            <h2>Doctor Dashboard</h2>
            <span class="welcome-msg">Welcome, <strong><?php echo $username; ?></strong></span>
        </div>

        <div class="dashboard-content">
            <h1>Your Upcoming Schedule</h1>

            <?php if (!empty($status_message)): ?>
                <div class="alert alert-<?php echo $status_type; ?>">
                    <?php echo htmlspecialchars($status_message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($appointments)): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Date & Time</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <th>Action</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $app): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($app['appointment_id']); ?></td>
                        <td><?php echo htmlspecialchars($app['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['appointment_date']) . " @ " . htmlspecialchars($app['appointment_time']); ?></td>
                        <td><?php echo htmlspecialchars($app['service_type']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                                <?php echo htmlspecialchars($app['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="doctor_dashboard.php" class="status-form">
                                <input type="hidden" name="appointment_id" value="<?php echo htmlspecialchars($app['appointment_id']); ?>">
                                <select name="new_status" required>
                                    <option value="">Set Status</option>
                                    <option value="Confirmed" <?php if ($app['status'] == 'Confirmed') echo 'disabled'; ?>>Confirmed</option>
                                    <option value="Complete" <?php if ($app['status'] == 'Complete') echo 'disabled'; ?>>Complete</option>
                                    <option value="Cancelled" <?php if ($app['status'] == 'Cancelled') echo 'disabled'; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status">Update</button>
                            </form>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>You have no appointments scheduled.</p>
            <?php endif; ?>

            <h2>Patient Reports</h2>
            <p>Reports filed by staff for your patients and cases, including any attached documents.</p>

            <?php if (!empty($reports)): ?>
                <?php foreach ($reports as $report): ?>
                <div class="report-card">
                    <h3><?php echo htmlspecialchars($report['title']); ?> (Patient: <?php echo htmlspecialchars($report['patient_name']); ?>)</h3>
                    <div class="report-meta">
                        <div class="report-meta-left">
                            <span>Filed by: <strong><?php echo htmlspecialchars($report['staff_name']); ?></strong></span>
                            <span>Date: <?php echo date('Y-m-d H:i', strtotime($report['created_at'])); ?></span>
                        </div>
                        <div class="attachment-link">
                        <?php if ($report['attachment_path']): ?>
                        <a href="<?php echo '../staff/' . htmlspecialchars($report['attachment_path']); ?>" target="_blank" title="Download Supporting Document">
                            <i class="fas fa-paperclip"></i> Download Attachment
                        </a>
                    <?php else: ?>
                        No Attachment
                    <?php endif; ?>
                    </div>
                    </div>
                    <div class="report-content">
                        <?php echo htmlspecialchars($report['content']); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No new reports have been filed for your patients.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>

<?php 
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>