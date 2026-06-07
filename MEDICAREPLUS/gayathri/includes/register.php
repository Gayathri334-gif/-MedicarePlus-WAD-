<?php 
// Start session for potential redirects/messages
session_start();
// Regenerate session ID for security
session_regenerate_id(true); 
// Include the database connection file
include('dbconnect.php');
// Enable all error reporting during development
error_reporting(E_ALL);

// Process the form submission
if (isset($_POST['signup'])) {
    $usern = trim($_POST['username']);
    $passw = trim($_POST['pwsd']);
    $confpassw = trim($_POST['conf_pwsd']); 
    $email = trim($_POST['emailid']);
    $user_type = 'patient'; // Default user type

    // 1. Server-side validation: Check if passwords match
    if ($passw !== $confpassw) {
        echo '<script type="text/javascript">alert("Registration failed: Passwords do not match!");</script>';
    } else {
    
        // Hash the password before storing it in the database
        $hashed_password = password_hash($passw, PASSWORD_DEFAULT);

        // SQL to insert new user (using prepared statements for security)
        $stmt = $conn->prepare("INSERT INTO users (username, pwd, email, role) VALUES (?, ?, ?, ?)");

        // Check if prepare() was successful
        if (!$stmt) {
            die("Prepare failed: " . $conn->error); 
        }

        // Bind parameters (s = string)
        $stmt->bind_param("ssss", $usern, $hashed_password, $email, $user_type);
        
        if ($stmt->execute()) {
            echo '<script type="text/javascript">alert("Registration successful. Now you can login");
            window.location="login.php";
            </script>';
        } else {
            // Check for duplicate entry error (MySQL error code 1062)
            if ($conn->errno == 1062) {
                 echo '<script type="text/javascript">alert("Registration failed: Username or Email already exists.");</script>';
            } else {
                 echo "Error executing query: " . $stmt->error;
            }
        }
        $stmt->close();
    } 
}
 
// Close the connection if it wasn't closed above and is still open
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Plus - Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        /* --- GLOBAL STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Roboto', sans-serif;
            /* MATCHED: Light Blue Background */
            background-color: #e0f7fa; 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* --- CARD CONTAINER --- */
        .register-card {
            background: #ffffff;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 10px; /* Soft rounded corners */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            /* MATCHED: Teal Top Border */
            border-top: 5px solid #458ea3; 
        }

        .register-card h3 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        /* --- INPUT FIELDS --- */
        .form-group {
            margin-bottom: 20px;
            position: relative;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: #444;
            font-weight: 700; /* Bold labels */
        }

        input[type="text"], 
        input[type="email"], 
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: none; /* Removed border */
            border-radius: 6px; /* MATCHED: Rounded Rect (not pill) */
            background-color: #eef3f7; /* MATCHED: Light Grey-Blue */
            font-size: 1rem;
            color: #333;
            transition: background-color 0.3s;
            outline: none;
            font-family: 'Roboto', sans-serif;
        }

        input[type="text"]:focus, 
        input[type="email"]:focus, 
        input[type="password"]:focus {
            background-color: #e3ecf3; /* Slightly darker on focus */
        }

        /* --- SUBMIT BUTTON --- */
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px; /* Rounded corners */
            background-color: #458ea3; /* MATCHED: Solid Teal */
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #3b7c8e; /* Darker teal */
        }

        /* --- FOOTER LINKS --- */
        .form-footer {
            margin-top: 25px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .form-footer p {
            margin: 8px 0;
            font-size: 0.9rem;
            color: #777;
        }

        .form-footer a {
            color: #458ea3; /* Match Teal */
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

<div class="register-card">
    <form name="myform" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validatePassword()">
        <h3>Join MediCare Plus</h3>
        <p class="subtitle">Create your patient profile today</p>
        
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Choose a username" required>
        </div>

        <div class="form-group">
            <label for="emailid">Email Address</label>
            <input type="email" name="emailid" id="emailid" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label for="pwsd">Password</label>
            <input type="password" name="pwsd" id="pwsd" placeholder="••••••••" required>
        </div>

        <div class="form-group">
            <label for="conf_pwsd">Confirm Password</label>
            <input type="password" name="conf_pwsd" id="conf_pwsd" placeholder="••••••••" required>
        </div>

        <input type="submit" value="Create Account" name="signup" id="submit">

        <div class="form-footer">
            <p>Already a member? <a href="login.php">Login here</a></p>
            <p>Are you a Doctor? <a href="admin_staff_login.php">Staff Login</a></p>
            <p><a href="../index.php">Back to Home</a></p>
        </div>
    </form>
</div>

<script>
function validatePassword() {
    var password = document.getElementById("pwsd").value;
    var confirmPassword = document.getElementById("conf_pwsd").value;

    if (password !== confirmPassword) {
        alert("Error: Passwords do not match! Please re-enter.");
        document.getElementById("conf_pwsd").value = "";
        return false; 
    }
    return true; 
}
</script>

</body>
</html>