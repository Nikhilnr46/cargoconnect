<?php 
$pageTitle = "Track Shipment";
include '../includes/header.php'; 
include '../includes/db.php';

$trackingInfo = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['tracking_number'])) {
    $trackingNumber = $_GET['tracking_number'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM shipments WHERE tracking_number = ?");
        $stmt->execute([$trackingNumber]);
        $trackingInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$trackingInfo) {
            $error = "No shipment found with tracking number: " . htmlspecialchars($trackingNumber);
        }
    } catch (PDOException $e) {
        $error = "Error retrieving tracking information: " . $e->getMessage();
    }
}
?>

<main class="container mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-white mb-8">Track Your Shipment</h1>
    
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-lg">
        <form method="GET" class="mb-8">
            <div class="flex">
                <input type="text" name="tracking_number" placeholder="Enter tracking number" 
                       class="flex-grow bg-gray-700 text-white p-3 rounded-l-lg focus:outline-none"
                       value="<?php echo isset($_GET['tracking_number']) ? htmlspecialchars($_GET['tracking_number']) : '' ?>">
                <button type="submit" class="bg-primary text-white px-6 py-3 rounded-r-lg hover:bg-secondary transition duration-300">
                    Track
                </button>
            </div>
        </form>
        
        <?php if ($error): ?>
            <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($trackingInfo): ?>
            <div class="bg-gray-700 p-6 rounded-lg">
                <h2 class="text-2xl font-semibold text-white mb-4">Shipment Details</h2>
                
                <div class="grid md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-gray-400">Tracking Number</p>
                        <p class="text-white font-medium"><?php echo htmlspecialchars($trackingInfo['tracking_number']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Status</p>
                        <p class="text-secondary font-medium"><?php echo htmlspecialchars($trackingInfo['status']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Origin</p>
                        <p class="text-white"><?php echo htmlspecialchars($trackingInfo['origin']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Destination</p>
                        <p class="text-white"><?php echo htmlspecialchars($trackingInfo['destination']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Cargo Type</p>
                        <p class="text-white"><?php echo htmlspecialchars($trackingInfo['cargo_type']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Weight</p>
                        <p class="text-white"><?php echo htmlspecialchars($trackingInfo['weight']); ?> kg</p>
                    </div>
                </div>
                
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-white mb-3">Shipment Progress</h3>
                    <div class="space-y-4">
                        <?php
                        // Simulated tracking events (in a real app, these would come from the database)
                        $events = [
                            ['date' => '2023-05-01 10:00', 'location' => $trackingInfo['origin'], 'status' => 'Pickup scheduled'],
                            ['date' => '2023-05-02 14:30', 'location' => $trackingInfo['origin'], 'status' => 'Picked up'],
                            ['date' => '2023-05-03 09:15', 'location' => 'Transit Hub', 'status' => 'In transit'],
                            ['date' => '2023-05-05 16:45', 'location' => $trackingInfo['destination'], 'status' => 'Out for delivery'],
                        ];
                        
                        foreach ($events as $event): ?>
                            <div class="flex items-start">
                                <div class="bg-primary rounded-full w-3 h-3 mt-1 mr-3"></div>
                                <div>
                                    <p class="text-white font-medium"><?php echo $event['status']; ?></p>
                                    <p class="text-gray-400 text-sm"><?php echo $event['location']; ?></p>
                                    <p class="text-gray-500 text-xs"><?php echo $event['date']; ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>