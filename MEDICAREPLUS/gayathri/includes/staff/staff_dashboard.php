<?php
session_start();
include('../dbconnect.php'); 
error_reporting(0);

// Define the directory where uploaded files will be stored
$target_dir = "uploads/reports/"; 

// Ensure the directory exists and is writable
if (!is_dir($target_dir)) {
    // Attempt to create the directory with full permissions recursively
    if (!mkdir($target_dir, 0777, true)) {
        // Handle error if directory cannot be created
        die("Fatal Error: Failed to create upload directory {$target_dir}. Check permissions.");
    }
}

// --- 🔒 Access Control: Check if user is logged in AND is staff/admin (allowing staff to manage appointments) ---
$isLoggedIn = isset($_SESSION['username']);
$isStaff = (isset($_SESSION['role']) && ($_SESSION['role'] == 'staff' || $_SESSION['role'] == 'admin')); // Admins often help staff

if (!$isLoggedIn || !$isStaff) {
    header('Location: ../login.php'); 
    exit;
}

$message = '';
$username = htmlspecialchars($_SESSION['username']);
$current_tab = $_GET['tab'] ?? 'appointments'; // Default tab

// --- 1. Handle Appointment Status Update ---
if (isset($_POST['update_status']) && isset($conn)) {
    $appointment_id = $_POST['appointment_id'];
    $new_status = $_POST['new_status'];

    if ($new_status == 'pending' || $new_status == 'confirmed' || $new_status == 'cancelled' || $new_status == 'complete') {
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

// ----------------------------------------------------------------------
// --- 2. Handle Report Submission (File Upload & DB Insert) ---
// ----------------------------------------------------------------------
if (isset($_POST['submit_report']) && isset($conn)) {
    
    // 2.1 Get Text Input Data and sanitize
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $title = trim($_POST['report_title']);
    $content = trim($_POST['report_content']);
    $created_by = (int)$_POST['created_by'];
    $attachment_path = NULL; // Default to NULL if no file is uploaded

    // 2.2 Handle File Upload
    $upload_ok = 1;

    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] === UPLOAD_ERR_OK) {
        
        $file_name = basename($_FILES["report_file"]["name"]);
        // Create a unique target path: uploads/reports/UNIQUEID_FILENAME.EXT
        $target_file = $target_dir . uniqid() . "_" . preg_replace('/[^a-zA-Z0-9\.]/', '_', $file_name); 
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validation Checks
        if ($_FILES["report_file"]["size"] > 5000000) { // 5MB limit
            $message .= "<p class='error'>Sorry, the file is too large (max 5MB).</p>";
            $upload_ok = 0;
        }

        // Allowed file formats
        $allowed_types = array('pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx');
        if (!in_array($file_type, $allowed_types)) {
            $message .= "<p class='error'>Sorry, only PDF, DOC, DOCX, JPG, JPEG, & PNG files are allowed.</p>";
            $upload_ok = 0;
        }

        if ($upload_ok == 1) {
            if (move_uploaded_file($_FILES["report_file"]["tmp_name"], $target_file)) {
                // Success: Store the relative path to be saved in the database
                $attachment_path = $target_file;
            } else {
                $message .= "<p class='error'>Sorry, there was an error moving the uploaded file.</p>";
                $upload_ok = 0;
            }
        }
    }
    
    // 2.3 Database Insertion (Only proceed if file upload was successful OR no file was provided)
    if ($upload_ok == 1 && !empty($title) && !empty($content)) {
        
        // NOTE: 'reports' table must now include 'created_by_staff_id' and 'attachment_path' columns!
        try {
            $sql = "INSERT INTO reports 
                    (patient_id, doctor_id, title, content, created_by_staff_id, attachment_path) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            // iissis (patient_id, doctor_id, title, content, created_by, attachment_path)
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissis", 
                $patient_id, 
                $doctor_id, 
                $title, 
                $content, 
                $created_by,
                $attachment_path // NULL if no file, or string path if file uploaded
            );
            
            if ($stmt->execute()) {
                $message = "<p class='success'>Report for Patient ID {$patient_id} created successfully! " . 
                           ($attachment_path ? "File uploaded." : "") . "</p>";
            } else {
                $message = "<p class='error'>Error creating report: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } catch (Exception $e) {
            $message = "<p class='error'>Database Error (Check 'reports' table structure): " . $e->getMessage() . "</p>";
        }
    } else if ($upload_ok == 0) {
        // Error message for file upload already set in $message, no further action needed here.
    }
}

// --- 3. Handle Newsletter Subscription Status Change (New Feature) ---
if (isset($_POST['update_subscription']) && isset($conn)) {
    $sub_id = $_POST['subscription_id'];
    $new_status = $_POST['subscription_status']; // 'active' or 'inactive'

    // Assuming a new table 'newsletter_subs' exists with columns: sub_id, email, status
    try {
        $stmt = $conn->prepare("UPDATE newsletter_subs SET status = ? WHERE sub_id = ?");
        $stmt->bind_param("si", $new_status, $sub_id);
        
        if ($stmt->execute()) {
            $message = "<p class='success'>Subscription ID {$sub_id} updated to '{$new_status}' successfully!</p>";
        } else {
            $message = "<p class='error'>Error updating subscription: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } catch (Exception $e) {
        $message = "<p class='error'>Database Error (Check 'newsletter_subs' table structure): " . $e->getMessage() . "</p>";
    }
}

// ----------------------------------------------------------------------
// --- 4. Fetch Data based on the current tab (UPDATED to fetch Reports) ---
// ----------------------------------------------------------------------
$data = [];
$users_list = [];

if (isset($conn)) {
    if ($current_tab == 'appointments' || $current_tab == 'reports') {
        // Fetch All Appointments for Appointments Tab
        $sql_appointments = "
            SELECT 
                a.appointment_id, a.service_type, a.appointment_date, a.appointment_time, a.status,
                u.username AS patient_name, u.user_id AS patient_id,
                d.full_name AS doctor_name, d.doctor_id
            FROM appointments a
            JOIN users u ON a.user_id = u.user_id
            JOIN doctors d ON a.doctor_fk_id = d.doctor_id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ";
        $result_appointments = $conn->query($sql_appointments);
        if ($result_appointments) {
            while ($row = $result_appointments->fetch_assoc()) { $data['appointments'][] = $row; }
        }
        
        // Fetch all patients and doctors for the Reports Form
        $sql_users = "SELECT user_id, username, role FROM users WHERE role IN ('patient', 'doctor')";
        $result_users = $conn->query($sql_users);
        if ($result_users) {
            while ($row = $result_users->fetch_assoc()) { $users_list[] = $row; }
        }
    }
    
    // --- NEW: Fetch Reports for Reports Tab Display ---
    if ($current_tab == 'reports') {
        $sql_reports = "
            SELECT 
                r.report_id, r.title, r.content, r.created_at, r.attachment_path,
                u_patient.username AS patient_name,
                u_doctor.username AS doctor_name,
                u_creator.username AS staff_creator
            FROM reports r
            JOIN users u_patient ON r.patient_id = u_patient.user_id
            JOIN users u_doctor ON r.doctor_id = u_doctor.user_id 
            JOIN users u_creator ON r.created_by_staff_id = u_creator.user_id
            ORDER BY r.created_at DESC
        ";
        $result_reports = $conn->query($sql_reports);
        if ($result_reports) {
            while ($row = $result_reports->fetch_assoc()) { 
                $data['reports'][] = $row; 
            }
        }
    }
    // --- END NEW REPORT FETCH ---
    
    if ($current_tab == 'subscriptions') {
        // Fetch All Subscriptions
        $sql_subs = "SELECT * FROM newsletter_subs ORDER BY sub_id DESC";
        $result_subs = $conn->query($sql_subs);
        if ($result_subs) {
            while ($row = $result_subs->fetch_assoc()) { $data['subscriptions'][] = $row; }
        }
    }

    if ($current_tab == 'users') {
        // Fetch All Users (Patients and Staff) for User Management
        $sql_users_mgt = "SELECT user_id, username, email, role, registration_date FROM users WHERE role IN ('patient', 'staff') ORDER BY role, username";
        $result_users_mgt = $conn->query($sql_users_mgt);
        if ($result_users_mgt) {
            while ($row = $result_users_mgt->fetch_assoc()) { $data['users'][] = $row; }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - <?php echo ucfirst($current_tab); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS from your theme (Consolidated & Adapted) */
        :root {
            --bg-color: #f4f6f9;
            --main-bg-color: #ffffff;
            --text-color: #333;
            --header-bg: #40c4ff;
            --header-text: white;
            --sidebar-bg: #597d8e;
            --sidebar-link: #ecf0f1;
            --sidebar-link-hover: #40c4ff;
            --primary-color: #009CFF; /* Used for buttons/accents */
            --staff-primary: #40c4ff; /* Main staff color */
            --success-color: #28a745;
            --cancel-color: #dc3545;
            --pending-color: #ffc107;
            --complete-color: #17a2b8;
        }

        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background-color: var(--bg-color); color: var(--text-color); display: flex; }
        .main-container { display: flex; width: 100%; }

        /* Sidebar */
        .sidebar { width: 250px; background-color: var(--sidebar-bg); padding-top: 20px; height: 100vh; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1); }
        .sidebar-logo { color: var(--header-text); text-align: center; padding: 10px 0 30px 0; font-size: 1.5em; font-weight: bold; }
        .sidebar a { display: block; color: var(--sidebar-link); padding: 15px 20px; text-decoration: none; transition: background-color 0.2s, color 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: var(--sidebar-link-hover); color: var(--main-bg-color); }

        /* Content */
        .content-area { flex-grow: 1; }
        .header { background-color: var(--staff-primary); color: var(--header-text); padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); width: 100%; }
        .dashboard-content { padding: 20px; }
        h1 { color: var(--staff-primary); border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px; }

        /* Tab Navigation */
        .tab-nav { margin-bottom: 20px; border-bottom: 2px solid #ddd; }
        .tab-nav a { 
            padding: 10px 15px; display: inline-block; text-decoration: none; color: var(--text-color); font-weight: bold; border-radius: 5px 5px 0 0;
            margin-right: 5px; border: 1px solid transparent; 
        }
        .tab-nav a.active { 
            background-color: var(--main-bg-color); border-color: #ddd; border-bottom: 2px solid var(--main-bg-color); 
            color: var(--staff-primary); 
        }

        /* Message Styling */
        .message { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        .success { background-color: #d4edda; color: var(--success-color); border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: var(--cancel-color); border: 1px solid #f5c6cb; }

        /* Table & Form Styling (Simplified) */
        .data-table { width: 100%; border-collapse: collapse; background-color: var(--main-bg-color); box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); }
        .data-table th, .data-table td { padding: 10px; text-align: left; border-bottom: 1px solid #e0e0e0; font-size: 0.9em; }
        .data-table th { background-color: #f0f0f0; font-weight: bold; color: #555; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-weight: bold; text-transform: capitalize; font-size: 0.8em; }
        .status-pending { background-color: var(--pending-color); color: #856404; }
        .status-confirmed { background-color: var(--success-color); color: white; }
        .status-cancelled { background-color: var(--cancel-color); color: white; }
        .status-complete { background-color: var(--complete-color); color: white; }

        .action-form select, .action-form button { padding: 6px; border-radius: 4px; border: 1px solid #ccc; }
        .action-form button { background-color: var(--staff-primary); color: white; cursor: pointer; border: none; }
        
        .report-form input[type="text"], .report-form textarea, .report-form select, .report-form input[type="file"] {
            width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .report-form button { background-color: var(--staff-primary); color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<div class="main-container">

    <div class="sidebar">
        <div class="sidebar-logo">🩺 Clinic Staff</div>
        <a href="staff_dashboard.php?tab=appointments" class="<?php echo ($current_tab == 'appointments') ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Appointments</a>
        <a href="staff_dashboard.php?tab=reports" class="<?php echo ($current_tab == 'reports') ? 'active' : ''; ?>"><i class="fas fa-file-medical"></i> Patient Reports</a>
        <a href="staff_dashboard.php?tab=subscriptions" class="<?php echo ($current_tab == 'subscriptions') ? 'active' : ''; ?>"><i class="fas fa-envelope-open-text"></i> Newsletter Subs</a>
        <a href="staff_dashboard.php?tab=users" class="<?php echo ($current_tab == 'users') ? 'active' : ''; ?>"><i class="fas fa-users"></i> User Management</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content-area">

        <div class="header">
            <h2>Staff Dashboard</h2>
            <span class="welcome-msg">Welcome, **<?php echo $username; ?>**</span>
        </div>

        <div class="dashboard-content">
            <h1><?php echo ucfirst($current_tab); ?> Management</h1>
            <?php echo $message; ?>

            <div class="tab-nav">
                <a href="staff_dashboard.php?tab=appointments" class="<?php echo ($current_tab == 'appointments') ? 'active' : ''; ?>">Appointments</a>
                <a href="staff_dashboard.php?tab=reports" class="<?php echo ($current_tab == 'reports') ? 'active' : ''; ?>">Reports</a>
                <a href="staff_dashboard.php?tab=subscriptions" class="<?php echo ($current_tab == 'subscriptions') ? 'active' : ''; ?>">Subscriptions</a>
                <a href="staff_dashboard.php?tab=users" class="<?php echo ($current_tab == 'users') ? 'active' : ''; ?>">Users</a>
            </div>

            <?php if ($current_tab == 'appointments'): ?>
                <?php include 'staff_appointments_tab.php'; // Included Tab for Appointments ?>

            <?php elseif ($current_tab == 'reports'): ?>
                <?php include 'staff_reports_tab.php'; // Included Tab for Reports ?>

            <?php elseif ($current_tab == 'subscriptions'): ?>
                <?php include 'staff_subscriptions_tab.php'; // Included Tab for Subscriptions ?>

            <?php elseif ($current_tab == 'users'): ?>
                <?php include 'staff_users_tab.php'; // Included Tab for User Management ?>
            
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