<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoConnect - <?php echo $pageTitle ?? 'Home'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1A5F7A',
                        secondary: '#FFC107',
                        background: '#121212',
                        text: '#EAEAEA'
                    }
                }
            }
        };
    </script>
</head>

<body class="bg-background text-text">
    <header class="sticky top-0 z-50 bg-gray-900 shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/cargoconnect/index.php" class="text-3xl font-bold">
                <span class="text-primary">Cargo</span><span class="text-red-500">Connect</span>
            </a>
            
            <nav class="hidden md:block">
                <ul class="flex space-x-8">
                    <li>
                        <a href="/final-project/cargoconnect/index.php" class="hover:text-secondary transition duration-300">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="/final-project/cargoconnect/booking/book.php" class="hover:text-secondary transition duration-300">
                            Book
                        </a>
                    </li>
                    <li>
                        <a href="/final-project/cargoconnect/tracking/track.php" class="hover:text-secondary transition duration-300">
                            Track
                        </a>
                    </li>
                    <li>
                        <a href="/final-project/cargoconnect/services-fold/services.php" class="hover:text-secondary transition duration-300">
                            Services
                        </a>
                    </li>
                    <li>
                        <a href="/final-project/cargoconnect/userlogins/login.php" class="bg-primary px-4 py-2 rounded-lg hover:bg-secondary transition duration-300">
                            Login
                        </a>
                    </li>
                </ul>
            </nav>
            
            <!-- Mobile menu button -->
            <button class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </header>

