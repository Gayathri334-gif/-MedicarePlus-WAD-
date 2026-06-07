<?php
session_start();
include('dbconnect.php');

header('Content-Type: application/json');

$results = [];

if (isset($_GET['term']) && !empty($_GET['term'])) {
    $searchTerm = trim($_GET['term']);
    $searchPattern = "%{$searchTerm}%";
    
    if (isset($conn)) {
        // Search doctors by name or specialization
        $stmt = $conn->prepare("
            SELECT 
                d.doctor_id,
                d.full_name,
                d.specialization
            FROM doctors d
            WHERE d.full_name LIKE ? 
               OR d.specialization LIKE ?
            LIMIT 8
        ");
        $stmt->bind_param("ss", $searchPattern, $searchPattern);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $results[] = [
                'id' => $row['doctor_id'],
                'name' => $row['full_name'],
                'specialty' => $row['specialization'],
                'label' => $row['full_name'] . ' - ' . $row['specialization']
            ];
        }
        $stmt->close();
        $conn->close();
    }
}

echo json_encode($results);
?>
