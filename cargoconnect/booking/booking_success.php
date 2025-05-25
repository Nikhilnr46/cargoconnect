<?php
session_start();
include '../includes/header.php';

// Check if booking was successful
if (!isset($_SESSION['booking_success']) || !$_SESSION['booking_success']) {
    header("Location: book.php");
    exit();
}

$trackingNumber = $_SESSION['tracking_number'] ?? '';

// Clear the session variables
unset($_SESSION['booking_success']);
unset($_SESSION['tracking_number']);
?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-lg text-center">
        <div class="text-6xl mb-6 text-green-500">✓</div>
        <h1 class="text-3xl font-bold text-white mb-4">Booking Confirmed!</h1>
        <p class="text-gray-300 mb-6">Your cargo shipment has been successfully booked.</p>
        
        <div class="bg-gray-700 p-6 rounded-lg mb-8">
            <h2 class="text-xl font-semibold text-white mb-2">Tracking Number</h2>
            <p class="text-secondary text-3xl font-bold"><?php echo htmlspecialchars($trackingNumber); ?></p>
            <p class="text-gray-400 mt-2">Use this number to track your shipment</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="../tracking/track.php?tracking_number=<?php echo urlencode($trackingNumber); ?>" 
               class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-secondary transition duration-300">
                Track Shipment
            </a>
            <a href="../" class="bg-gray-700 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition duration-300">
                Return Home
            </a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>