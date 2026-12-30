<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Content-Type: application/json");
    echo json_encode([]);
    exit();
}

header("Content-Type: application/json");

include 'dbconnect.php';

$type = $_GET['type'] ?? '';
$query = $_GET['q'] ?? '';

if (empty($query) || !in_array($type, ['participant', 'club'])) {
    echo json_encode([]);
    exit();
}

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $suggestions = [];
    
    if ($type === 'participant') {
        $searchTerm = '%' . $query . '%';
        $stmt = $conn->prepare("SELECT id, firstname, surname FROM participant WHERE firstname LIKE :search OR surname LIKE :search ORDER BY surname ASC LIMIT 10");
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($results as $row) {
            $suggestions[] = [
                'id' => $row['id'],
                'label' => $row['firstname'] . ' ' . $row['surname'],
                'value' => $row['firstname'] . ' ' . $row['surname']
            ];
        }
    } elseif ($type === 'club') {
        $searchTerm = '%' . $query . '%';
        $stmt = $conn->prepare("SELECT id, name FROM club WHERE name LIKE :search ORDER BY name ASC LIMIT 10");
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($results as $row) {
            $suggestions[] = [
                'id' => $row['id'],
                'label' => $row['name'],
                'value' => $row['name']
            ];
        }
    }
    
    echo json_encode($suggestions);
} catch(PDOException $e) {
    echo json_encode([]);
}
?>
