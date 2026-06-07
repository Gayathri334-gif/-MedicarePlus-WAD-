<?php
session_start();
include('dbconnect.php');
error_reporting(0);

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['username']);
$isLoggedId = isset($_SESSION['user_id']);

// Check if the user is trying to update an appointment
if (isset($_GET['update_id'])) {
    $update_id = $_GET['update_id'];
    
    // --- Data Validation and Security Check ---
    // Ensure the user is logged in before proceeding
    if (!$isLoggedIn) {
        echo "<script>alert('You must be logged in to update an appointment.'); window.location.href = 'login.php';</script>";
        exit;
    }

    // Using prepared statement for fetching details for security
    $stmt_fetch = $conn->prepare("
        SELECT 
            a.appointment_id, 
            d.doctor_id, 
            d.full_name AS doctor_name, 
            a.service_type,
            a.appointment_date, 
            a.appointment_time 
        FROM appointments a
        JOIN doctors d ON a.doctor_fk_id = d.doctor_id 
        WHERE a.appointment_id = ? AND a.user_id = ?
    ");
    // The appointment table uses 'appointment_id' as the primary key.
    $stmt_fetch->bind_param("ii", $update_id, $_SESSION['user_id']);
    $stmt_fetch->execute();
    $result = $stmt_fetch->get_result();
    $appointment = $result->fetch_assoc();
    $stmt_fetch->close();


    if ($appointment) {
        // If the appointment exists, handle form submission
        if (isset($_POST['update'])) {
            // Retrieve the selected doctor_id, service_type, date, and time from the form
            $doctor_fk_id = $_POST['doctor_fk_id']; 
            $service_type = $_POST['service_type']; 
            $appointment_date = $_POST['appointment_date'];
            $appointment_time = $_POST['appointment_time'];

            // --- Update the appointment using a prepared statement! ---
            $stmt_update = $conn->prepare("
                UPDATE appointments 
                SET appointment_date = ?, 
                    appointment_time = ?, 
                    doctor_fk_id = ?,
                    service_type = ? 
                WHERE appointment_id = ? AND user_id = ?
            ");
            
            // Bind parameters: ssiisi (string, string, int, string, int, int)
            $stmt_update->bind_param("ssisii", 
                $appointment_date, 
                $appointment_time, 
                $doctor_fk_id,
                $service_type,
                $update_id, 
                $_SESSION['user_id']
            );

            if ($stmt_update->execute()) {
                echo "<script>alert('Appointment updated successfully!'); window.location.href = 'viewappointment.php';</script>";
            } else {
                echo "<script>alert('Error updating appointment: " . $stmt_update->error . "');</script>";
            }
            $stmt_update->close();
        }
    } else {
        echo "<script>alert('Appointment not found or you do not have permission to edit it.'); window.location.href = 'viewappointment.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No appointment selected for update.'); window.location.href = 'viewappointment.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor Appointment</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e3f2fd; /* Light blue background */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
            margin-bottom: 20px;
        }
        h1, h2 {
            color: #007bff; /* Primary blue for heading */
            margin-bottom: 25px;
            font-size: 1.8em;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
            color: #555;
            padding-top: 10px;
        }
        input[type="date"], input[type="time"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1em;
        }
        button[type="submit"] {
            background-color: #009CFF; /* Primary clinic blue */
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
            width: 100%;
            font-weight: bold;
            margin-top: 20px;
        }
        button[type="submit"]:hover {
            background-color: #007bbd;
        }
        a {
            color: #009CFF;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
            display: inline-block;
            padding: 5px 10px;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php if ($isLoggedIn): ?>
        <h1>Update Appointment</h1>
    <?php else: ?>
        <h1>You must log in to update an appointment.</h1>
        <a href="login.php" style="background-color: #009CFF; color: white; padding: 10px 20px; border-radius: 5px;">Login Now</a>
    <?php endif; ?>

    <div class="form-container">
        <h2>Appointment ID: <?php echo htmlspecialchars($appointment['appointment_id']); ?></h2>
        
        <form action="" method="POST">
            
            <label for="service_type">Consultation Type/Department:</label>
            <select id="service_type" name="service_type" required>
                <option value="">-- Choose Department --</option>
                <?php
                    // List the departments available (matching your booking form)
                    $departments = ['Cardiology', 'Neurology', 'Orthopedics', 'Dental Surgery', 'Pulmonary'];
                    foreach ($departments as $dept) {
                        $selected = ($dept == $appointment['service_type']) ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($dept) . "' $selected>" . htmlspecialchars($dept) . "</option>";
                    }
                ?>
            </select>

            <label for="doctor">Select Doctor:</label>
            <select id="doctor" name="doctor_fk_id" required>
                <option value="">-- Choose Doctor --</option>
                <?php
                    // Fetch the list of ALL doctors along with their specialization
                    $query = "
                        SELECT d.doctor_id, d.full_name, d.specialization
                        FROM doctors d
                        JOIN users u ON d.doctor_id = u.user_id 
                        WHERE u.role = 'doctor'
                        ORDER BY d.specialization, d.full_name
                    ";
                    $result = $conn->query($query);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Check if the doctor_id matches the current appointment's doctor_id
                            $selected = ($row['doctor_id'] == $appointment['doctor_id']) ? 'selected' : '';
                            echo "<option value='" . $row['doctor_id'] . "' $selected>" 
                               . htmlspecialchars($row['full_name']) 
                               . " (" . htmlspecialchars($row['specialization']) . ")" 
                               . "</option>";
                        }
                    } else {
                        echo "<option value=''>No doctors available</option>";
                    }
                ?>
            </select>

            <label for="appointment_date">Date:</label>
            <input type="date" id="appointment_date" name="appointment_date" value="<?php echo htmlspecialchars($appointment['appointment_date']); ?>" required>

            <label for="appointment_time">Time:</label>
            <input type="time" id="appointment_time" name="appointment_time" value="<?php echo htmlspecialchars($appointment['appointment_time']); ?>" required>

            <button type="submit" name="update">Update Appointment</button>
        </form>
    </div>
    
    <div style="text-align: center;">
        <a href="viewappointment.php">View My Appointments</a>
    </div>

</body>
</html>

<?php
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>