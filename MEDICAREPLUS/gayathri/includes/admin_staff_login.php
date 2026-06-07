<?php 
session_start();
// Include the connection file
include('dbconnect.php');
error_reporting(0);

$message = '';

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $user_type = $_POST["user_type"];

    // Use prepared statement to prevent SQL injection
    if (isset($conn)) {
        // Query to find user by username AND role
        $stmt = $conn->prepare("SELECT user_id, username, pwd, role FROM users WHERE username=? AND role=?");
        $stmt->bind_param("ss", $username, $user_type);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && password_verify($password, $row['pwd'])) {
            // Set session variables upon successful login
            $_SESSION['user_id'] = $row['user_id']; 
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on role
            if ($row['role'] == 'admin') {
                echo '<script>alert("Admin login successful!"); window.location.href = "admin/admin_dashboard.php";</script>';
                exit;
            } elseif ($row['role'] == 'staff') {
                echo '<script>alert("Staff login successful!"); window.location.href = "staff/staff_dashboard.php";</script>';
                exit;
            } elseif ($row['role'] == 'doctor') {
                echo '<script>alert("Doctor login successful!"); window.location.href = "doctor/doctor_dashboard.php";</script>';
                exit;
            }
        } else {
            // Error message displayed for failed login
            $message = "<div class='error-msg'>Invalid credentials or user role.</div>";
        }
        
        $stmt->close();
    } else {
        $message = "<div class='error-msg'>Database connection error.</div>";
    }
}

// Close connection if it exists
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Portal Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* --- GLOBAL STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            /* Light Blue Background matching screenshot */
            background-color: #e0f7fa; 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* --- CARD CONTAINER --- */
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 10px; /* Slightly rounded corners */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); 
            text-align: center;
            /* THE KEY FEATURE: Teal Top Border */
            border-top: 5px solid #458ea3; 
        }

        /* Logo Placeholder (Optional - helps match layout) */
        .logo-area {
            margin-bottom: 20px;
        }
        .logo-area img {
            height: 50px; /* Adjust based on your logo */
        }

        .login-card h2 {
            color: #333;
            font-size: 1.6rem;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }

        /* --- FORM ELEMENTS --- */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: #444;
            font-weight: 700; /* Bold labels like screenshot */
        }

        /* INPUTS - Matching the screenshot style */
        input[type="text"], 
        input[type="password"], 
        select {
            width: 100%;
            padding: 12px 15px;
            border: none; /* No border, just background */
            border-radius: 6px; /* Soft rounded corners, NOT pill */
            background-color: #eef3f7; /* Very light blue/grey background */
            font-size: 0.95rem;
            color: #333;
            outline: none;
            font-family: 'Roboto', sans-serif;
            transition: background-color 0.3s;
        }

        /* SVG Arrow for Select Box */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23458ea3%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
            background-repeat: no-repeat;
            background-position: right 15px top 50%;
            background-size: 10px auto;
            cursor: pointer;
        }

        input[type="text"]:focus, 
        input[type="password"]:focus, 
        select:focus {
            background-color: #e3ecf3; /* Slightly darker on focus */
        }

        /* BUTTON - Matching the Teal Color */
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background-color: #458ea3; /* Teal color from screenshot */
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #3b7c8e; /* Darker teal on hover */
        }

        /* --- UTILITY & LINKS --- */
        .error-msg {
            color: #d32f2f;
            background-color: #ffebee;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .links {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .links a {
            color: #458ea3; /* Matches the button color */
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Professional Portal</h2>
        <p class="subtitle">Admin, Staff & Doctor Login</p>
        
        <?php echo $message; // Display login error message ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="MediCare Admin" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="•••" required>
            </div>
            
            <div class="form-group">
                <label for="user_type">Role Access</label>
                <select name="user_type" id="user_type" required>
                    <option value="" disabled selected>Select your role</option>
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                    <option value="doctor">Doctor</option> 
                </select>
            </div>
            
            <button type="submit" name="login">Login</button>
        </form>

        <div class="links">
            <p style="font-size: 0.85rem; color: #777; margin-bottom: 5px;">Return to main site?</p>
            <a href="../index.php">Back to Home</a>
        </div>
    </div>

</body>
</html>