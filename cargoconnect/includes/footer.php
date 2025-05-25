<footer class="bg-gray-900 py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-white mb-4">
                        <span class="text-primary">Cargo</span><span class="text-red-500">Connect</span>
                    </h3>
                    <p class="text-gray-400">Your trusted partner in global logistics and cargo transportation.</p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/final-project/cargoconnect/index.php" class="text-gray-400 hover:text-secondary transition duration-300">Home</a></li>
                        <li><a href="/final-project/cargoconnect/booking/book.php" class="text-gray-400 hover:text-secondary transition duration-300">Booking</a></li>
                        <li><a href="/final-project/cargoconnect/tracking/track.php" class="text-gray-400 hover:text-secondary transition duration-300">Tracking</a></li>
                        <li><a href="/final-project/cargoconnect/services-fold/services.php" class="text-gray-400 hover:text-secondary transition duration-300">Services</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Contact Us</h4>
                    <address class="text-gray-400 not-italic">
                        <p>123 CargoConnect</p>
                        <p>Kunjibettu, Udupi 576102</p>
                        <p class="mt-2">Phone: 9353357631</p>
                        <p>Email: cargoconnect2004@gmail.com</p>
                    </address>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Newsletter</h4>
                    <form class="space-y-3">
                        <input type="email" placeholder="Your email" class="w-full bg-gray-700 text-white p-3 rounded-lg">
                        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition duration-300">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500">
                <p>&copy; <?php echo date('Y'); ?> CargoConnect. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        // Calculate price based on user input (matches main calculator logic)
        document.addEventListener('DOMContentLoaded', function() {
            const calcBtn = document.querySelector('button[type="button"]');
            if (calcBtn) {
                calcBtn.addEventListener('click', function() {
                    const weight = parseFloat(document.querySelector('input[type="number"]').value) || 0;
                    const selects = document.querySelectorAll('select');
                    const cargoType = selects[0]?.value || '';
                    const method = selects[1]?.value || '';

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

                    const priceResult = document.getElementById('priceResult');
                    if (priceResult) {
                        priceResult.querySelector('p.text-2xl, .text-2xl').textContent = "₹" + price.toLocaleString(undefined, {maximumFractionDigits: 0});
                        priceResult.classList.remove('hidden');
                    }
                });
            }
        });
    </script>
    <!-- Add smooth scroll script -->
    <script>
    document.querySelectorAll('a[href="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
    </script>
    <script>
        // Add this JavaScript to handle navigation
        document.addEventListener('DOMContentLoaded', function() {
            // Make sure all links work properly
            document.querySelectorAll('a').forEach(link => {
                if (link.getAttribute('href').startsWith('#')) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        // Handle anchor links if needed
                    });
                }
            });
        });
    </script>
</body>
</html>