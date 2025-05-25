<?php 
$pageTitle = "Register";
include '../includes/header.php';
include '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email address already registered.";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $password])) {
                // Log the user in automatically
                $userId = $pdo->lastInsertId();
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $name;
                
                header("Location: ../");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-md mx-auto bg-gray-800 p-8 rounded-lg">
        <h1 class="text-3xl font-bold text-white mb-6">Create Your Account</h1>
        
        <?php if ($error): ?>
            <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Full Name</label>
                <input type="text" name="name" required 
                       class="w-full bg-gray-700 text-white p-3 rounded-lg"
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Email Address</label>
                <input type="email" name="email" required 
                       class="w-full bg-gray-700 text-white p-3 rounded-lg"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Password (min 8 characters)</label>
                <input type="password" name="password" required minlength="8"
                       class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2">Confirm Password</label>
                <input type="password" name="confirm_password" required minlength="8"
                       class="w-full bg-gray-700 text-white p-3 rounded-lg">
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg hover:bg-secondary transition duration-300 font-semibold">
                Register
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-400">Already have an account? <a href="login.php" class="text-secondary hover:underline">Login here</a></p>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>