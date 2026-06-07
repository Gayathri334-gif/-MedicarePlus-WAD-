<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Include your database connection file
// IMPORTANT: Ensure dbconnect.php is in the same directory and works.
include('dbconnect.php'); 

$doctors = [];

// 1. Check if the specialization parameter is set
if (!isset($_POST['specialization'])) {
    http_response_code(400); // Bad Request
    error_log("FETCH_DOCTORS ERROR: Specialization parameter not received.");
    echo json_encode(['error' => 'Specialization parameter is missing.']);
    exit;
}

$specialization = $_POST['specialization'];

// 2. Check Database Connection
if (!isset($conn) || $conn->connect_error) {
    http_response_code(500); // Internal Server Error
    $db_error = "Database connection failed. Check dbconnect.php credentials.";
    error_log("FETCH_DOCTORS FATAL ERROR: " . $db_error);
    echo json_encode(['error' => $db_error]);
    exit;
}

// 3. Execute the SQL Query
try {
    $stmt = $conn->prepare("
        SELECT 
            u.user_id, 
            u.username, 
            d.specialization
        FROM 
            users u
        JOIN 
            doctors d ON u.user_id = d.doctor_id
        WHERE 
            u.role = 'doctor' AND d.specialization = ?
        ORDER BY 
            u.username
    ");
    
    if ($stmt === false) {
        throw new Exception("SQL Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("s", $specialization);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    }
    
    $stmt->close();

} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    error_log("FETCH_DOCTORS SQL/EXECUTION ERROR: " . $e->getMessage());
    echo json_encode(['error' => 'A server error occurred during doctor lookup.']);
    exit;
}

// Close connection
if (isset($conn)) {
    $conn->close();
}

// 4. Output the successfully retrieved doctors as JSON
echo json_encode($doctors);
?>