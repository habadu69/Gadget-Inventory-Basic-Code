<?php
header('Content-Type: application/json');

// Database Setup
$host    = 'localhost';
$db      = 'gadget_inventory';
$user    = 'root'; 
$pass    = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
     exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM gadgets WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $result = $stmt->fetch();
            echo json_encode($result ? $result : ['status' => 'error', 'message' => 'Gadget not found.']);
        } else {
            $stmt = $pdo->query("SELECT * FROM gadgets ORDER BY id DESC");
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!empty($data['name']) && !empty($data['brand']) && isset($data['price']) && isset($data['stock'])) {
            $category = !empty($data['category']) ? $data['category'] : 'General';
            
            $sql = "INSERT INTO gadgets (name, brand, category, price, stock) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$data['name'], $data['brand'], $category, $data['price'], $data['stock']]);
            echo json_encode(['status' => 'success', 'message' => 'Gadget added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid data provided.']);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!empty($data['id']) && !empty($data['name']) && !empty($data['brand']) && isset($data['price']) && isset($data['stock'])) {
            $category = !empty($data['category']) ? $data['category'] : 'General';
            
            $sql = "UPDATE gadgets SET name = ?, brand = ?, category = ?, price = ?, stock = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$data['name'], $data['brand'], $category, $data['price'], $data['stock'], $data['id']]);
            echo json_encode(['status' => 'success', 'message' => 'Gadget updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!empty($data['id'])) {
            $stmt = $pdo->prepare("DELETE FROM gadgets WHERE id = ?");
            $stmt->execute([$data['id']]);
            echo json_encode(['status' => 'success', 'message' => 'Gadget removed successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
        break;
}
?>