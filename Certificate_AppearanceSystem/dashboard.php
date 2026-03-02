<?php
session_start();
require 'database.php';

// Protect page (redirect if not logged in)
// Login check removed to allow direct dashboard access
// if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
//     header("Location: login.php");
//     exit;
// }

// Example statistics (replace with database queries later)
$total_projects = 3;
$ongoing = 1;
$completed = 1;
$total_revenue = 60000;
$outstanding = 110000;

// Get logged user
$admin_id = $_SESSION["admin_id"];
$sql = "SELECT username FROM adminusers WHERE admin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-lg">

        <div class="p-6 border-b flex flex-col items-center">

            
            <div class="flex flex-col items-center mb-4">
                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Admin" class="w-12 h-12 mb-1 rounded-full">
                <span class="font-bold text-gray-800"><?php echo htmlspecialchars($user['username']); ?></span>
                <span class="text-gray-500 text-sm">Admin</span>
            </div>
        </div>

        <nav class="p-4 space-y-2">

            <a href="#" class="flex items-center p-2 bg-blue-100 rounded-lg text-blue-900 font-semibold">
                <i class="fas fa-chart-line mr-2"></i> Overview
            </a>

            <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-folder mr-2"></i> Projects
            </a>

            <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-dollar-sign mr-2"></i> Income Monitoring
            </a>

            <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-users mr-2"></i> User Management
            </a>

            <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-cog mr-2"></i> Settings
            </a>

            <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-info-circle mr-2"></i> About
            </a>

        </nav>

        <div class="absolute bottom-0 w-64 p-4 border-t">
            <a href="logout.php" class="flex items-center text-red-600">
                <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
            </a>
        </div>

    </div>


    <!-- Main Content -->
    <div class="flex-1 p-8 overflow-y-auto">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold">Dashboard Overview</h1>
            <p class="text-gray-600">
                Welcome back, <?php echo $user['username']; ?>! Here's what's happening with your projects.
            </p>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">

            <div class="bg-white p-4 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Total Projects</p>
                <h2 class="text-2xl font-bold"><?php echo $total_projects; ?></h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Ongoing</p>
                <h2 class="text-2xl font-bold"><?php echo $ongoing; ?></h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Completed</p>
                <h2 class="text-2xl font-bold"><?php echo $completed; ?></h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Total Revenue</p>
                <h2 class="text-2xl font-bold">₱<?php echo number_format($total_revenue,2); ?></h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow">
                <p class="text-gray-500 text-sm">Outstanding</p>
                <h2 class="text-2xl font-bold">₱<?php echo number_format($outstanding,2); ?></h2>
            </div>

        </div>

        <!-- Recent Projects -->
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-lg font-semibold mb-4">Recent Projects</h2>

            <div class="space-y-4">

                <div class="flex justify-between items-center border p-4 rounded-lg">
                    <div>
                        <p class="font-semibold">Project C</p>
                        <p class="text-sm text-gray-500">Client C</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">₱50,000.00</p>
                        <span class="text-green-600 text-sm">Paid</span>
                    </div>
                </div>

                <div class="flex justify-between items-center border p-4 rounded-lg">
                    <div>
                        <p class="font-semibold">Project B</p>
                        <p class="text-sm text-gray-500">Client B</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">₱20,000.00</p>
                        <span class="text-yellow-600 text-sm">Partially Paid</span>
                    </div>
                </div>

                <div class="flex justify-between items-center border p-4 rounded-lg">
                    <div>
                        <p class="font-semibold">Project A</p>
                        <p class="text-sm text-gray-500">Client A</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">₱100,000.00</p>
                        <span class="text-red-600 text-sm">Unpaid</span>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>

