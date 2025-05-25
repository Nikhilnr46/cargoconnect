<?php
session_start();
include '../includes/db.php';
include '../includes/header.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: book.php");
    exit();
}

// Validate and sanitize inputs
$requiredFields = [
    'sender_name', 'receiver_name', 'cargo_type', 
    'weight', 'transport_method', 'origin', 'destination'
];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header("Location: book.php");
        exit();
    }
}

// Extract and sanitize form data
$senderName = htmlspecialchars($_POST['sender_name']);
$receiverName = htmlspecialchars($_POST['receiver_name']);
$cargoType = htmlspecialchars($_POST['cargo_type']);
$weight = floatval($_POST['weight']);
$transportMethod = htmlspecialchars($_POST['transport_method']);
$origin = htmlspecialchars($_POST['origin']);
$destination = htmlspecialchars($_POST['destination']);
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Calculate price based on transport method and weight
$basePrices = [
    'Road Freight' => 0.50,
    'Air Cargo' => 3.50,
    'Sea Freight' => 0.20
];

if (!isset($basePrices[$transportMethod])) {
    $_SESSION['error'] = "Invalid transport method selected.";
    header("Location: book.php");
    exit();
}

$price = $basePrices[$transportMethod] * $weight;

// Apply surcharges for special cargo types
$surcharges = [
    'Perishable Goods' => 0.20,
    'Hazardous Materials' => 0.50,
    'Oversized Cargo' => 0.30
];

if (isset($surcharges[$cargoType])) {
    $price *= (1 + $surcharges[$cargoType]);
}

// Generate tracking number
$trackingNumber = 'CC' . strtoupper(substr(md5(uniqid()), 0, 8));

try {
    // Insert shipment into database
    $stmt = $pdo->prepare("INSERT INTO shipments 
        (tracking_number, user_id, sender_name, receiver_name, cargo_type, 
         weight, transport_method, origin, destination, price, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Processing')");
    
    $stmt->execute([
        $trackingNumber,
        $userId,
        $senderName,
        $receiverName,
        $cargoType,
        $weight,
        $transportMethod,
        $origin,
        $destination,
        round($price, 2)
    ]);

    // Create initial tracking event
    $shipmentId = $pdo->lastInsertId();
    $stmt = $pdo->prepare("INSERT INTO tracking_events 
        (shipment_id, event_description, location) 
        VALUES (?, 'Shipment created', ?)");
    $stmt->execute([$shipmentId, $origin]);

    // Store tracking number in session for success page
    $_SESSION['tracking_number'] = $trackingNumber;
    $_SESSION['booking_success'] = true;
    
    header("Location: booking_success.php");
    exit();

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $_SESSION['error'] = "An error occurred while processing your booking. Please try again.";
    header("Location: book.php");
    exit();
}
?>