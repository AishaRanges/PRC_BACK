<?php
session_start();
require __DIR__ . '/database.php';

$error = '';
$success = '';

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password_raw = $_POST['password'];

    if ($username == '' || $password_raw == '') {
        $error = "Please fill all fields.";
    } else {

        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        // Check if username exists
        $stmt = $conn->prepare("SELECT admin_id FROM adminusers WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check->num_rows > 0) {

            $error = "Username already exists!";

        } else {

            $stmt = $conn->prepare("INSERT INTO adminusers (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $password);

            if ($stmt->execute()) {
                $success = "Account created successfully!";
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-96">

<h2 class="text-2xl font-bold text-center text-blue-900 mb-6">
Create Admin Account
</h2>

<?php if ($error): ?>
<div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-center">
<?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-center">
<?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-4">
<label class="block text-gray-700">Username</label>
<input type="text" name="username" required
class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-800">
</div>

<div class="mb-6">
<label class="block text-gray-700">Password</label>
<input type="password" name="password" required
class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-800">
</div>

<button type="submit" name="register"
class="w-full bg-blue-900 text-white py-2 rounded-lg hover:bg-blue-800">
Register
</button>

</form>

<p class="text-center text-sm text-gray-600 mt-4">
Already have an account?
<a href="login.php" class="text-blue-800 font-semibold hover:underline">
Log in
</a>
</p>

</div>

</body>
</html>