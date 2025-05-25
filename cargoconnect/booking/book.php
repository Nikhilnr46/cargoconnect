<?php 
$pageTitle = "Book Shipment";
include '../includes/header.php'; 
include '../includes/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real app, you would validate and sanitize these inputs
    $senderName = $_POST['sender_name'];
    $receiverName = $_POST['receiver_name'];
    $cargoType = $_POST['cargo_type'];
    $weight = $_POST['weight'];
    $transportMethod = $_POST['transport_method'];
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    
    // Generate tracking number
    $trackingNumber = 'CC' . strtoupper(uniqid());
    
    // Calculate price (simplified for demo)
    $basePrices = [
        'Road Freight' => 0.50,
        'Air Cargo' => 3.50,
        'Sea Freight' => 0.20
    ];
    $price = $basePrices[$transportMethod] * $weight;
    
    // Insert into database (in a real app, use prepared statements)
    try {
        $stmt = $pdo->prepare("INSERT INTO shipments 
            (tracking_number, sender_name, receiver_name, cargo_type, weight, transport_method, origin, destination, price, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Processing', NOW())");
        $stmt->execute([$trackingNumber, $senderName, $receiverName, $cargoType, $weight, $transportMethod, $origin, $destination, $price]);
        
        // Redirect to success page with tracking number
        header("Location: booking_success.php?tracking=$trackingNumber");
        exit();
    } catch (PDOException $e) {
        $error = "Error booking shipment: " . $e->getMessage();
    }
}
?>

<main class="container mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-white mb-8">Book Your Shipment</h1>
    
    <?php if (isset($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-lg">
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Sender Information -->
            <div class="col-span-2">
                <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Sender Information</h2>
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Full Name</label>
                <input type="text" name="sender_name" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
            
            <!-- Receiver Information -->
            <div class="col-span-2 mt-6">
                <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Receiver Information</h2>
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Full Name</label>
                <input type="text" name="receiver_name" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
            
            <!-- Shipment Details -->
            <div class="col-span-2 mt-6">
                <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Shipment Details</h2>
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Cargo Type</label>
                <select name="cargo_type" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
                    <option value="General Goods">General Goods</option>
                    <option value="Perishable Goods">Perishable Goods (+20%)</option>
                    <option value="Hazardous Materials">Hazardous Materials (+50%)</option>
                    <option value="Oversized Cargo">Oversized Cargo (+30%)</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Weight (kg)</label>
                <input type="number" name="weight" min="1" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Transport Method</label>
                <select name="transport_method" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
                    <option value="Road Freight">Road Freight</option>
                    <option value="Air Cargo">Air Cargo</option>
                    <option value="Sea Freight">Sea Freight</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Origin</label>
                <input type="text" name="origin" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-300 mb-2">Destination</label>
                <input type="text" name="destination" required class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
        </div>
        
        <div class="mt-8">
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg hover:bg-secondary transition duration-300 font-semibold">
                Book Shipment
            </button>
        </div>
    </form>
</main>

<?php include '../includes/footer.php'; ?>