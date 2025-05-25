<?php include 'includes/header.php'; ?>

<main class="min-h-screen">
    <!-- Hero Section -->
    <section class="flex flex-col items-center justify-center py-20 text-center">
        <h1 class="text-5xl font-extrabold text-white mb-6">Effortless Cargo Booking & Tracking</h1>
        <p class="text-lg max-w-2xl text-secondary mb-8">
            Streamline your logistics with our reliable global cargo services. Book, track, and manage shipments with ease.
        </p>
        <div class="flex gap-4">
            <a href="booking/book.php" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-secondary hover:scale-105 transition duration-300">
                Book Now
            </a>
            <a href="tracking/track.php" class="bg-gray-700 text-white px-6 py-3 rounded-lg hover:bg-gray-600 hover:scale-105 transition duration-300">
                Track Shipment
            </a>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="py-16 px-4">
        <h2 class="text-3xl font-bold text-center text-white mb-12">Our Transport Services</h2>
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="bg-gray-800 p-6 rounded-lg hover:shadow-lg hover:shadow-primary/20 transition duration-300">
                <div class="text-secondary text-4xl mb-4">🚚</div>
                <h3 class="text-xl font-semibold text-white mb-2">Road Freight</h3>
                <p class="text-gray-300">Reliable overland transport for all your domestic shipments.</p>
                <p class="mt-4 text-secondary font-medium">From ₹45/kg</p>
            </div>
            <div class="bg-gray-800 p-6 rounded-lg hover:shadow-lg hover:shadow-primary/20 transition duration-300">
                <div class="text-secondary text-4xl mb-4">✈️</div>
                <h3 class="text-xl font-semibold text-white mb-2">Air Cargo</h3>
                <p class="text-gray-300">Fast and secure air transport for time-sensitive shipments.</p>
                <p class="mt-4 text-secondary font-medium">From ₹295/kg</p>
            </div>
            <div class="bg-gray-800 p-6 rounded-lg hover:shadow-lg hover:shadow-primary/20 transition duration-300">
                <div class="text-secondary text-4xl mb-4">🚢</div>
                <h3 class="text-xl font-semibold text-white mb-2">Sea Freight</h3>
                <p class="text-gray-300">Cost-effective ocean transport for large volume shipments.</p>
                <p class="mt-4 text-secondary font-medium">From ₹20/kg</p>
            </div>
        </div>
        <div class="text-center mt-10">
            <a href="" class="text-secondary hover:underline">View all services →</a>
        </div>
    </section>

    <!-- Pricing Calculator -->
    <section class="py-16 px-4 bg-gray-800 rounded-lg max-w-4xl mx-auto mb-20">
        <h2 class="text-3xl font-bold text-center text-white mb-8">Estimate Your Shipping Cost</h2>
        <form class="max-w-md mx-auto">
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Cargo Type</label>
                <select class="w-full bg-gray-700 text-white p-3 rounded-lg">
                    <option>General Goods</option>
                    <option>Perishable Goods</option>
                    <option>Hazardous Materials</option>
                    <option>Oversized Cargo</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Weight (kg)</label>
                <input type="number" class="w-full bg-gray-700 text-white p-3 rounded-lg" placeholder="Enter weight">
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2">Transport Method</label>
                <select class="w-full bg-gray-700 text-white p-3 rounded-lg">
                    <option>Road Freight</option>
                    <option>Air Cargo</option>
                    <option>Sea Freight</option>
                </select>
            </div>
            <button type="button" class="w-full bg-primary text-white py-3 rounded-lg hover:bg-secondary transition duration-300" onclick="calculateShipping()">
                Calculate Price
            </button>
            <div class="mt-6 p-4 bg-gray-700 rounded-lg text-center hidden" id="priceResult">
                <p class="text-gray-300">Estimated cost:</p>
                <p class="text-secondary text-2xl font-bold" id="priceAmount">₹0.00</p>
            </div>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
<script>
function calculateShipping() {
    // Get form values
    const weight = parseFloat(document.querySelector('input[type="number"]').value) || 0;
    const method = document.querySelectorAll('select')[1].value;
    const cargoType = document.querySelectorAll('select')[0].value;

    // Base rates (match services.php)
    let rate = 0;
    if (method === "Road Freight") rate = 45;
    if (method === "Air Cargo") rate = 295;
    if (method === "Sea Freight") rate = 20;

    // Specialized surcharges
    let surcharge = 0;
    if (cargoType === "Perishable Goods") surcharge = 0.20;
    if (cargoType === "Hazardous Materials") surcharge = 0.50;
    if (cargoType === "Oversized Cargo") surcharge = 0.30;
    if (cargoType === "General Goods") surcharge = 0;

    let price = weight * rate;
    price += price * surcharge;

    // Minimum charges (match services.php)
    if (method === "Road Freight" && price < 2100) price = 2100;
    if (method === "Air Cargo" && price < 8400) price = 8400;

    // Show result
    document.getElementById('priceResult').classList.remove('hidden');
    document.getElementById('priceAmount').textContent = "₹" + price.toLocaleString(undefined, {maximumFractionDigits: 0});
}
</script>