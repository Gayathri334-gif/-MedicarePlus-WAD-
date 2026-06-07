<?php 
// Start session
session_start();
include('dbconnect.php');
error_reporting(0); // Suppress errors for production
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Medicare Plus</title>
    <style>
        body {
            font-family: sans-serif;
            /* Same gradient background as Register page */
            background: linear-gradient(135deg, #e0f7fa 0%, #e1f5fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
            text-align: center;
            /* Creative Accent Line to match Register page */
            border-top: 5px solid #267ea3d2; 
        }
        h2 { color: #333; margin: 10px 0 5px; }
        .subtitle { color: #777; font-size: 0.9em; margin-bottom: 25px; display: block; }
        
        label {
            display: block;
            text-align: left;
            font-size: 0.85em;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
            margin-left: 5px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #eee;
            border-radius: 8px;
            box-sizing: border-box; 
            transition: 0.3s;
            font-size: 0.95em;
        }
        input:focus { border-color: #267ea3d2; outline: none; background: #f9fcff; }
        
        button {
            width: 100%;
            padding: 12px;
            background: #267ea3d2;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1em;
        }
        button:hover { background: #1a5c7a; transform: scale(1.02); }
        
        .links { margin-top: 25px; font-size: 0.9em; border-top: 1px solid #eee; padding-top: 20px;}
        .links p { margin: 8px 0; color: #666; }
        .links a { color: #267ea3d2; text-decoration: none; font-weight: bold; }
        .links a:hover { text-decoration: underline; }

        .error-msg {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 0.9em;
            display: none; /* Hidden by default */
        }
    </style>
</head>
<body>

<div class="card">
    <img src="image/logo.jpg" alt="Logo" style="height: 50px; margin-bottom: 10px;">
    
    <h1> Patient Login</h1>

    <?php if (isset($login_error)): ?>
        <div class="error-msg" style="display: block;">
            <?php echo $login_error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" placeholder="Enter your username" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required>
        
        <button type="submit" name="log">Login</button>
    </form>

    <div class="links">
        <p>Don't have an account? <a href="register.php">Sign Up</a></p>
        
        <p>Are you a Doctor? <a href="admin_staff_login.php">Staff Login</a></p>
        
        <p><a href="../index.php">Back to Home</a></p>
    </div>
</div>

<?php
// PHP Login Logic
if (isset($_POST["log"])) {
    $usern = $_POST["username"];
    $passw = $_POST["password"];
    
    // Secure query
    if (isset($conn)) {
        $sql = "SELECT user_id, username, pwd FROM users WHERE username=? AND role='patient'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $usern);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row && password_verify($passw, $row['pwd'])) {
            $_SESSION['user_id'] = $row['user_id']; 
            $_SESSION['username'] = $row['username']; 
            
            // Redirect on success
            echo '<script>window.location.href = "../index.php";</script>';
        } else {
            // Show error using JS to keep the styling clean
            echo '<script>alert("Invalid Username or Password!");</script>';
        }
        $stmt->close();
    }
}

if (isset($conn)) {
    $conn->close();
}
?>

</body>
</html>