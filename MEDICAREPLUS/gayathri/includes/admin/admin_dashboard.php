<?php
session_start();
include('../dbconnect.php'); // Include the connection file (assuming it's one directory up)
error_reporting(0);

// --- 🔒 Access Control: Check if user is logged in AND is an admin ---
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

if (!$isLoggedIn || !$isAdmin) {
    // If not logged in or not an admin, redirect them away
    header('Location: ../login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username']);

// Fetch simple counts for the dashboard overview
$total_patients = 0;
$pending_appointments = 0;

if (isset($conn)) {
    // Count total patients (users with role='patient')
    $patient_result = $conn->query("SELECT COUNT(user_id) AS total FROM users WHERE role='patient'");
    if ($patient_result) {
        $total_patients = $patient_result->fetch_assoc()['total'];
    }

    // Count pending appointments
    // The appointments table has a 'status' column
    $pending_result = $conn->query("SELECT COUNT(appointment_id) AS total FROM appointments WHERE status='pending'");
    if ($pending_result) {
        $pending_appointments = $pending_result->fetch_assoc()['total'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* --- General Styling --- */
        :root {
            /* Light Mode Defaults */
            --bg-color: #f4f6f9;
            --main-bg-color: #ffffff;
            --text-color: #333;
            --header-bg: #007bff;
            --header-text: white;
            --sidebar-bg: #2c3e50;
            --sidebar-link: #ecf0f1;
            --sidebar-link-hover: #3498db;
            --card-bg: #f8f9fa;
            --card-border: #ced4da;
        }

        /* --- Dark Mode Variables --- */
        body.dark-mode {
            --bg-color: #1a1a2e;
            --main-bg-color: #2c3850;
            --text-color: #f0f0f0;
            --header-bg: #0d1a3b;
            --header-text: #ffffff;
            --sidebar-bg: #1a1a2e;
            --sidebar-link: #cccccc;
            --sidebar-link-hover: #7b9fe0;
            --card-bg: #1f2a41;
            --card-border: #444;
        }

        /* --- Layout --- */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s, color 0.3s;
            display: flex;
        }
        .main-container {
            display: flex;
            width: 100%;
        }

        /* --- Header --- */
        .header {
            background-color: var(--header-bg);
            color: var(--header-text);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
        }
        .header h2 {
            margin: 0;
            font-size: 1.5em;
        }
        .user-controls {
            display: flex;
            align-items: center;
        }
        .welcome-msg {
            margin-right: 20px;
            font-size: 1em;
            font-weight: 500;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            padding-top: 20px;
            height: 100vh;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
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
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: var(--sidebar-link-hover);
            color: var(--main-bg-color);
        }
        .sidebar a i {
            margin-right: 10px;
        }

        /* --- Content Area --- */
        .content-area {
            flex-grow: 1;
        }
        .dashboard-content {
            padding: 20px;
        }

        /* --- Stats/Cards --- */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-box {
            background-color: var(--main-bg-color);
            border: 1px solid var(--card-border);
            border-left: 5px solid #009CFF;
            border-radius: 8px;
            padding: 20px;
            text-align: left;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s, border-color 0.3s;
        }
        .stat-box h3 {
            margin: 0 0 10px 0;
            color: var(--text-color);
            font-size: 1em;
            opacity: 0.8;
        }
        .stat-box p {
            font-size: 2.5em;
            font-weight: bold;
            color: #009CFF;
            margin: 0;
        }

        /* --- Dark Mode Toggle --- */
        .theme-toggle {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.5em;
            color: var(--header-text);
            margin-left: 15px;
            transition: color 0.2s;
        }
        .theme-toggle:hover {
            opacity: 0.8;
        }
        
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="main-container">

    <div class="sidebar">
        <div class="sidebar-logo">🏥 Clinic Admin</div>
        <a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="manage_appointments.php"><i class="fas fa-calendar-check"></i> Appointments (<?php echo $pending_appointments; ?>)</a>
        <a href="manage_doctors.php"><i class="fas fa-user-md"></i> Manage Doctors</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Patients</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content-area">

        <div class="header">
            <h2>Admin Dashboard</h2>
            <div class="user-controls">
                <span class="welcome-msg">Welcome, **<?php echo $username; ?>**</span>
                
                <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark/light mode">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>

        <div class="dashboard-content">
            <h1>Overview</h1>

            <div class="stats">
                <div class="stat-box">
                    <h3>Total Patients Registered</h3>
                    <p><?php echo $total_patients; ?></p>
                </div>
                <div class="stat-box">
                    <h3>Pending Appointments</h3>
                    <p><?php echo $pending_appointments; ?></p>
                </div>
            </div>
            
            </div>
    </div>
</div>

<script>
    // --- JavaScript for Dark/Light Mode Toggle ---
    const toggleButton = document.getElementById('theme-toggle');
    const body = document.body;
    const icon = toggleButton.querySelector('i');

    // Function to set the theme
    function setTheme(mode) {
        if (mode === 'dark') {
            body.classList.add('dark-mode');
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.remove('dark-mode');
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
            localStorage.setItem('theme', 'light');
        }
    }

    // Load saved theme on startup
    const savedTheme = localStorage.getItem('theme') || 'light';
    setTheme(savedTheme);

    // Toggle event listener
    toggleButton.addEventListener('click', () => {
        const currentTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
        setTheme(currentTheme);
    });
</script>
</body>
</html>