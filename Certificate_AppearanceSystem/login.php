<?php
session_start();
require 'database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT admin_id, username, password FROM adminusers WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['username'] = $user['username'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = 'Incorrect password.';
        }

    } else {
        $error = 'User not found.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>PRC Back System</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
body { font-family: 'Poppins', sans-serif; }
</style>

</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-200 via-white to-blue-400">

<div class="w-full max-w-md p-8 rounded-3xl shadow-2xl border border-blue-200 backdrop-blur-lg bg-white/80 transition-transform duration-300 hover:scale-[1.01]">

    <!-- Logo -->
    <div class="flex flex-col items-center mb-6">
        <img src="PRC logo.png" alt="PRC Logo"
             class="h-32 w-32 shadow-lg rounded-full border-4 border-blue-900 mb-2 object-cover" />

        <h2 class="text-3xl font-extrabold text-center text-blue-800 tracking-tight">
            PRC Back System
        </h2>

        <h3 class="text-lg font-semibold text-gray-700">
            System Login
        </h3>
    </div>

    <!-- ERROR MESSAGE -->
    <?php if (!empty($error)): ?>
    <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded-md text-sm flex items-start">
        <i class="fas fa-exclamation-circle mt-1 mr-2"></i>
        <div><?= htmlspecialchars($error) ?></div>
    </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">

        <!-- Username -->
        <div>
            <label class="text-sm font-medium text-gray-700">Username</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-blue-900">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="login" required placeholder="Enter your username"
                       class="w-full pl-10 px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-900 focus:border-transparent transition">
            </div>
        </div>

        <!-- Password -->
        <div>
            <label class="text-sm font-medium text-gray-700">Password</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-blue-900">
                    <i class="fas fa-lock"></i>
                </span>

                <input type="password" name="password" id="password" required
                       class="w-full pl-10 px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-900 focus:border-transparent pr-10 transition">

                <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-blue-900">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <!-- Login Button -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-900 to-blue-500 text-white py-2.5 rounded-lg
                font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
            Login
        </button>

    </form>

    <!-- REGISTER LINK -->
    <p class="text-center text-sm text-gray-600 mt-4">
        Don’t have an account?
        <a href="register.php" class="text-blue-800 font-semibold hover:underline">
            Register here
        </a>
    </p>

</div>


<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>