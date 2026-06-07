<?php
// Database connection details
$servername = "localhost"; // Usually 'localhost' for local development
$dbusername = "root";     // Default XAMPP/WAMP username
$dbpassword = "";         // Default XAMPP/WAMP password (often blank)
$dbname = "gayathri";     // Your database name from gayathri.sql

// Create connection
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    // Log the error to the server's error log
    error_log("Database Connection failed: " . $conn->connect_error);
    
    // For development, you can uncomment the die() line to see the error immediately, 
    // but in a live AJAX environment, it's better to let the script fail gracefully 
    // so the error handling in fetch_doctors.php can catch it.
    // die("Connection failed: " . $conn->connect_error); 
}
// Note: If connection is successful, $conn object is available for use.
?>