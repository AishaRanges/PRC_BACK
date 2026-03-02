<?php
require 'database.php';

$year = date('Y');
$res = $conn->query("SELECT SUM(amount) as total FROM payments WHERE YEAR(date_paid) = $year");
$this_year = $res->fetch_assoc()['total'] ?? 0;
$res = $conn->query("SELECT SUM(amount) as total FROM payments");
$all_time = $res->fetch_assoc()['total'] ?? 0;
$res = $conn->query("SELECT COUNT(*) as cnt FROM payments WHERE date_paid >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
$recent_count = $res->fetch_assoc()['cnt'] ?? 0;
$yearly = [];
$res = $conn->query("SELECT YEAR(date_paid) as y, SUM(amount) as total FROM payments GROUP BY y ORDER BY y");
while ($row = $res->fetch_assoc()) {
    $yearly[$row['y']] = $row['total'];
}
$recent = [];
$res = $conn->query("SELECT * FROM payments ORDER BY date_paid DESC LIMIT 5");
while ($row = $res->fetch_assoc()) {
    $recent[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Documents_Template</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
    <div class="w-64 bg-white shadow-lg flex flex-col justify-between">
        <div>
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-blue-900">Project Manager</h2>
            </div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Overview</a>
                <a href="projects.php" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Projects</a>
                <a href="income_monitoring.php" class="block px-6 py-2 text-blue-700 font-semibold bg-blue-50">Documents_Template</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Settings</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">About</a>
            </nav>
        </div>
        <div class="p-6 border-t">
            <a href="logout.php" class="text-red-500 hover:underline">Sign Out</a>
        </div>
    </div>
    <div class="flex-1 p-10">
        <h1 class="text-2xl font-bold mb-2">Documents_Template</h1>
        <p class="mb-6 text-gray-600">Track your revenue trends and payment history.</p>
        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded shadow text-center">
                <div class="text-gray-500">This Year (<?= $year ?>)</div>
                <div class="text-2xl font-bold text-green-600">₱<?= number_format($this_year, 2) ?></div>
            </div>
            <div class="bg-white p-6 rounded shadow text-center">
                <div class="text-gray-500">All Time Total</div>
                <div class="text-2xl font-bold text-green-600">₱<?= number_format($all_time, 2) ?></div>
            </div>
            <div class="bg-white p-6 rounded shadow text-center">
                <div class="text-gray-500">Recent Payments</div>
                <div class="text-2xl font-bold text-blue-600"><?= $recent_count ?></div>
            </div>
        </div>
        <div class="bg-white p-6 rounded shadow mb-8">
            <div class="flex justify-between items-center mb-4">
                <div class="font-semibold">Income Overview</div>
                <div>
                    <button class="px-3 py-1 rounded bg-blue-100 text-blue-700 font-semibold" disabled>Yearly</button>
                </div>
            </div>
            <canvas id="incomeChart" height="80"></canvas>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <div class="font-semibold mb-4">Recent Payments</div>
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left py-2">Date</th>
                        <th class="text-left py-2">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $pay): ?>
                    <tr>
                        <td class="py-2"><?= htmlspecialchars($pay['date_paid']) ?></td>
                        <td class="py-2">₱<?= number_format($pay['amount'], 2) ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <footer class="mt-8 text-center text-gray-400 text-sm">
            Made with <span class=\"text-red-500\">♥</span> by RDex PH &nbsp; | &nbsp; <a href=\"https://github.com/\" class=\"underline\">GitHub</a> &nbsp; | &nbsp; Coffee
        </footer>
    </div>
</div>
<script>
const ctx = document.getElementById('incomeChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($yearly)) ?>,
        datasets: [{
            label: 'Income',
            data: <?= json_encode(array_values($yearly)) ?>,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: value => '₱' + value }
            }
        }
    }
});
</script>
</body>
</html>
