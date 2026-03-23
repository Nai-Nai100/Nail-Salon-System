<?php
header('Content-Type: application/json');
require_once 'config.php';

try {
    if ($conn->connect_error) {
        throw new Exception("Database connection failed");
    }

    // Get all service categories dynamically
    $serviceQuery = "SELECT DISTINCT category FROM tbl_service";
    $serviceResult = $conn->query($serviceQuery);
    
    if ($serviceResult === false) {
        throw new Exception("Service query failed: " . $conn->error);
    }

    $categories = [];
    while ($row = $serviceResult->fetch_assoc()) {
        $categories[] = $conn->real_escape_string($row['category']);
    }

    // Build the dynamic CASE statements
    $caseStatements = [];
    foreach ($categories as $category) {
        $caseStatements[] = "COUNT(CASE WHEN s.category = '$category' THEN 1 END) AS `" . str_replace(' ', '', $category) . "`";
    }

    $query = "SELECT 
                DATE_FORMAT(a.date, '%b') AS month,
                MONTH(a.date) AS month_num,
                YEAR(a.date) AS year,
                " . implode(",\n                ", $caseStatements) . ",
                COUNT(CASE WHEN s.category IS NULL THEN 1 END) AS `OtherServices`
              FROM tbl_appointment a
              LEFT JOIN tbl_service s ON a.service = s.name
              WHERE a.date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
              GROUP BY YEAR(a.date), MONTH(a.date)
              ORDER BY year, month_num";

    $result = $conn->query($query);
    
    if ($result === false) {
        throw new Exception("Appointment query failed: " . $conn->error);
    }

    // Initialize data structure
    $data = ['months' => []];
    foreach ($categories as $category) {
        $data[str_replace(' ', '', $category)] = [];
    }
    $data['OtherServices'] = [];

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data['months'][] = $row['month'];
            foreach ($categories as $category) {
                $cleanCategory = str_replace(' ', '', $category);
                $data[$cleanCategory][] = (int)$row[$cleanCategory];
            }
            $data['OtherServices'][] = (int)$row['OtherServices'];
        }
    } else {
        // Return empty data structure with month labels
        $current = new DateTime();
        $current->modify('first day of this month');
        
        for ($i = 5; $i >= 0; $i--) {
            $month = clone $current;
            $month->modify("-$i months");
            
            $data['months'][] = $month->format('M');
            foreach ($categories as $category) {
                $data[str_replace(' ', '', $category)][] = 0;
            }
            $data['OtherServices'][] = 0;
        }
    }

    echo json_encode($data);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
    exit;
}
?>