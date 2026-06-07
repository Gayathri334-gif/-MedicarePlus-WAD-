<?php
session_start();
include('dbconnect.php'); 
error_reporting(0);

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['username']);
$isLoggedId = isset($_SESSION['user_id']);
$message = '';

// Check database connection
if (isset($conn) && $conn->connect_error) {
    $message .= "<div class='alert alert-danger'>Database Connection failed: " . $conn->connect_error . "</div>";
    $conn = null; 
}

// --- PHP Appointment Submission Handling ---
if (isset($_POST['appointment']) && $conn) {
    if (!$isLoggedIn) {
        $message = '<div class="alert alert-danger">Please log in to your account to book an appointment.</div>';
    } else {
        // Get form values
        $user_id = $_SESSION['user_id'];
        $doctor_id = $_POST['doctor_id'];
        $service_type = $_POST['service_type'];
        $appointment_date = $_POST['appointment_date'];
        $appointment_time = $_POST['appointment_time'];
        $status = 'pending';

        // Using Prepared Statements for Security
        $stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor_fk_id, service_type, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?, ?)");

        // Bind parameters: iissss (i=integer, s=string)
        $stmt->bind_param("iissss", $user_id, $doctor_id, $service_type, $appointment_date, $appointment_time, $status);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Appointment booked successfully! We will confirm soon.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error booking appointment: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Medicare Plus</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        /* --- Modern Design Styles --- */
        body {
            font-family: sans-serif;
            background: linear-gradient(135deg, #e0f7fa 0%, #e1f5fe 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .header-msg {
            text-align: center;
            margin-bottom: 20px;
            color: #143747ff;
        }

        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            border-top: 5px solid #267ea3d2; /* Blue Accent */
        }

        h2 {
            color: #333;
            margin-top: 0;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
            font-size: 0.9em;
            margin-left: 5px;
        }

        /* Inputs */
        input[type="text"], input[type="email"], input[type="tel"], select, input[type="date"], input[type="time"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 0.95em;
            transition: 0.3s;
            background: #f9f9f9;
        }

        input:focus, select:focus {
            border-color: #267ea3d2;
            outline: none;
            background: #fff;
        }

        /* Button */
        button[type="submit"] {
            background-color: #267ea3d2;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            transition: 0.3s;
            width: 100%;
            font-weight: bold;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #1a5c7a;
            transform: scale(1.02);
        }

        /* Links & Alerts */
        .links {
            margin-top: 20px;
            text-align: center;
            font-size: 0.9em;
        }
        .links a {
            color: #267ea3d2;
            text-decoration: none;
            font-weight: bold;
            margin: 0 10px;
        }
        .links a:hover { text-decoration: underline; }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            width: 100%;
            max-width: 500px;
            font-weight: bold;
        }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div class="header-msg">
        <?php if ($isLoggedIn): ?>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <p>Fill the form below to book your Appoinment.</p>
        <?php else: ?>
            <h1>Welcome to Medicare Plus</h1>
            <p><a href="login.php" style="color: #267ea3d2; font-weight:bold;">Login here</a> to book an appointment.</p>
        <?php endif; ?>
    </div>

    <?php echo $message; ?>

    <div class="form-container">
        <h2>Book Appointment</h2>
        
        <form action="" method="POST">
            
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required 
                   value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" 
                   <?php echo $isLoggedIn ? 'readonly' : ''; ?>>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="name@example.com" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="077 123 4567" required>
            
            <label for="service_type">Select Department</label>
            <select id="service_type" name="service_type" required>
                <option value="">-- Choose Department --</option>
                <option value="Cardiology">Cardiology</option>
                <option value="Neurology">Neurology</option>
                <option value="Orthopedics">Orthopedics</option>
                <option value="Dental Surgery">Dental Surgery</option>
                <option value="Pulmonary">Pulmonary</option>
            </select>

            <label for="doctor_id">Select Doctor</label>
            <select id="doctor_id" name="doctor_id" required>
                <option value="">-- Choose Doctor --</option>
                <?php
                    // Display initial list of all doctors
                    if (isset($conn) && $conn->ping()) {
                        $query = "SELECT u.user_id, u.username, d.specialization 
                                  FROM users u JOIN doctors d ON u.user_id = d.doctor_id 
                                  WHERE u.role='doctor' 
                                  ORDER BY d.specialization, u.username";
                        $result = $conn->query($query);

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['user_id'] . "'>" 
                                   . htmlspecialchars($row['username']) 
                                   . " (" . htmlspecialchars($row['specialization']) . ")</option>";
                            }
                        } else {
                            echo "<option value=''>No doctors available</option>";
                        }
                    }
                ?>
            </select>

            <label for="date">Date</label>
            <input type="date" id="date" name="appointment_date" required>

            <label for="time">Time</label>
            <input type="time" id="time" name="appointment_time" required>

            <button type="submit" name="appointment">Confirm Booking</button>
        </form>
    </div>

    <div class="links">
        <a href="viewappointment.php">View My Appointments</a> | 
        <a href="../index.php">Back to Home</a>
    </div>

    <?php if (isset($conn) && $conn->ping()) { $conn->close(); } ?>
    
    <script>
        $(document).ready(function(){
            $('#service_type').on('change', function(){
                var selectedDepartment = $(this).val();
                var doctorSelect = $('#doctor_id');
                
                doctorSelect.html('<option value="">Loading Doctors...</option>');

                if (selectedDepartment === "") {
                    doctorSelect.html('<option value="">-- Choose Doctor --</option>');
                    return; 
                }

                $.ajax({
                    url: 'fetch_doctors.php', // Ensure this file exists
                    type: 'POST',
                    data: { specialization: selectedDepartment },
                    dataType: 'json',
                    success: function(response) {
                        doctorSelect.empty(); 
                        doctorSelect.append('<option value="">-- Choose Doctor --</option>');

                        if (response.length > 0) {
                            $.each(response, function(index, doctor) {
                                doctorSelect.append(
                                    '<option value="' + doctor.user_id + '">' + 
                                    doctor.username + ' (' + doctor.specialization + ')</option>'
                                );
                            });
                        } else {
                            doctorSelect.append('<option value="">No doctors found</option>');
                        }
                    },
                    error: function() {
                        doctorSelect.html('<option value="">Error loading doctors</option>');
                    }
                });
            });
        });
    </script>

</body>
</html>