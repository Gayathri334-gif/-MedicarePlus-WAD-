<?php
session_start();
include('includes/dbconnect.php');

// Check if user is logged in
$isLoggedIn = isset($_SESSION['username']);
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : ''; // Get user role

$searchQuery = '';
$doctorResults = [];
$patientResults = [];
$staffResults = [];
$totalResults = 0;
$searchMessage = '';

if (isset($_GET['q'])) {
    $searchQuery = trim($_GET['q']);
    
    if (!empty($searchQuery) && isset($conn)) {
        $searchTerm = "%{$searchQuery}%";
        
        // --- 1. SEARCH DOCTORS (Everyone can see this) ---
        $stmt = $conn->prepare("
            SELECT doctor_id, full_name, specialization, phone_number, email 
            FROM doctors 
            WHERE full_name LIKE ? OR specialization LIKE ?
            LIMIT 10
        ");
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) { $doctorResults[] = $row; }
        $stmt->close();

        // --- 2. SEARCH PATIENTS (Only Admin/Staff/Doctor can see) ---
        if ($userRole == 'admin' || $userRole == 'staff' || $userRole == 'doctor') {
            // Assuming your patients table has first_name, last_name, phone, etc.
            // Adjust column names if your database is different
            $stmt = $conn->prepare("
                SELECT patient_id, first_name, last_name, phone, email 
                FROM patients 
                WHERE first_name LIKE ? OR last_name LIKE ? OR phone LIKE ?
                LIMIT 10
            ");
            $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) { $patientResults[] = $row; }
            $stmt->close();
        }

        // --- 3. SEARCH STAFF/USERS (Only Admin can see) ---
        if ($userRole == 'admin') {
            $stmt = $conn->prepare("
                SELECT user_id, username, email, role 
                FROM users 
                WHERE username LIKE ? AND role != 'patient'
                LIMIT 10
            ");
            $stmt->bind_param("s", $searchTerm);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) { $staffResults[] = $row; }
            $stmt->close();
        }

        // Calculate Totals
        $totalResults = count($doctorResults) + count($patientResults) + count($staffResults);
        
        if ($totalResults == 0) {
            $searchMessage = "No results found for '<strong>" . htmlspecialchars($searchQuery) . "</strong>'";
        } else {
            $searchMessage = $totalResults . " result(s) found for '<strong>" . htmlspecialchars($searchQuery) . "</strong>'";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Search - Medicare Plus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        h1 { color: #007bff; margin-bottom: 20px; }
        
        .search-message {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #007bff;
        }

        .back-link {
            display: inline-block;
            color: #007bff;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .back-link:hover { text-decoration: underline; }

        /* Section Styling */
        .section-title {
            font-size: 1.5rem;
            color: #444;
            margin: 30px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e1e1e1;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        /* Card Styling */
        .result-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            border-top: 4px solid #ddd;
        }
        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        /* Specific Colors for Categories */
        .card-doctor { border-top-color: #007bff; } /* Blue for Doctors */
        .card-patient { border-top-color: #28a745; } /* Green for Patients */
        .card-staff { border-top-color: #ffc107; }   /* Yellow for Staff */

        .card-name {
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        .card-sub {
            color: #007bff;
            font-size: 0.95em;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .info-row {
            font-size: 0.9em;
            color: #666;
            margin: 5px 0;
        }
        .info-row i {
            width: 20px;
            color: #888;
        }
    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container">
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    
    <h1><i class="fas fa-search"></i> Global Search Results</h1>
    
    <div class="search-message">
        <?php echo $searchMessage; ?>
    </div>
    
    <?php if (!empty($doctorResults)): ?>
        <h2 class="section-title"><i class="fas fa-user-md" style="color: #007bff;"></i> Doctors</h2>
        <div class="results-grid">
            <?php foreach ($doctorResults as $doc): ?>
                <div class="result-card card-doctor">
                    <div class="card-name"><?php echo htmlspecialchars($doc['full_name']); ?></div>
                    <div class="card-sub"><?php echo htmlspecialchars($doc['specialization']); ?></div>
                    <div class="info-row"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($doc['phone_number']); ?></div>
                    <div class="info-row"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($doc['email']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($patientResults)): ?>
        <h2 class="section-title"><i class="fas fa-user-injured" style="color: #28a745;"></i> Patients</h2>
        <div class="results-grid">
            <?php foreach ($patientResults as $pat): ?>
                <div class="result-card card-patient">
                    <div class="card-name"><?php echo htmlspecialchars($pat['first_name'] . ' ' . $pat['last_name']); ?></div>
                    <div class="card-sub">ID: <?php echo htmlspecialchars($pat['patient_id']); ?></div>
                    <div class="info-row"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($pat['phone']); ?></div>
                    <div class="info-row"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($pat['email']); ?></div>
                    </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($staffResults)): ?>
        <h2 class="section-title"><i class="fas fa-id-badge" style="color: #ffc107;"></i> Staff & Users</h2>
        <div class="results-grid">
            <?php foreach ($staffResults as $staff): ?>
                <div class="result-card card-staff">
                    <div class="card-name"><?php echo htmlspecialchars($staff['username']); ?></div>
                    <div class="card-sub" style="text-transform: capitalize;"><?php echo htmlspecialchars($staff['role']); ?></div>
                    <div class="info-row"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($staff['email']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>

<?php
if (isset($conn)) {
    $conn->close();
}
?>