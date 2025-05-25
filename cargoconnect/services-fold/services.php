<?php 
$pageTitle = "Our Services";
include '../includes/header.php'; 
?>

<main class="container mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-white mb-12 text-center">Our Transport Services</h1>
    
    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
        <!-- Road Freight -->
        <div class="bg-gray-800 p-6 rounded-lg hover:shadow-lg hover:shadow-primary/20 transition duration-300">
            <div class="text-secondary text-5xl mb-4">🚚</div>
            <h2 class="text-2xl font-bold text-white mb-3">Road Freight</h2>
            <p class="text-gray-300 mb-4">
                Our road freight services provide reliable and efficient transportation of goods across land. 
                Ideal for domestic shipments and regional deliveries.
            </p>
            <div class="bg-gray-700 p-4 rounded-lg">
                <h3 class="font-semibold text-white mb-2">Pricing</h3>
                <ul class="text-gray-300 space-y-1">
                    <li>Standard: ₹45/kg</li>
                    <li>Express: ₹65/kg</li>
                    <li>Dedicated: ₹105/kg</li>
                </ul>
                <p class="mt-2 text-sm text-gray-400">Minimum charge: ₹2,100</p>
            </div>
        </div>
        
        <!-- Air Cargo -->
        <div class="bg-gray-800 p-6 rounded-lg hover:shadow-lg hover:shadow-primary/20 transition duration-300">
            <div class="text-secondary text-5xl mb-4">✈️</div>
            <h2 class="text-2xl font-bold text-white mb-3">Air Cargo</h2>
            <p class="text-gray-300 mb-4">
                Fast and secure air transport solutions for time-sensitive shipments. 
                Global coverage with priority handling for urgent deliveries.
            </p>
            <div class="bg-gray-700 p-4 rounded-lg">
                <h3 class="font-semibold text-white mb-2">Pricing</h3>
                <ul class="text-gray-300 space-y-1">
                    <li>Economy: ₹295/kg</li>
                    <li>Priority: ₹420/kg</li>
                    <li>Same Day: ₹675/kg</li>
                </ul>
                <p class="mt-2 text-sm text-gray-400">Minimum charge: ₹8,400</p>
            </div>
        </div>
        
        <!-- Sea Freight -->
        <div class="bg-gray-800 p-6 rounded-lg hover:shadow-lg hover:shadow-primary/20 transition duration-300">
            <div class="text-secondary text-5xl mb-4">🚢</div>
            <h2 class="text-2xl font-bold text-white mb-3">Sea Freight</h2>
            <p class="text-gray-300 mb-4">
                Cost-effective ocean transport for large volume shipments. 
                Full container (FCL) and less than container (LCL) options available.
            </p>
            <div class="bg-gray-700 p-4 rounded-lg">
                <h3 class="font-semibold text-white mb-2">Pricing</h3>
                <ul class="text-gray-300 space-y-1">
                    <li>LCL: ₹20/kg</li>
                    <li>20' Container: ₹101,000</li>
                    <li>40' Container: ₹168,000</li>
                </ul>
                <p class="mt-2 text-sm text-gray-400">Port fees additional</p>
            </div>
        </div>
    </div>
    
    <!-- Specialized Services -->
    <div class="max-w-4xl mx-auto mt-16">
        <h2 class="text-3xl font-bold text-white mb-8 text-center">Specialized Services</h2>
        
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Perishable Goods -->
            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Perishable Goods</h3>
                <p class="text-gray-300 mb-3">
                    Temperature-controlled transport for food, pharmaceuticals, and other perishable items.
                </p>
                <p class="text-secondary font-medium">+20% on base rate</p>
            </div>
            
            <!-- Hazardous Materials -->
            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Hazardous Materials</h3>
                <p class="text-gray-300 mb-3">
                    Certified handling of dangerous goods in compliance with international regulations.
                </p>
                <p class="text-secondary font-medium">+50% on base rate</p>
            </div>
            
            <!-- Oversized Cargo -->
            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Oversized Cargo</h3>
                <p class="text-gray-300 mb-3">
                    Special equipment and permits for oversized and heavy shipments.
                </p>
                <p class="text-secondary font-medium">+30% on base rate</p>
            </div>
            
            <!-- Door-to-Door -->
            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Door-to-Door Service</h3>
                <p class="text-gray-300 mb-3">
                    Complete logistics solution from pickup to final delivery.
                </p>
                <p class="text-secondary font-medium">+15% on base rate</p>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>